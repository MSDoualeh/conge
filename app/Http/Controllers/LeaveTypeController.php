<?php

namespace App\Http\Controllers;

use App\Models\LeaveType;
use Illuminate\Http\Request;

class LeaveTypeController extends Controller
{
    public function index()
    {
        $leaveTypes = LeaveType::paginate(15);
        return view('leave-types.index', compact('leaveTypes'));
    }

    public function create()
    {
        return view('leave-types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'code' => 'required|string|max:20|unique:leave_types,code',
            'description' => 'nullable|string|max:500',
            'deductible' => 'boolean',
            'justification_required' => 'boolean',
            'max_days' => 'nullable|integer|min:1',
            'color' => 'required|string|max:10',
        ]);

        LeaveType::create([
            'name' => $request->name,
            'code' => strtoupper($request->code),
            'description' => $request->description,
            'deductible' => $request->boolean('deductible'),
            'justification_required' => $request->boolean('justification_required'),
            'max_days' => $request->max_days,
            'color' => $request->color,
        ]);

        return redirect()->route('leave-types.index')
            ->with('success', 'Type de congé créé avec succès.');
    }

    public function edit(LeaveType $leaveType)
    {
        return view('leave-types.edit', compact('leaveType'));
    }

    public function update(Request $request, LeaveType $leaveType)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'code' => 'required|string|max:20|unique:leave_types,code,' . $leaveType->id,
            'description' => 'nullable|string|max:500',
            'deductible' => 'boolean',
            'justification_required' => 'boolean',
            'max_days' => 'nullable|integer|min:1',
            'color' => 'required|string|max:10',
            'active' => 'boolean',
        ]);

        $leaveType->update([
            'name' => $request->name,
            'code' => strtoupper($request->code),
            'description' => $request->description,
            'deductible' => $request->boolean('deductible'),
            'justification_required' => $request->boolean('justification_required'),
            'max_days' => $request->max_days,
            'color' => $request->color,
            'active' => $request->boolean('active', true),
        ]);

        return redirect()->route('leave-types.index')
            ->with('success', 'Type de congé mis à jour avec succès.');
    }

    public function destroy(LeaveType $leaveType)
    {
        $leaveType->update(['active' => false]);
        return redirect()->route('leave-types.index')
            ->with('success', 'Type de congé désactivé.');
    }
}
