<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\LeaveApprover;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class LeaveApproverController extends Controller
{
    public function remove($id)
    {
       $approver = LeaveApprover::find($id);
       $approver->delete();
       Alert::success('Success', 'Removed Successfully');
       return back();
    }
    public function create()
    {
        $leaveApprovers  =  LeaveApprover::all();
        $employees    =  Employee::where('status',1)->get();
        $departments  =  Department::where('status',1)->get();
        $designations =  Designation::where('status',1)->get();       
        return view('admin.leaveApprover.create',compact('employees','departments','designations','leaveApprovers'));
    }
    public function store(Request $request)
    {
       
        $request->validate([
                    'employeeId'         => 'required|numeric',     
                        ]);
        $employee       =  Employee::find($request->employeeId); 
                 
        $leaveApprover  = new LeaveApprover;
        $leaveApprover->employee_id     =   $employee->id;
        $leaveApprover->designation_id  =   $employee->designation_id;
        $leaveApprover->department_id   =   $employee->department_id;
        $leaveApprover->user_id         =   $employee->user_id;
        $leaveApprover->save();
        $employee->is_leaveApprover     =   "yes";
        $employee->save();
        Alert::success('Success', 'Updated Successfully');
        return back();

    }
}
