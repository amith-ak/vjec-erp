<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\PurchaseRequest;
use App\Models\RequestType;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PurchaseRequestController extends Controller
{
    public function index()
    {
        $requests = PurchaseRequest::where('employee_id', Auth::id())
                    ->orderBy('id', 'asc')
                    ->get();

        return view('employee.purchase_requests.index', compact('requests'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'request_type_id' => 'required',
            'category_id' => 'required',
            'sub_category_id' => 'required',
            'item_name' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'budget_copy' => 'required|file|mimes:pdf,jpg,png',
            'justification_note' => 'nullable|file|mimes:pdf,jpg,png',
        ]);

        $budgetCopyPath = $request->file('budget_copy')->store('budget_copies','public');
        $justificationPath = $request->hasFile('justification_note')
            ? $request->file('justification_note')->store('justifications','public')
            : null;

        PurchaseRequest::create([
            'request_type_id' => $request->request_type_id,
            'category_id' => $request->category_id,
            'sub_category_id' => $request->sub_category_id,
            'employee_id' => Auth::id(),
            'item_name' => $request->item_name,
            'quantity' => $request->quantity,
            'price_per_unit' => $request->price_per_unit,
            'total_amount' => $request->total_amount,
            'budget_copy' => $budgetCopyPath,
            'justification_note' => $justificationPath,
            'status' => 'pending',
        ]);

        return redirect()->route('purchase-requests.index')->with('success','Purchase request submitted successfully');
    }
}
