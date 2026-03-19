<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use Illuminate\Http\Request;

class HolidayController extends Controller
{
    public function index()
    {
        $holidays = Holiday::orderBy('date')->paginate(15);
        return view('holidays.index', compact('holidays'));
    }

    public function create()
    {
        return view('holidays.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'date' => 'required|date',
            'recurring' => 'boolean',
            'description' => 'nullable|string|max:500',
        ]);

        Holiday::create([
            'name' => $request->name,
            'date' => $request->date,
            'recurring' => $request->boolean('recurring'),
            'description' => $request->description,
        ]);

        return redirect()->route('holidays.index')
            ->with('success', 'Jour férié ajouté avec succès.');
    }

    public function edit(Holiday $holiday)
    {
        return view('holidays.edit', compact('holiday'));
    }

    public function update(Request $request, Holiday $holiday)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'date' => 'required|date',
            'recurring' => 'boolean',
            'description' => 'nullable|string|max:500',
        ]);

        $holiday->update([
            'name' => $request->name,
            'date' => $request->date,
            'recurring' => $request->boolean('recurring'),
            'description' => $request->description,
        ]);

        return redirect()->route('holidays.index')
            ->with('success', 'Jour férié mis à jour avec succès.');
    }

    public function destroy(Holiday $holiday)
    {
        $holiday->delete();
        return redirect()->route('holidays.index')
            ->with('success', 'Jour férié supprimé.');
    }
}
