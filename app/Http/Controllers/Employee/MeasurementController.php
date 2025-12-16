<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Measurement;
use Illuminate\Http\Request;

class MeasurementController extends Controller
{
    public function index()
    {
        $measurements = Measurement::latest()->get();
        return view('employee.stock.measurements.index', compact('measurements'));
    }

    public function create()
    {
        return view('employee.stock.measurements.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'code' => 'required',
            'status' => 'required'
        ]);

        Measurement::create($request->all());

        return redirect()->route('measurements.index')->with('success', 'Measurement created successfully.');
    }

    public function edit(Measurement $measurement)
    {
        return view('employee.stock.measurements.edit', compact('measurement'));
    }

    public function update(Request $request, Measurement $measurement)
    {
        $request->validate([
            'title' => 'required',
            'code' => 'required',
            'status' => 'required'
        ]);

        $measurement->update($request->all());

        return redirect()->route('measurements.index')->with('success', 'Measurement updated successfully.');
    }

    public function destroy(Measurement $measurement)
    {
        $measurement->delete();
        return redirect()->route('measurements.index')->with('success', 'Measurement deleted.');
    }
}