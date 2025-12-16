<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TaxTitle;
class TaxTitleController extends Controller
{
    public function index()
    {
        $taxes = TaxTitle::latest()->get();
        return view('employee.stock.tax_titles.index', compact('taxes'));
    }

    public function create()
    {
        return view('employee.stock.tax_titles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'percentage' => 'required|numeric|min:0|max:100',
            'status' => 'required'
        ]);

        TaxTitle::create($request->all());

        return redirect()->route('tax-titles.index')->with('success', 'Tax title created successfully.');
    }

    public function edit(TaxTitle $taxTitle)
    {
        return view('employee.stock.tax_titles.edit', compact('taxTitle'));
    }

    public function update(Request $request, TaxTitle $taxTitle)
    {
        $request->validate([
            'title' => 'required',
            'percentage' => 'required|numeric|min:0|max:100',
            'status' => 'required'
        ]);

        $taxTitle->update($request->all());

        return redirect()->route('tax-titles.index')->with('success', 'Tax title updated successfully.');
    }

    public function destroy(TaxTitle $taxTitle)
    {
        $taxTitle->delete();
        return redirect()->route('tax-titles.index')->with('success', 'Tax title deleted.');
    }
}