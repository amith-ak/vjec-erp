<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DepartmentHead;
use App\Models\Employee;
use App\Models\EmployeeLeaveApprover;
use App\Models\Principal;
use App\Models\User;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class EmployeeLeaveApproverController extends Controller
{
    public function store(Request $request,$id)
    {
      
        $request->validate([
            'approver1'   =>  'required|numeric',           
            'approver2'   =>  'nullable|numeric',  
            'approver3'   =>  'nullable|numeric',  
            ]);
        
       
        $employee       =  Employee::find($id);
        if(EmployeeLeaveApprover::where('employee_id',$employee->id)->exists())
        {
            $approver              =  EmployeeLeaveApprover::where('employee_id',$employee->id)->first();
        }
        else
        {
            $approver              =  new EmployeeLeaveApprover;
        }
      
        $approver->employee_id =   $employee->id;
        $approver->leaveApprover1   =   $request->approver1;
        $approver->leaveApprover2   =   $request->approver2;
        $approver->leaveApprover3   =   $request->approver3;
        $approver->save();
        
        if($request->approver1)
        {
            $approverEmployee1  = Employee::find($request->approver1);
            $approverEmployee1->is_leaveApprover1 = "yes";
            $approverEmployee1->save();
            
        }
        if($request->approver2)
        {
            $approverEmployee2  = Employee::find($request->approver2);
            $approverEmployee2->is_leaveApprover2 = "yes";
            $approverEmployee2->save();
           
        }
        if($request->approver3)
        {
            $approverEmployee3  = Employee::find($request->approver3);
            $approverEmployee3->is_leaveApprover3 = "yes";
            $approverEmployee3->save();
          
        }
        // if($request->approver1 == "HOD")   
        // {
        //     $deptHead        =  DepartmentHead::where('department_id',$employee->department_id)->where('status',"ongoing")->first();
        //     $leave_approver1 =  User::find($deptHead->user_id); 
        // }
        // if($request->approver1 == "Principal")   
        // {
        //     $principal        =  Principal::where('status',"ongoing")->first();
        //     $leave_approver2  =  User::find($principal->user_id) ;
            
        // }
        // if($request->approver1 == "Manager")   
        // {
        //     $manager        =  Manager::where('status',"ongoing")->first();
        //     $leave_approver2  =  User::find($principal->user_id) ;
            
        // }

        Alert::success('Success', 'Created Successfully');
        return redirect('admin/employee/settings/'.$employee->id); 

    }
}
