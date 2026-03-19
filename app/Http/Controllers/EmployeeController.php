<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with(['department', 'user']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('matricule', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            });
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('active')) {
            $query->where('active', $request->active === '1');
        }

        $employees = $query->paginate(15);
        $departments = Department::where('active', true)->get();

        return view('employees.index', compact('employees', 'departments'));
    }

    public function create()
    {
        $departments = Department::where('active', true)->get();
        $users = User::whereDoesntHave('employee')->get();

        return view('employees.create', compact('departments', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'matricule' => 'required|unique:employees,matricule',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'nullable|string|max:20',
            'position' => 'required|string|max:100',
            'department_id' => 'required|exists:departments,id',
            'hire_date' => 'required|date',
            'annual_leave_balance' => 'required|integer|min:0',
            'gender' => 'required|in:M,F',
            'address' => 'nullable|string|max:500',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $data = $request->all();
        $data['remaining_leave_balance'] = $request->annual_leave_balance;

        Employee::create($data);

        return redirect()->route('employees.index')
            ->with('success', 'Employé créé avec succès.');
    }

    public function show(Employee $employee)
    {
        $employee->load(['department', 'user', 'leaveRequests.leaveType']);
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $departments = Department::where('active', true)->get();
        $users = User::whereDoesntHave('employee')
            ->orWhere('id', $employee->user_id)
            ->get();

        return view('employees.edit', compact('employee', 'departments', 'users'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'matricule' => 'required|unique:employees,matricule,' . $employee->id,
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'phone' => 'nullable|string|max:20',
            'position' => 'required|string|max:100',
            'department_id' => 'required|exists:departments,id',
            'hire_date' => 'required|date',
            'annual_leave_balance' => 'required|integer|min:0',
            'remaining_leave_balance' => 'required|integer|min:0',
            'gender' => 'required|in:M,F',
            'address' => 'nullable|string|max:500',
            'user_id' => 'nullable|exists:users,id',
            'active' => 'boolean',
        ]);

        $employee->update($request->all());

        return redirect()->route('employees.show', $employee)
            ->with('success', 'Employé mis à jour avec succès.');
    }

    public function destroy(Employee $employee)
    {
        $employee->update(['active' => false]);
        return redirect()->route('employees.index')
            ->with('success', 'Employé désactivé avec succès.');
    }
}
