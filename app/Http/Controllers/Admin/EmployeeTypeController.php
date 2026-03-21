<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeType;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;
use RealRashid\SweetAlert\SweetAlertServiceProvider;

class EmployeeTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $types = EmployeeType::all();

        return view('admin.empType.all', compact('types'));
    }
    public function toggleStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:employee_types,id',
            'status' => 'required|boolean',
        ]);

        $emp_type = EmployeeType::findOrFail($request->id);
        $status = (bool) $request->status;

        //  Block deactivate if used
        if ($status === false) {

            $isUsed = Employee::where('employeeType_id', $emp_type->id)->exists();

            if ($isUsed) {
                return response()->json([
                    'success' => false,
                    'message' => 'This Employee Type is already assigned to employees. Cannot deactivate.'
                ], 422);
            }
        }

        //  Update status
        $emp_type->status = $status;
        $emp_type->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully.'
        ]);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.empType.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'title'    => 'required|string|max:200',
            'code'  => 'nullable|string|max:200',

        ]);
        if (EmployeeType::where('title', $request->title)->exists()) {
            $employeeType = EmployeeType::where('title', $request->title)->first();

            if ($employeeType) {
                return redirect()->back()->withErrors(['error' => 'Title already exists.'])->withInput();
            }
        } else {
            $requests = [
                'title'         =>  $request->title,
                'code'          =>  $request->code,
                'status'        =>  1,
                'staff_type'    => $request->staff_type,
            ];
            EmployeeType::create($requests);
            Alert::success('Success', 'Updated Successfully');
            return redirect('admin/employeeTypes');
        }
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
    public function edit(EmployeeType $employeeType)
    {
        return response()->json($employeeType); // ✅ MUST be JSON
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'code'  => 'required|string|max:50|unique:employee_types,code,' . $id,
            'staff_type' => 'nullable|in:academic,non_academic',
        ]);

        $type = EmployeeType::findOrFail($id);

        $type->update([
            'title' => $request->title,
            'code'  => $request->code,
            'staff_type' => $request->staff_type,
        ]);

        return redirect()->back()->with('success', 'Updated successfully');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $type = EmployeeType::findOrFail($id);

        //  Check if used in employees table
        $isUsed = Employee::where('employeeType_id', $type->id)->exists();

        if ($isUsed) {
            return redirect()->back()->with('error', 'This Employee Type is assigned to employees. Cannot delete.');
        }

        //  Safe to delete
        $type->delete();

        return redirect()->back()->with('success', 'Employee Type deleted successfully.');
    }
}
