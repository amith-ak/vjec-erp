<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\CompensatoryLeaveRequest;
use App\Models\Employee;
use App\Models\EmployeeCompensatoryLeave;
use App\Models\EmployeeLeaveApprover;
use App\Models\EmployeeLeaveSet;
use App\Models\Leave;
use App\Models\LeaveSet;
use App\Models\LeaveSetTitle;
use App\Models\LongLeave;
use App\Models\RolePermission;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class LeaveManagementController extends Controller
{
   public function viewAll(Request $request)
   {
     
    $approver     =  Employee::where('user_id',Auth::user()->id)->first();     
   
    $approver1Id  =  $approver->id;
    if($approver->is_leaveApprover1 == "yes")
    {
      $leaveDetails =  Leave::join('employee_leave_approvers', 'leaves.employee_id', '=', 'employee_leave_approvers.employee_id')
                              ->where(function ($query) use ($approver1Id) {
                                    $query->where('employee_leave_approvers.leaveApprover1', $approver1Id)                                ;
                              })
                              ->select('leaves.*') // Select the columns you need from the leaves table
                              ->get();
      $longLeaves  =  LongLeave::join('employee_leave_approvers', 'long_leaves.employee_id', '=', 'employee_leave_approvers.employee_id')
                                    ->where(function ($query) use ($approver1Id) {
                                          $query->where('employee_leave_approvers.leaveApprover1', $approver1Id)                                ;
                                    })
                                    ->select('long_leaves.*') // Select the columns you need from the leaves table
                                    ->get();                       
      }
    if($approver->is_leaveApprover2 == "yes")
    {
      $leaveDetails =  Leave::join('employee_leave_approvers', 'leaves.employee_id', '=', 'employee_leave_approvers.employee_id')
                        ->where(function ($query) use ($approver1Id) {
                              $query->where('employee_leave_approvers.leaveApprover2', $approver1Id) 
                                                ;
                        })
                        ->select('leaves.*') // Select the columns you need from the leaves table
                        ->get();
      $longLeaves  =  LongLeave::join('employee_leave_approvers', 'long_leaves.employee_id', '=', 'employee_leave_approvers.employee_id')
                        ->where(function ($query) use ($approver1Id) {
                              $query->where('employee_leave_approvers.leaveApprover2', $approver1Id)->where('approver1_status',"forwarded")                                ;
                        })
                        ->select('long_leaves.*') // Select the columns you need from the leaves table
                        ->get();  
    }
    if($approver->is_leaveApprover3 == "yes")
    {
      $leaveDetails =  Leave::join('employee_leave_approvers', 'leaves.employee_id', '=', 'employee_leave_approvers.employee_id')
                        ->where(function ($query) use ($approver1Id) {
                              $query->where('employee_leave_approvers.leaveApprover3', $approver1Id)->where('leaves.leaveApprover1_status',"approved")->where('leaves.leaveApprover2_status',"approved")
                                                ;
                        })
                        ->select('leaves.*') // Select the columns you need from the leaves table
                        ->get();
      $longLeaves  =  LongLeave::join('employee_leave_approvers', 'long_leaves.employee_id', '=', 'employee_leave_approvers.employee_id')
                        ->where(function ($query) use ($approver1Id) {
                              $query->where('employee_leave_approvers.leaveApprover3', $approver1Id)->where('long_leaves.approver1_status',"forwarded")->where('long_leaves.approver2_status',"forwarded")                                 ;
                        })
                        ->select('long_leaves.*') // Select the columns you need from the leaves table
                        ->get();  
    }
    
  
                   
    return view('employee.leaveRequest.all',compact('leaveDetails','longLeaves'));                 
       
   }
   public function viewLeave($id)
   {
      $leave             =  Leave::findorfail($id);
      $total_days        =  0;
      $same_type_leaves  =  Leave::where('userId',$leave->employee->user_id)->where('leaveType_id',$leave->leaveType->id)->where('status',"approved")->get();
     foreach ($same_type_leaves as $item)
     {
         $total_days += $item->leaveCount;
     }
     if (EmployeeLeaveSet::where('employee_id', $leave->employee->id)->exists())
     {
       $empLeaveSet    =   EmployeeLeaveSet::where('employee_id', $leave->employee->id)->first();
      //  $groupTitle     =   LeaveSetTitle::find($empLeaveSet->leave_set_title_id);
      //  $leaveSet       =   LeaveSet::where('leave_set_title_id',$groupTitle->id)->where('leave_category_id',$leave->leaveType->id)->first();
      //  $availableCount =   $leaveSet->count - $total_days;
     
       $leaveSet = LeaveSet::where('leave_set_title_id', $empLeaveSet->leave_set_title_id)
                              ->where('leave_category_id', $leave->leaveType->id)
                              ->first();
         $availableCount = $leaveSet ? $leaveSet->count - $total_days : 0;
     }
     else
     {
      $availableCount = 0;
     }
    
      return view('employee.leaveRequest.single-leave',compact('leave','total_days','availableCount'));

   }
   public function changeLeaveStatus(Request $request,$id)
   {
      $approver     =  Employee::where('user_id',Auth::user()->id)->first();     
   
      $leave        =  Leave::findorfail($id);     
      $request->validate([
         'status'          =>  'required',
         ]);
         if($approver->is_leaveApprover1 == "yes")
         {
            $leave->leaveApprover1_status  =   $request->status;
            $leave->leaveApprover1_date    =   Carbon::parse(now()->toDateString()); 
         
         }
         if($approver->is_leaveApprover2 == "yes")
         {
            $leave->leaveApprover2_status  =   $request->status;
            $leave->leaveApprover2_date    =   Carbon::parse(now()->toDateString()); 
         
         }
         if($approver->is_leaveApprover3 == "yes")
         {
            $leave->leaveApprover3_status  =   $request->status;
            $leave->leaveApprover3_date    =   Carbon::parse(now()->toDateString()); 
         
         }
         $leave->save();
       
        
         $leaveApp  = EmployeeLeaveApprover::where('employee_id',$leave->employee_id)->first();
        
         if($leaveApp->leaveApprover1 != 0)
         {
            if($leaveApp->leaveApprover2 != 0 || $leaveApp->leaveApprover3 != 0 )
            {
               if($leave->leaveApprover1_status == "approved" && $leave->leaveApprover2_status == "approved")
               {
                  $leave->status = "approved";
                  $leave->save();
               }
              

            }
            elseif($leaveApp->leaveApprover2 != 0 && $leaveApp->leaveApprover3 != 0 )
            {
               if($leave->leaveApprover1_status == "approved" && $leave->leaveApprover2_status == "approved" && $leave->leaveApprover3_status == "approved")
               {
                  $leave->status = "approved";
                  $leave->save();
               }
            }
           
         }
           

         Alert::success('Success', 'Approved Successfully');
         return redirect('employee/leave-requests/view');
       

   }
   public function storerejectReason(Request $request,$id)
   {
      $approver     =  Employee::where('user_id',Auth::user()->id)->first();     
   
      $leave             =  Leave::findorfail($id); 
          $request->validate([
                           'reason'          =>  'required',
                           ]);
         if($approver->is_leaveApprover1 == "yes")
         {
            $leave->reject_reason          =   $request->reason;
            $leave->leaveApprover1_status  =   "rejected";
            $leave->leaveApprover1_date    =   Carbon::parse(now()->toDateString()); 
      
         }
         if($approver->is_leaveApprover2 == "yes")
         {
            $leave->reject_reason          =   $request->reason;
            $leave->leaveApprover1_status  =   "rejected";        
            $leave->leaveApprover2_date    =   Carbon::parse(now()->toDateString()); 
         
         }
         if($approver->is_leaveApprover3 == "yes")
         {
            $leave->reject_reason          =   $request->reason;
            $leave->leaveApprover1_status  =   "rejected";         
            $leave->leaveApprover3_date    =   Carbon::parse(now()->toDateString()); 
         
         }
         $leave->status = "rejected";
         $leave->save();
         Alert::success('Success', 'rejected Successfully');
         return redirect('employee/leave-requests/view');
   }
   public function allCompOffs(Request $request)
   {
      $approver     =  Employee::where('user_id',Auth::user()->id)->first();     
   
      $approver1Id  =  $approver->id;
      if($approver->is_leaveApprover1 == "yes")
      {
        $leaves =  CompensatoryLeaveRequest::join('employee_leave_approvers', 'compensatory_leave_requests.employee_id', '=', 'employee_leave_approvers.employee_id')
                  ->where(function ($query) use ($approver1Id) {
                        $query->where('employee_leave_approvers.leaveApprover1', $approver1Id)                                ;
                  })
        ->select('compensatory_leave_requests.*') // Select the columns you need from the leaves table
        ->get();
      }
      if($approver->is_leaveApprover2 == "yes")
      {
        $leaves =  CompensatoryLeaveRequest::join('employee_leave_approvers', 'compensatory_leave_requests.employee_id', '=', 'employee_leave_approvers.employee_id')
        ->where(function ($query) use ($approver1Id) {
              $query->where('employee_leave_approvers.leaveApprover2', $approver1Id) 
                                  ;
        })
        ->select('compensatory_leave_requests.*') // Select the columns you need from the leaves table
        ->get();
      }
    // dd($leaveDetails) ;
     return view('employee.leaveRequest.view-all-compOff-request',compact('leaves'));
    
   }
   public function singleCompOffs($id)
   {
      $leave  =  CompensatoryLeaveRequest::find($id);
      return view('employee.leaveRequest.single-compOff-request',compact('leave'));

   }
   public function changeCompStatus(Request $request)
   {
      $approver     =  Employee::where('user_id',Auth::user()->id)->first();      
      $leave        =  CompensatoryLeaveRequest::find($request->leaveId);
      if($approver->is_leaveApprover1 == "yes")
      {
         $leave->leaveApprover1_status  =   $request->status;
         $leave->leaveApprover1_date    =   Carbon::parse(now()->toDateString()); 
      
      }
      if($approver->is_leaveApprover2 == "yes")
      {
         $leave->leaveApprover2_status  =   $request->status;
         $leave->leaveApprover2_date    =   Carbon::parse(now()->toDateString()); 
      
      }
      if($approver->is_leaveApprover3 == "yes")
      {
         $leave->leaveApprover3_status  =   $request->status;
         $leave->leaveApprover3_date    =   Carbon::parse(now()->toDateString()); 
      
      }
      $leave->save();
      $leaveApp  = EmployeeLeaveApprover::where('employee_id',$leave->employee_id)->first();
        
      if($leaveApp->leaveApprover1 != 0)
      {
         if($leaveApp->leaveApprover2 != 0 || $leaveApp->leaveApprover3 != 0 )
         {
            if($leave->leaveApprover1_status == "approved" && $leave->leaveApprover2_status == "approved")
            {
               $leave->status = "approved";
               $leave->save();
            }
           

         }
         elseif($leaveApp->leaveApprover2 != 0 && $leaveApp->leaveApprover3 != 0 )
         {
            if($leave->leaveApprover1_status == "approved" && $leave->leaveApprover2_status == "approved" && $leave->leaveApprover3_status == "approved")
            {
               $leave->status = "approved";
               $leave->save();
            }
         }
        
      }
      Alert::success('Success', 'Approved Successfully');
      return redirect('employee/compsensatoryRequest/all');
   }
   public function storerejectCompOff(Request $request,$id)
   {
      $approver     =  Employee::where('user_id',Auth::user()->id)->first();     
   
      $leave        =  CompensatoryLeaveRequest::findorfail($id); 
          $request->validate([
                           'reason'          =>  'required',
                           ]);
         if($approver->is_leaveApprover1 == "yes")
         {
            $leave->reject_reason          =   $request->reason;
            $leave->leaveApprover1_status  =   "rejected";
            $leave->leaveApprover1_date    =   Carbon::parse(now()->toDateString()); 
      
         }
         if($approver->is_leaveApprover2 == "yes")
         {
            $leave->reject_reason          =   $request->reason;
            $leave->leaveApprover1_status  =   "rejected";        
            $leave->leaveApprover2_date    =   Carbon::parse(now()->toDateString()); 
         
         }
         if($approver->is_leaveApprover3 == "yes")
         {
            $leave->reject_reason          =   $request->reason;
            $leave->leaveApprover1_status  =   "rejected";         
            $leave->leaveApprover3_date    =   Carbon::parse(now()->toDateString()); 
         
         }
         $leave->status = "rejected";
         $leave->save();
         Alert::success('Success', 'rejected Successfully');
         return redirect('employee/compsensatoryRequest/all');
   }
   public function viewcompOffLeaves(Request $request)
   {
     
      $approver     =  Employee::where('user_id',Auth::user()->id)->first();     
     
      $approver1Id  =  $approver->id;
      if($approver->is_leaveApprover1 == "yes")
      {
        $leaveDetails =  EmployeeCompensatoryLeave::join('employee_leave_approvers', 'employee_compensatory_leaves.employee_id', '=', 'employee_leave_approvers.employee_id')
        ->where(function ($query) use ($approver1Id) {
              $query->where('employee_leave_approvers.leaveApprover1', $approver1Id)                                ;
        })
        ->select('employee_compensatory_leaves.*') // Select the columns you need from the leaves table
        ->get();
      }
      if($approver->is_leaveApprover2 == "yes")
      {
        $leaveDetails =  EmployeeCompensatoryLeave::join('employee_leave_approvers', 'employee_compensatory_leaves.employee_id', '=', 'employee_leave_approvers.employee_id')
        ->where(function ($query) use ($approver1Id) {
              $query->where('employee_leave_approvers.leaveApprover2', $approver1Id) 
                                  ;
        })
        ->select('employee_compensatory_leaves.*') // Select the columns you need from the leaves table
        ->get();
      }
      
   
                     
      return view('employee.leaveRequest.all-compOff-leaves',compact('leaveDetails'));                 
         
   }
   public function singlecompOffLeave($id)
   {
      $leave =  EmployeeCompensatoryLeave::find($id);
      return view('employee.leaveRequest.single-compOff-leave',compact('leave'));
     
   }
   public function changecompOffLeave(Request $request,$id)
   {
      $approver     =  Employee::where('user_id',Auth::user()->id)->first();
      $leave        =  EmployeeCompensatoryLeave::findorfail($id);  
     
      if($leave->viewCompOffReq->status == "expired")
      {
         Alert::warning('Warning', 'You cannnot use this compensatory option it is expired!');
         return back();
      }
      if($leave->viewCompOffReq->dayCount < $leave->leaveCount)
      {
         Alert::warning('Warning', 'Please check again!');
         return back();
      }

      $request->validate([
         'status'          =>  'required',
         ]);
         if($approver->is_leaveApprover1 == "yes")
         {
            $leave->leaveApprover1_status  =   $request->status;
            $leave->leaveApprover1_date    =   Carbon::parse(now()->toDateString()); 
         
         }
         if($approver->is_leaveApprover2 == "yes")
         {
            $leave->leaveApprover2_status  =   $request->status;
            $leave->leaveApprover2_date    =   Carbon::parse(now()->toDateString()); 
         
         }
         if($approver->is_leaveApprover3 == "yes")
         {
            $leave->leaveApprover3_status  =   $request->status;
            $leave->leaveApprover3_date    =   Carbon::parse(now()->toDateString()); 
         
         }
         $leave->save();
       
        
         $leaveApp  = EmployeeLeaveApprover::where('employee_id',$leave->employee_id)->first();
        
         if($leaveApp->leaveApprover1 != 0)
         {
            if($leaveApp->leaveApprover2 != 0 || $leaveApp->leaveApprover3 != 0 )
            {
               if($leave->leaveApprover1_status == "approved" && $leave->leaveApprover2_status == "approved")
               {
                  $leave->status = "approved";
                  $leave->save();
               }
              

            }
            elseif($leaveApp->leaveApprover2 != 0 && $leaveApp->leaveApprover3 != 0 )
            {
               if($leave->leaveApprover1_status == "approved" && $leave->leaveApprover2_status == "approved" && $leave->leaveApprover3_status == "approved")
               {
                  $leave->status = "approved";
                  $leave->save();
               }
            }
            $compRequest = CompensatoryLeaveRequest::find($leave->viewCompOffReq->id);
            $compRequest->dayCount = $compRequest->dayCount - $leave->leaveCount;
            $compRequest->status  = "cleared";
            $compRequest->save();
           
         }
        
           

         Alert::success('Success', 'Approved Successfully');
         return redirect('employee/leave-requests/view');
       

   }

}
