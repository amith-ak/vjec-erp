<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\MaterialRequest;
use App\Models\RequestType;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaterialRequestController extends Controller
{
    public function index()
    {
        $requests = MaterialRequest::where('employee_id', Auth::id())->latest()->get();
        return view('employee.material_requests.index', compact('requests'));
    }

    public function create()
    {
        $requestTypes = RequestType::all();
        $categories = Category::all();
        return view('employee.material_requests.create', compact('requestTypes','categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'request_type_id' => 'required',
            'category_id' => 'required',
            'sub_category_id' => 'required',
            'item_id' => 'nullable',
            'quantity' => 'required|integer|min:1',
        ]);

        $material = MaterialRequest::create([
            'request_type_id' => $request->request_type_id,
            'category_id' => $request->category_id,
            'sub_category_id' => $request->sub_category_id,
            'item_id' => $request->item_id,
            'employee_id' => Auth::id(),
            'quantity' => $request->quantity,
            'status' => 'pending',
        ]);

        return redirect()->route('material-requests.index')->with('success','Material request submitted successfully');
    }
}
