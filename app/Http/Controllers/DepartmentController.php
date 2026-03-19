<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with('parent')->paginate(15);
        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        $parents = Department::where('active', true)->get();
        return view('departments.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'code' => 'nullable|string|max:20',
            'type' => 'required|in:service,direction',
            'parent_id' => 'nullable|exists:departments,id',
            'description' => 'nullable|string|max:500',
        ]);

        Department::create($request->all());

        return redirect()->route('departments.index')
            ->with('success', 'Service/Direction créé(e) avec succès.');
    }

    public function edit(Department $department)
    {
        $parents = Department::where('active', true)->where('id', '!=', $department->id)->get();
        return view('departments.edit', compact('department', 'parents'));
    }

    public function update(Request $request, Department $department)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'code' => 'nullable|string|max:20',
            'type' => 'required|in:service,direction',
            'parent_id' => 'nullable|exists:departments,id',
            'description' => 'nullable|string|max:500',
            'active' => 'boolean',
        ]);

        $department->update($request->all());

        return redirect()->route('departments.index')
            ->with('success', 'Service/Direction mis(e) à jour avec succès.');
    }

    public function destroy(Department $department)
    {
        $department->update(['active' => false]);
        return redirect()->route('departments.index')
            ->with('success', 'Service/Direction désactivé(e).');
    }
}
