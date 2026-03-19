<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveDocument;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\User;
use App\Services\LeaveCalculatorService;
use App\Services\WorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;

class LeaveRequestController extends Controller
{
    public function __construct(
        private LeaveCalculatorService $calculator,
        private WorkflowService $workflow
    ) {}

    public function index(Request $request)
    {
        $user = auth()->user();
        $query = LeaveRequest::with(['employee', 'leaveType', 'chef']);

        if ($user->hasRole('chef_service')) {
            $query->where('chef_id', $user->id);
        } elseif ($user->hasRole('chef_rh')) {
            $query->whereIn('status', ['chef_approved', 'rh_chef_approved', 'rh_chef_rejected', 'rh_chef_returned', 'daf_approved', 'daf_rejected', 'generated']);
        } elseif ($user->hasRole('daf')) {
            $query->whereIn('status', ['rh_chef_approved', 'daf_approved', 'daf_rejected', 'generated']);
        } elseif ($user->hasRole('employe')) {
            $employee = $user->employee;
            if ($employee) {
                $query->where('employee_id', $employee->id);
            }
        }

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }
        if ($request->filled('leave_type_id')) {
            $query->where('leave_type_id', $request->leave_type_id);
        }
        if ($request->filled('date_from')) {
            $query->where('start_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('end_date', '<=', $request->date_to);
        }

        $requests = $query->latest()->paginate(15);
        $leaveTypes = LeaveType::where('active', true)->get();
        $employees = Employee::where('active', true)->get();

        return view('leave-requests.index', compact('requests', 'leaveTypes', 'employees'));
    }

    public function create()
    {
        $employees = Employee::where('active', true)->with('department')->get();
        $leaveTypes = LeaveType::where('active', true)->get();
        $chefs = User::role(['chef_service'])->where('active', true)->get();

        return view('leave-requests.create', compact('employees', 'leaveTypes', 'chefs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'chef_id' => 'required|exists:users,id',
            'reason' => 'nullable|string|max:1000',
            'justification' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        ]);

        $leaveType = LeaveType::findOrFail($request->leave_type_id);

        // Check if justification is required
        if ($leaveType->justification_required && !$request->hasFile('justification')) {
            return back()->withErrors(['justification' => 'Un justificatif est obligatoire pour ce type de congé.'])->withInput();
        }

        $workingDays = $this->calculator->calculateWorkingDays($request->start_date, $request->end_date);
        $returnDate = $this->calculator->calculateReturnDate($request->end_date);

        // Check if leave balance is sufficient for deductible leaves
        if ($leaveType->deductible) {
            $employee = Employee::find($request->employee_id);
            if ($employee->remaining_leave_balance < $workingDays) {
                return back()->withErrors(['working_days' => "Solde insuffisant. Solde disponible: {$employee->remaining_leave_balance} jours. Jours demandés: {$workingDays}."])->withInput();
            }
        }

        $qrToken = Str::uuid()->toString();
        $reference = 'CONGE-' . date('Y') . '-' . str_pad(LeaveRequest::count() + 1, 5, '0', STR_PAD_LEFT);

        $leaveRequest = LeaveRequest::create([
            'reference' => $reference,
            'employee_id' => $request->employee_id,
            'leave_type_id' => $request->leave_type_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'working_days' => $workingDays,
            'return_date' => $returnDate,
            'reason' => $request->reason,
            'chef_id' => $request->chef_id,
            'created_by' => auth()->id(),
            'status' => 'pending',
            'current_step' => 'chef',
            'qr_token' => $qrToken,
        ]);

        // Upload justification document
        if ($request->hasFile('justification')) {
            $file = $request->file('justification');
            $path = $file->store('leave-documents', 'public');

            LeaveDocument::create([
                'leave_request_id' => $leaveRequest->id,
                'original_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $file->getClientOriginalExtension(),
                'file_size' => $file->getSize(),
            ]);
        }

        // Notify the chef
        $this->workflow->notifyChefOnSubmission($leaveRequest);

        return redirect()->route('leave-requests.show', $leaveRequest)
            ->with('success', 'Demande de congé créée avec succès. Le chef de service a été notifié.');
    }

    public function show(LeaveRequest $leaveRequest)
    {
        $leaveRequest->load(['employee.department', 'leaveType', 'chef', 'creator', 'approvals.user', 'documents']);
        return view('leave-requests.show', compact('leaveRequest'));
    }

    public function edit(LeaveRequest $leaveRequest)
    {
        // Only allow editing if pending or returned
        if (!in_array($leaveRequest->status, ['pending', 'chef_returned', 'rh_chef_returned'])) {
            return back()->with('error', 'Cette demande ne peut plus être modifiée.');
        }

        $employees = Employee::where('active', true)->with('department')->get();
        $leaveTypes = LeaveType::where('active', true)->get();
        $chefs = User::role(['chef_service'])->where('active', true)->get();

        return view('leave-requests.edit', compact('leaveRequest', 'employees', 'leaveTypes', 'chefs'));
    }

    public function update(Request $request, LeaveRequest $leaveRequest)
    {
        if (!in_array($leaveRequest->status, ['pending', 'chef_returned', 'rh_chef_returned'])) {
            return back()->with('error', 'Cette demande ne peut plus être modifiée.');
        }

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'chef_id' => 'required|exists:users,id',
            'reason' => 'nullable|string|max:1000',
            'justification' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
        ]);

        $leaveType = LeaveType::findOrFail($request->leave_type_id);

        if ($leaveType->justification_required && !$request->hasFile('justification') && $leaveRequest->documents->isEmpty()) {
            return back()->withErrors(['justification' => 'Un justificatif est obligatoire pour ce type de congé.'])->withInput();
        }

        $workingDays = $this->calculator->calculateWorkingDays($request->start_date, $request->end_date);
        $returnDate = $this->calculator->calculateReturnDate($request->end_date);

        $leaveRequest->update([
            'employee_id' => $request->employee_id,
            'leave_type_id' => $request->leave_type_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'working_days' => $workingDays,
            'return_date' => $returnDate,
            'reason' => $request->reason,
            'chef_id' => $request->chef_id,
            'status' => 'pending',
            'current_step' => 'chef',
        ]);

        if ($request->hasFile('justification')) {
            $file = $request->file('justification');
            $path = $file->store('leave-documents', 'public');

            LeaveDocument::create([
                'leave_request_id' => $leaveRequest->id,
                'original_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $file->getClientOriginalExtension(),
                'file_size' => $file->getSize(),
            ]);
        }

        $this->workflow->notifyChefOnSubmission($leaveRequest);

        return redirect()->route('leave-requests.show', $leaveRequest)
            ->with('success', 'Demande de congé mise à jour avec succès.');
    }

    public function approve(Request $request, LeaveRequest $leaveRequest)
    {
        $request->validate([
            'comment' => 'nullable|string|max:500',
        ]);

        $user = auth()->user();
        $this->authorizeWorkflowAction($user, $leaveRequest, 'approved');

        $this->workflow->processAction($leaveRequest, $user, 'approved', $request->comment);

        // Deduct leave balance if fully approved and deductible
        if ($leaveRequest->fresh()->status === 'daf_approved' && $leaveRequest->leaveType->deductible) {
            $employee = $leaveRequest->employee;
            $employee->decrement('remaining_leave_balance', $leaveRequest->working_days);
        }

        return back()->with('success', 'Demande approuvée avec succès.');
    }

    public function reject(Request $request, LeaveRequest $leaveRequest)
    {
        $request->validate([
            'comment' => 'required|string|max:500',
        ]);

        $user = auth()->user();
        $this->authorizeWorkflowAction($user, $leaveRequest, 'rejected');

        $this->workflow->processAction($leaveRequest, $user, 'rejected', $request->comment);

        return back()->with('success', 'Demande rejetée.');
    }

    public function returnForCorrection(Request $request, LeaveRequest $leaveRequest)
    {
        $request->validate([
            'comment' => 'required|string|max:500',
        ]);

        $user = auth()->user();
        $this->authorizeWorkflowAction($user, $leaveRequest, 'returned');

        $this->workflow->processAction($leaveRequest, $user, 'returned', $request->comment);

        return back()->with('success', 'Demande retournée pour correction.');
    }

    public function generatePdf(LeaveRequest $leaveRequest)
    {
        if (!in_array($leaveRequest->status, ['daf_approved', 'generated'])) {
            return back()->with('error', 'La demande doit être approuvée par le DAF avant de générer le titre.');
        }

        $leaveRequest->load(['employee.department', 'leaveType', 'chef', 'approvals.user']);

        // Generate QR code
        $verificationUrl = route('leave-requests.verify', $leaveRequest->qr_token);
        $qrCode = base64_encode(QrCode::format('png')->size(150)->generate($verificationUrl));

        $appSettings = \App\Models\AppSetting::pluck('value', 'key')->toArray();

        $pdf = Pdf::loadView('pdf.leave-certificate', compact('leaveRequest', 'qrCode', 'appSettings'));
        $pdf->setPaper('A4', 'portrait');

        // Save PDF
        $pdfPath = 'leave-certificates/' . $leaveRequest->reference . '.pdf';
        \Storage::disk('public')->put($pdfPath, $pdf->output());

        $leaveRequest->update([
            'pdf_path' => $pdfPath,
            'status' => 'generated',
            'generated_at' => now(),
        ]);

        return $pdf->download('titre-conge-' . $leaveRequest->reference . '.pdf');
    }

    public function verify(string $token)
    {
        $leaveRequest = LeaveRequest::where('qr_token', $token)
            ->with(['employee.department', 'leaveType'])
            ->firstOrFail();

        return view('leave-requests.verify', compact('leaveRequest'));
    }

    public function calculateDays(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $days = $this->calculator->calculateWorkingDays($request->start_date, $request->end_date);
        $returnDate = $this->calculator->calculateReturnDate($request->end_date);

        return response()->json([
            'working_days' => $days,
            'return_date' => $returnDate->format('d/m/Y'),
        ]);
    }

    private function authorizeWorkflowAction(User $user, LeaveRequest $leaveRequest, string $action): void
    {
        $step = $leaveRequest->current_step;
        $status = $leaveRequest->status;

        $canAct = match (true) {
            $step === 'chef' && $user->hasRole('chef_service') && $leaveRequest->chef_id === $user->id && $status === 'pending' => true,
            $step === 'rh_chef' && $user->hasRole('chef_rh') && $status === 'chef_approved' => true,
            $step === 'daf' && $user->hasRole('daf') && $status === 'rh_chef_approved' => true,
            $user->hasAnyRole(['super_admin', 'admin_rh']) => true,
            default => false,
        };

        if (!$canAct) {
            abort(403, 'Vous n\'êtes pas autorisé à effectuer cette action.');
        }
    }
}
