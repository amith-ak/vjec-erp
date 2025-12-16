<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AssetType;
class AssetTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $assetTypes = AssetType::latest()->get();
        return view('employee.stock.asset_types.index', compact('assetTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('employee.stock.asset_types.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:asset_types,name',
            'status' => 'required'
        ]);

        AssetType::create($request->only('name', 'status'));

        return redirect()->route('asset-types.index')->with('success', 'Asset Type created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $assetType = AssetType::findOrFail($id);
        return view('employee.stock.asset_types.edit', compact('assetType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:asset_types,name,' . $id,
            'status' => 'required'
        ]);

        $assetType = AssetType::findOrFail($id);
        $assetType->update($request->only('name', 'status'));

        return redirect()->route('asset-types.index')->with('success', 'Asset Type updated successfully.');
    }

    public function destroy($id)
    {
        $assetType = AssetType::findOrFail($id);
        $assetType->delete();

        return redirect()->route('asset-types.index')->with('success', 'Asset Type deleted.');
    }
}