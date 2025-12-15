<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LeaveType;
use Yajra\DataTables\Facades\DataTables;
use RealRashid\SweetAlert\Facades\Alert;
use App\Models\EmployeeType;

class LeaveTypeController extends Controller
{

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $leaveTypes = LeaveType::all();

            return DataTables::of($leaveTypes)
                ->addIndexColumn()
                ->addColumn('title', fn($leaveType) => $leaveType->title)
                ->addColumn('type', fn($leaveType) => $leaveType->isPaid ? 'PAID' : 'NON-PAID')  // Use 'type' here
                ->addColumn('status', function($leaveType) {
                    $toggleRoute = route('leave-types.toggle', $leaveType->id);
                    $badgeClass = $leaveType->status == '1' ? 'bg-success' : 'bg-danger';
                    $statusText = $leaveType->status == '1' ? 'Active' : 'Inactive';

                    return "<a href='{$toggleRoute}'><span class='badge {$badgeClass}'>{$statusText}</span></a>";
                })
                ->addColumn('action', function ($leaveType) {
                    $editRoute = route('leave-types.edit', $leaveType->id);
                    return "<a href='{$editRoute}' class='editLeaveType btn btn-primary btn-sm'>Edit</a>";
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        return view('admin.LeaveType.index');
    }


    public function create()
    {
        $employeeTypes =EmployeeType::all();
        return view('admin.LeaveType.create',compact('employeeTypes'));
    }

    public function store(Request $request)
    {

        $employeeType = EmployeeType::find($request->employee_type_id);


        $request->validate([
            'title'             => 'required|string|max:200|unique:leave_types',
            // 'allowed_days'      => 'required|integer',
            'employee_type_id' => 'required|integer', // Validate this field
            'employee_type_id'  => 'required|integer', // Validate this field
            'isPaid'            => 'required|boolean',
            'code'              => 'required|string|max:20|unique:leave_types',
            'employee_type_id' => 'required|integer',
            'haveSubCategory'   => 'required|boolean',
            'employee_type_id'  => 'required|integer',
            'haveSubCategory'   => 'nullable|boolean',
        ]);

        $requests = [
            'title'            => $request->title,
            'allowed_days'     => 0,
            'isPaid'           => $request->isPaid,
            'code'             => $request->code,
            'employeeCategory' => $employeeType->title, 
            'haveSubCategory'  => $request->haveSubCategory,
            'status'           => 1,
            'sub_category_1'   => $request->sub_category_1,
            'sub_category_2'   => $request->sub_category_2,
           
            'employee_type_id' => $request->employee_type_id,
        ];

        LeaveType::create($requests);

        Alert::success('Success', 'Leave Type created successfully');
        return redirect()->route('leave-types.index');
    }

    public function edit($id)
    {
        $employeeTypes =EmployeeType::all();
        $leaveType = LeaveType::findOrFail($id);
        return view('admin.LeaveType.edit', compact('leaveType','employeeTypes'));
    }

    public function update(Request $request, $id)
    {
        
        $request->validate([
            'title'            => 'required|string|max:200|unique:leave_types,title,' . $id,
           // 'allowed_days'     => 'required|integer',
            'isPaid'           => 'required|boolean',
            'code'             => 'required|string|max:20|unique:leave_types,code,' . $id,
            'employee_type_id' => 'required|integer',
            'haveSubCategory'  => 'required|boolean',
            'haveSubCategory'  => 'nullable|boolean',
        ]);

        $leaveType = LeaveType::findOrFail($id);
        $employeeType = EmployeeType::find($request->employee_type_id);
        $leaveType    =  LeaveType::findOrFail($id);
        $employeeType =  EmployeeType::find($request->employee_type_id);

        $leaveType->update([
            'title'            => $request->title,
            'allowed_days'     => 0,
            'isPaid'           => $request->isPaid,
            'code'             => $request->code,
            'employeeCategory' => $employeeType->title, 
            'haveSubCategory'  => $request->haveSubCategory,
            'sub_category_1'   => $request->sub_category_1,
            'sub_category_2'   => $request->sub_category_2,
            'employee_type_id' => $request->employee_type_id,
            'title'            =>    $request->title,
            'allowed_days'     =>    0,
            'isPaid'           =>    $request->isPaid,
            'code'             =>    $request->code,
            'employeeCategory' =>    $employeeType->title, 
            'haveSubCategory'  =>    $request->haveSubCategory,           
            'employee_type_id' =>    $request->employee_type_id,
        ]);

        Alert::success('Success', 'Leave Type updated successfully');
        return redirect()->route('leave-types.index');
    }

    public function destroy($id)
    {
        $leaveType = LeaveType::findOrFail($id);
        $leaveType->delete();

        Alert::success('Success', 'Leave Type deleted successfully');
        return redirect()->route('leave-types.index');
    }

    public function toggle($id)
    {
        $leaveType = LeaveType::findOrFail($id);
        $leaveType->status = $leaveType->status == '1' ? '0' : '1';
        $leaveType->save();

        Alert::success('Success', 'Status updated successfully');
        return redirect()->route('leave-types.index');
    }
}
