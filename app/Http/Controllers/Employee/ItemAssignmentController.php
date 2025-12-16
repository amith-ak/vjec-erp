<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\Category;
use App\Models\Department;
use App\Models\Location;
use App\Models\ItemAssignment;
class ItemAssignmentController extends Controller
{
    public function index()
    {
        $assignments = \App\Models\ItemAssignment::with(['category', 'purchase', 'department', 'location'])->get();

        return view('employee.stock.assignments.index', compact('assignments'));
    }

    public function create()
    {
        return view('employee.stock.assignments.create', [
            'purchases' => Purchase::where('current_stock_count', '>', 0)->get(),
            'categories' => Category::all(),
            'departments' => Department::all(),
            'locations' => Location::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'purchase_id' => 'required|exists:purchases,id',
            'category_id' => 'required|exists:categories,id',
            'department_id' => 'required|exists:departments,id',
            'location_id' => 'required|exists:locations,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $purchase = Purchase::findOrFail($request->purchase_id);

        if ($purchase->current_stock_count < $request->quantity) {
            return back()->withErrors(['quantity' => 'Not enough stock available.']);
        }

        // Deduct from stock
        $purchase->current_stock_count -= $request->quantity;
        $purchase->save();

        // Save assignment
        ItemAssignment::create($request->all());

        return redirect()->route('assignments.index')->with('success', 'Item assigned successfully.');
    }

}
