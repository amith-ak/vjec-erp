<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeLeaveApprover;
use App\Models\LongLeave;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class LongLeaveController extends Controller
{
   public function index(Request $request)
   {
      $longLeaves  =  LongLeave::where('user_id',Auth::user()->id)->get();
      return view('employee.longLeave.all',compact('longLeaves'));
   }
   public function createRequest()
   {
    $employee   =  Employee::where('user_id',Auth::user()->id)->first();
    return view('employee.longLeave.create-request',compact('employee'));
   }
   public function storeRequest(Request $request)
   {    
    $request->validate([
        'leaveType'          =>  'required', 
        'fromDate'      =>  'nullable|string|max:200',      
        'toDate'     =>  'nullable|string|max:200',         
        'reason'     =>  'nullable|string|max:200', 
        ]);
        $employee   =  Employee::where('user_id',Auth::user()->id)->first();
        $leaveRequest  =  new LongLeave;
        $leaveRequest->employee_id    =  $employee->id;
        $leaveRequest->user_id        =  Auth::user()->id;
        $leaveRequest->leaveType      =  $request->leaveType;
        $leaveRequest->fromDate       =  $request->fromDate;
        $leaveRequest->toDate         =  $request->toDate;
        $leaveRequest->appliedDate    =  Carbon::now()->toDateString();
        $leaveRequest->reason         =  $request->reason;
        $leaveRequest->document       =  0;
        $leaveRequest->save();
        if($request->leaveFile) {    
         
            $image           =    $request->file('leaveFile');
            $imagename1      =    'longLeave_'.$leaveRequest->id.'_leaveDocument.'.$image->getClientOriginalExtension();
            $destinationpath =    public_path('/longLeave-docs/');
            $image->move($destinationpath,$imagename1);
            $leaveRequest->document   =    "/longLeave-docs/".$imagename1;
            $leaveRequest->save();
           
           }
           Alert::success('Success',"Applied Successfully");
           return redirect('employee/long-leaves');
   }
   public function viewLongLeave($id)
   {
    $leave =  LongLeave::find($id);
   
    if($leave->approver1_status == "forwarded")
    {
        if($leave->approver1_status == "forwarded" && $leave->approver2_status == "forwarded")
        {
           
            return view('employee.leaveRequest.approver3-single-longLeave',compact('leave'));
        }
        else
        {
            return view('employee.leaveRequest.approver2-single-longLeave',compact('leave'));
        }
       
    }    
    else
    {
        return view('employee.leaveRequest.single-longLeave',compact('leave'));
    }
  
   }
   public function changeStatus(Request $request)
   {
    $request->validate([
        'approverType' =>  'required', 
        'remarks'      =>  'nullable|string|max:200',      
        
        ]);
      $approver     =  Employee::where('user_id',Auth::user()->id)->first();      
      $leave        =  LongLeave::find($request->leaveId);
     
      if($approver->is_leaveApprover1 == "yes")
      {
         $leave->approver1_status  =   $request->status;
         $leave->approver1_date    =   Carbon::parse(now()->toDateString());
         if($request->remarks) 
         {
            $leave->remarks1          =    $request->remarks;
         }
       
      
      }
    //   if($approver->is_leaveApprover2 == "yes")
    //   {
    //      $leave->approver2_status  =   $request->status;
    //      $leave->approver2_date    =   Carbon::parse(now()->toDateString()); 
    //      if($request->remarks) 
    //      {
    //         $leave->remarks2          =    $request->remarks;
    //      }
      
    //   }
    //   if($approver->is_leaveApprover3 == "yes")
    //   {
    //      $leave->approver3_status  =   $request->status;
    //      $leave->approver3_date    =   Carbon::parse(now()->toDateString()); 
    //      if($request->remarks) 
    //      {
    //         $leave->remarks3          =    $request->remarks;
    //      }
      
    //   }
      $leave->save();
      $leaveApp  = EmployeeLeaveApprover::where('employee_id',$leave->employee_id)->first();
        
      
      Alert::success('Success', 'Approved Successfully');
      return redirect('employee/leave-requests/view');
   }
   public function changeStatusByApprover2(Request $request)
   {
  
    $request->validate([
        'approverType' =>  'required', 
        'remarks'      =>  'nullable|string|max:200',      
        
        ]);
      $approver     =  Employee::where('user_id',Auth::user()->id)->first();      
      $leave        =  LongLeave::find($request->leaveId);
     
      if($approver->is_leaveApprover2 == "yes")
      {
         $leave->approver2_status  =   $request->status;
         $leave->approver2_date    =   Carbon::parse(now()->toDateString());
         if($request->remarks) 
         {
            $leave->remarks2          =    $request->remarks;
         }
      }
      $leave->save();
      
      Alert::success('Success', 'Approved Successfully');
      return redirect('employee/leave-requests/view');
   }
   public function changeStatusByApprover3(Request $request)
   {
    $request->validate([
        'approverType' =>  'required', 
        'remarks'      =>  'nullable|string|max:200',      
        
        ]);
      $approver     =  Employee::where('user_id',Auth::user()->id)->first();      
      $leave        =  LongLeave::find($request->leaveId);
     
      if($approver->is_leaveApprover3 == "yes")
      {
         $leave->approver3_status  =   $request->status;
         $leave->approver3_date    =   Carbon::parse(now()->toDateString());
         if($request->remarks) 
         {
            $leave->remarks3          =    $request->remarks;
         }
      }
      $leave->leaveStatus = "approved";
      $leave->save();
      
      Alert::success('Success', 'Approved Successfully');
      return redirect('employee/leave-requests/view');
   }
   public function rejectionByApprover3(Request $request,$id)
   {
    
    $leave = LongLeave::find($id);
    $leave->rejectReason  =   $request->reason;
    $leave->leaveStatus        =   "rejected";
    $leave->approver3_status   =   "rejected";
    if($request->remarks) 
    {
       $leave->remarks3       =    $request->remarks;
    }
    $leave->approver3_date    =   Carbon::parse(now()->toDateString());
    $leave->save();
    Alert::success('Success', 'Rejected Successfully');
    return back();

   }
}
