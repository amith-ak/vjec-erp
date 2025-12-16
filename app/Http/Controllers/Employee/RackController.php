<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Rack;
class RackController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $racks = Rack::latest()->get();
        return view('employee.stock.racks.index', compact('racks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('employee.stock.racks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'position' => 'nullable|integer',
            'status' => 'required'
        ]);

        Rack::create($request->all());

        return redirect()->route('racks.index')->with('success', 'Rack created successfully.');
    }

    public function edit(Rack $rack)
    {
        return view('employee.stock.racks.edit', compact('rack'));
    }

    public function update(Request $request, Rack $rack)
    {
        $request->validate([
            'title' => 'required',
            'position' => 'nullable|integer',
            'status' => 'required'
        ]);

        $rack->update($request->all());

        return redirect()->route('racks.index')->with('success', 'Rack updated successfully.');
    }

    public function destroy(Rack $rack)
    {
        $rack->delete();
        return redirect()->route('racks.index')->with('success', 'Rack deleted.');
    }
}
