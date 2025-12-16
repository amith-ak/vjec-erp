<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Lab;
use App\Models\Department;
use App\Models\Building;
use Illuminate\Http\Request;

class LabController extends Controller
{
    public function index()
    {
        $labs = Lab::with(['department', 'building'])->latest()->get();
        return view('employee.stock.labs.index', compact('labs'));
    }

    public function create()
    {
        $departments = Department::all();
        $buildings = Building::all();
        return view('employee.stock.labs.create', compact('departments', 'buildings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'labName' => 'required|string',
            'department_id' => 'required|exists:departments,id',
            'building_id' => 'required|exists:buildings,id',
            'status' => 'required'
        ]);

        Lab::create($request->all());
        return redirect()->route('labs.index')->with('success', 'Lab added successfully.');
    }

    public function edit(Lab $lab)
    {
        $departments = Department::all();
        $buildings = Building::all();
        return view('employee.stock.labs.edit', compact('lab', 'departments', 'buildings'));
    }

    public function update(Request $request, Lab $lab)
    {
        $request->validate([
            'labName' => 'required|string',
            'department_id' => 'required|exists:departments,id',
            'building_id' => 'required|exists:buildings,id',
            'status' => 'required'
        ]);

        $lab->update($request->all());
        return redirect()->route('labs.index')->with('success', 'Lab updated successfully.');
    }

    public function destroy(Lab $lab)
    {
        $lab->delete();
        return redirect()->route('labs.index')->with('success', 'Lab deleted successfully.');
    }
}
