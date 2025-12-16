<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Building;
class BuildingController extends Controller
{
    public function index()
    {
        $buildings = Building::latest()->get();
        return view('employee.stock.buildings.index', compact('buildings'));
    }

    public function create()
    {
        return view('employee.stock.buildings.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'status' => 'required'
        ]);

        Building::create($request->all());
        return redirect()->route('buildings.index')->with('success', 'Building added successfully.');
    }

    public function edit(Building $building)
    {
        return view('employee.stock.buildings.edit', compact('building'));
    }

    public function update(Request $request, Building $building)
    {
        $request->validate([
            'title' => 'required|string',
            'status' => 'required'
        ]);

        $building->update($request->all());
        return redirect()->route('buildings.index')->with('success', 'Building updated successfully.');
    }

    public function destroy(Building $building)
    {
        $building->delete();
        return redirect()->route('buildings.index')->with('success', 'Building deleted successfully.');
    }
}
