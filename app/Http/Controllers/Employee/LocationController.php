<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Department;
use App\Models\Building;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::with(['department', 'building'])->latest()->get();
        return view('employee.stock.locations.index', compact('locations'));
    }

    public function create()
    {
        $departments = Department::all();

        $buildings = Building::all();
        return view('employee.stock.locations.create', compact('departments', 'buildings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'department_id' => 'required|exists:departments,id',
            'building_id' => 'required|exists:buildings,id',
            'status' => 'required'
        ]);

        Location::create($request->all());
        return redirect()->route('locations.index')->with('success', 'Location added successfully.');
    }

    public function edit(Location $location)
    {
        $departments = Department::all();
        $buildings = Building::all();
        return view('employee.stock.locations.edit', compact('location', 'departments', 'buildings'));
    }

    public function update(Request $request, Location $location)
    {
        $request->validate([
            'name' => 'required|string',
            'department_id' => 'required|exists:departments,id',
            'building_id' => 'required|exists:buildings,id',
            'status' => 'required'
        ]);

        $location->update($request->all());
        return redirect()->route('locations.index')->with('success', 'Location updated successfully.');
    }

    public function destroy(Location $location)
    {
        $location->delete();
        return redirect()->route('locations.index')->with('success', 'Location deleted successfully.');
    }
}
