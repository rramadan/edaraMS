<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function create()
    {
        $units = Unit::orderBy('id', 'desc')->get();
        return view('units.create', compact('units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:piece,weight',
        ]);

        Unit::create($request->all());

        return redirect()->route('units.create')->with('success', 'تم إضافة وحدة القياس بنجاح');
    }

    public function edit(Unit $unit)
    {
        return view('units.edit', compact('unit'));
    }

    public function update(Request $request, Unit $unit)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:piece,weight',
        ]);

        $unit->update($request->all());

        return redirect()->route('units.create')->with('success', 'تم تعديل وحدة القياس بنجاح');
    }

    public function destroy(Unit $unit)
    {
        $unit->delete();

        return redirect()->route('units.create')->with('success', 'تم حذف وحدة القياس بنجاح');
    }
}