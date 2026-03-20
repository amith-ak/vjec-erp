<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeBank;
use App\Models\EmployeeLeaveApprover;
use App\Models\EmployeeLeaveSet;
use App\Models\EmployeeLeaveType;
use App\Models\EmployeeRole;
use App\Models\LeaveApprover;
use App\Models\LeaveSet;
use App\Models\LeaveSetTitle;
use App\Models\LeaveType;
use App\Models\Role;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class EmployeeSettingsController extends Controller
{
   public function index($id)
   {
    
   
    $employee = Employee::with([
                            'allAppointments.viewDepartment',
                            'allAppointments.viewDesignation'
                        ])->findOrFail($id);
    if(EmployeeLeaveSet::where('employee_id',$employee->id)->exists())
    {
        $empLeaveset    =  EmployeeLeaveSet::where('employee_id',$employee->id)->first(); 
        $leaveSets      =  LeaveSet::where('leave_set_title_id',$empLeaveset->leave_set_title_id)->get();
       
    }
    else
    {
        $empLeaveset = []; 
        $leaveSets   = [];
    }
    if(EmployeeBank::where('employee_id',$employee->id)->exists())
    {
        $empBank    =  EmployeeBank::where('employee_id',$employee->id)->first();
    }
    else
    {
        $empBank = null;
    }
   
    if(EmployeeLeaveApprover::where('employee_id',$employee->id)->exists())
    {
        $leaveApprover  =  EmployeeLeaveApprover::where('employee_id',$employee->id)->first();   
    }
    else{
        $leaveApprover  =  null;
    }
    $roles              =    Role::where('status',1)->get();
    $leaveSetTitles     =    LeaveSetTitle::where('status',1)->get();
    $approvers          =    LeaveApprover::where('status',1)->get();    
   
    return view('admin.employee.employee-basic-settings',compact('employee','empLeaveset','leaveSetTitles','leaveSets','empBank','leaveApprover','roles','approvers'));
   }
   public function storeLeaveSet(Request $request,$id)
   {
    $employee      =  Employee::find($id);      
    $request->validate([ 
        'leaveSet_id'  =>  'required|numeric',                          
         ]);
    if(EmployeeLeaveSet::where('employee_id',$employee->id)->exists())
    {
        $empLeaveSet        =   EmployeeLeaveSet::where('employee_id',$employee->id)->first();
    }
    else
    {
        $empLeaveSet        =   new EmployeeLeaveSet;
    }
    $empLeaveSet->employee_id           =   $employee->id;
    $empLeaveSet->leave_set_title_id    =   $request->leaveSet_id;
    $empLeaveSet->status                =   1;
    $empLeaveSet->save();

    //Add details to employee leave details
    $leaveSets  =  LeaveSet::where('leave_set_title_id',$request->leaveSet_id)->get();
    foreach($leaveSets as $leaveSet)
    {
        if(EmployeeLeaveType::where('employee_id',$employee->id)->where('leaveType_id',$leaveSet->leave_category_id)->exists())
        {
            $employeeLeaveType =EmployeeLeaveType::where('employee_id',$employee->id)->where('leaveType_id',$leaveSet->leave_category_id)->first();
        }
        else{
            $employeeLeaveType =  new EmployeeLeaveType; 
        }
        $employeeLeaveType->employee_id   =  $employee->id; 
        $employeeLeaveType->leaveType_id  =  $leaveSet->leave_category_id; 
        $employeeLeaveType->maxCount      =  $leaveSet->count; 
        $employeeLeaveType->takenCount    =  0; 
        $employeeLeaveType->balancedCount  =  $leaveSet->count; 
        $employeeLeaveType->save();        

    }
    Alert::success('Success', 'Updated Successfully');
    return back();

   
   }
   public function assignRoles(Request $request,$id)
   {
    $employee  =  Employee::find($id);
      
       $request->validate([            
        'roleId'           =>  'required|numeric',                                
         ]); 
         EmployeeRole::create([
            'employee_id' => $employee->id,
            'role_id'     => $request->roleId,          
            'status'      => 1,
        ]);

        Alert::success('Success', 'Assigned successfully');
        return back();
   }
   public function editLeaveSet($id)
   {

   }
}
