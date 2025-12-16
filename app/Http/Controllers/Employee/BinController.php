<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Bin;
use App\Models\Rack;
use Illuminate\Http\Request;

class BinController extends Controller
{
    public function index()
    {
        $bins = Bin::with('rack')->latest()->get();
        return view('employee.stock.bins.index', compact('bins'));
    }

    public function create()
    {
        $racks = Rack::where('status', 'active')->get();
        return view('employee.stock.bins.create', compact('racks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rack_id' => 'required|exists:racks,id',
            'title' => 'required',
            'status' => 'required'
        ]);

        Bin::create($request->all());

        return redirect()->route('bins.index')->with('success', 'Bin created successfully.');
    }

    public function edit(Bin $bin)
    {
        $racks = Rack::where('status', 'active')->get();
        return view('employees.stock.bins.edit', compact('bin', 'racks'));
    }

    public function update(Request $request, Bin $bin)
    {
        $request->validate([
            'rack_id' => 'required|exists:racks,id',
            'title' => 'required',
            'status' => 'required'
        ]);

        $bin->update($request->all());

        return redirect()->route('bins.index')->with('success', 'Bin updated successfully.');
    }

    public function destroy(Bin $bin)
    {
        $bin->delete();
        return redirect()->route('bins.index')->with('success', 'Bin deleted.');
    }
}