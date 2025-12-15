<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\CompensatoryLeaveRequest;
use App\Models\Department;
use App\Models\DepartmentHead;
use App\Models\Employee;
use App\Models\EmployeeCompensatoryLeave;
use App\Models\EmployeeLeaveApprover;
use App\Models\EmployeeLeaveSet;
use App\Models\EmployeeLeaveType;
use App\Models\GroupSession;
use App\Models\Holiday;
use App\Models\HolidaySet;
use App\Models\Leave;
use App\Models\LeaveApprover;
use App\Models\LeaveSet;
use App\Models\LeaveSetTitle;
use App\Models\LeaveType;
use App\Models\User;
use App\Models\WorkSession;
use App\Notifications\CompLeaveApprovalNotification;
use App\Notifications\LeaveApprovalNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class LeaveController extends Controller
{
    public function applyLeave()
    {
        $employee     =  Employee::where('user_id',Auth::user()->id)->first();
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
        return view('employee.apply-leave',compact('employee','empLeaveset','leaveSets'));
    }
    public function storeLeave(Request $request)
    {
   
    $request->validate([
     'leaveType'          =>  'required',           
     'leave_date_range'   =>  'required',  
     'start_session'      =>  'nullable|string|max:200',      
     'end_session'        =>  'nullable|string|max:200', 
     'leaveSubcategory'   =>  'nullable', 
     'halfDay'            =>  'nullable|string|max:200',  
     'reason'             =>  'nullable|string|max:200', 
     ]);
     $dateRange     =   $request->leave_date_range;
     list($startDate, $endDate) = explode('- ', $dateRange);
     $start         =   \Carbon\Carbon::parse($startDate);
     $end           =   \Carbon\Carbon::parse($endDate);   
     $startSession  =   $request->start_session;
     $endSession    =   $request->end_session;   
     $totalDays     =   $start->diffInDays($end) + 1;   
     $leaveCount    =   0;

     // Handle start date session
     if ($startSession === 'afternoon') {
         $leaveCount += 0.5;
     } elseif ($startSession === 'full-day') {
        $leaveCount += 1; // Full day
     } 
     // Handle end date session (only if start and end dates are different)
     if ($totalDays > 1)
      {
         if ($endSession === 'half-day') {
             $leaveCount += 0.5;
         } else {
             $leaveCount += 1; // Full day
         }
 
          $leaveCount += max(0, $totalDays - 2); // Full days between start and end
     } 

     $employee     =    Employee::where('user_id',Auth::user()->id)->first(); 
     $groupSession =    GroupSession::where('group_title_id',$employee->viewGroupTitle->leave_set_title_id)->first();
     $shift        =    WorkSession::where('id',$groupSession->session_id)->first();
     $total_days   =     0;
     if(LeaveType::where('code',$request->leaveType)->exists())
     {
        $leaveType    =    LeaveType::where('code',$request->leaveType)->first(); 
    
     }
     if(LeaveSet::where('leave_set_title_id',$employee->viewGroupTitle->leave_set_title_id)->exists())
     {
        $leaveSet      = LeaveSet::where('leave_set_title_id',$employee->viewGroupTitle->leave_set_title_id)->where('leave_category_id',$leaveType->id)->first();
     }
    
     $same_type_leaves  = Leave::where('userId',Auth::user()->id)->where('leaveType_id',$request->leavetype)->get();
     foreach ($same_type_leaves as $item)
     {
         $total_days += $item->leaveCount;
     }
   
     if ($total_days > $leaveSet->count)
     {
         Alert::error('Sorry!','Your limit is over.');
         return redirect()->back();
     }
     
     $from_date = $start->format('Y-m-d');
     $end_date  = $end->format('Y-m-d');
     if (Leave::where('userId',Auth::user()->id)->where('fromdate','<=',$from_date)->where('toDate','>=',$end_date)
         ->where('leaveType_id',$leaveType->id)
         ->where('session',$request->session)
         ->exists())
     {
         Alert::error('Sorry!','Already a leave on this date');
         return redirect()->back();
     }
     
    if (!EmployeeLeaveType::where('leaveType_id',$leaveType->id)->exists())
     {
         Alert::error('Sorry!','This leave type is not assigned for you.');
         return redirect()->back();
     }
     if(EmployeeLeaveType::where('leaveType_id',$leaveType->id)->exists())
     {
        $empleavetype = EmployeeLeaveType::where('leaveType_id',$leaveType->id)->first();
        if ($empleavetype->balancedCount <= 0)
        {
            Alert::info('Sorry!','Current leave application has exceeded the '.$leaveType->title.' balance  !');
            return redirect()->back();
        }
     
     }
     // holiday checking
     if (EmployeeLeaveSet::where('employee_id', $employee->id)->exists())
      {
        $empLeaveSet =   EmployeeLeaveSet::where('employee_id', $employee->id)->first();
        $groupTitle  =   LeaveSetTitle::find($empLeaveSet->leave_set_title_id);
        $holidaySets =   HolidaySet::where('group_title_id', $groupTitle->id)->pluck('holiday_id');
        $holidays    =   Holiday::whereIn('id', $holidaySets)->get(['start_date', 'end_date']);
      
        $disabledDates = [];  
        foreach ($holidays as $holiday)
        {
            $current = Carbon::parse($holiday->start_date);
            $end = Carbon::parse($holiday->end_date);
    
            while ($current <= $end) {
                $disabledDates[] = $current->format('Y-m-d');
                $current->addDay();
            }
            } 
      }
     
      $start_date = Carbon::parse($from_date);
      $end_Date   = Carbon::parse($end_date);
      $dateRange  = [];
     for ($date = $start_date; $date->lte($end_Date); $date->addDay()) 
     {
         $dateRange[] = $date->format('Y-m-d');
     }

     // Check if any of the requested dates are in the holiday array
     $overlappingDates = array_intersect($dateRange, $disabledDates);
 
     if (!empty($overlappingDates)) {
        Alert::info('Sorry!','Some of the selected dates are holidays '.$overlappingDates);
            return redirect()->back();
        
     }
    
     $leave        =    new Leave;  
     $leave->userId            =   Auth::user()->id;
     $leave->employee_id       =   $employee->id;
     $leave->leaveType_id      =   $leaveType->id; 
     $leave->leaveSubCategory  =   $request->leaveSubcategory;  
     $leave->fromDate          =   $from_date; 
     $leave->toDate            =   $end_date; 
     $leave->leaveCount        =   $leaveCount; 
     $leave->reason            =   $request->reason; 
     $leave->session           =   $request->session; 
     if($request->session == "first_half")
     {
        $leave->session_fromTime  =   $shift->inTime; 
        $leave->session_endTime   =   $shift->halfDay; 
     }
     elseif($request->session == "second_half")
     {
        $leave->session_fromTime    =   $shift->afternoonstartTime; 
        $leave->session_endTime     =   $shift->outTime; 
     }

     $leave->startSession           =   $request->start_session; 
     $leave->endSession             =   $request->end_session; 
     $leave->status                 =   "applied"; 
     $leave->leaveApprover1_status  =   "pending"; 
     $leave->leaveApprover2_status  =   "pending"; 
     $leave->leaveApprover3_status  =   "pending";
     $leave->appliedDate            =   Carbon::parse(now()->toDateString());  
     $leave->save();
    
    //  $dept            =  Department::find($employee->department_id);
    //  $deptHead        =  DepartmentHead::where('department_id',$employee->department_id)->where('status',"ongoing")->first(); 
     if(EmployeeLeaveApprover::where('employee_id',$employee->id)->exists())
     {
        $empLeaveApp      =  EmployeeLeaveApprover::where('employee_id',$employee->id)->first(); 
        $emp              =  Employee::find($empLeaveApp->LeaveApproverOne->employee_id); 
        $leave_approver1  =  User::find($emp->user_id);           
        $leave_approver1->notify(new LeaveApprovalNotification($leave_approver1,$leave,$employee,$leaveType));
   
     }
    
     Alert::success('Success', 'Applied Successfully');
     return redirect('/employee/leave-management');
    } 
    public function calculateLeaveCount(Request $request)
    {
    
        $startDate = null;
        $endDate   = null;
        $startSession = $request->start_session; // e.g., 'morning', 'afternoon'
        $endSession   = $request->end_session;     // e.g., 'full-day', 'half-day'
        $dateRange    =  $request->leave_date_range;
        // Validate the request
        if (!$startDate || !$endDate) {
            return response()->json(['error' => 'Invalid dates provided.'], 400);
        }
        list($startDate, $endDate) = explode('- ', $dateRange);
 
        // Optionally, convert the dates to a proper format (e.g., Carbon instance) if needed
        $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', $startDate);
        $endDate = \Carbon\Carbon::createFromFormat('d-m-Y', $endDate);
        // Parse the dates
        $start = \Carbon\Carbon::parse($startDate);
        $end = \Carbon\Carbon::parse($endDate);
    
        // Calculate the total days difference
        $totalDays = $start->diffInDays($end) + 1;
      
    
        // Adjust for sessions
        $leaveCount = 0;
    
        // Handle start date session
        if ($startSession === 'morning') {
            $leaveCount += 0.5;
        } elseif ($startSession === 'afternoon') {
            $leaveCount += 0.5;
        } else {
            $leaveCount += 1; // Full day
        }
    
        // Handle end date session (only if start and end dates are different)
        if ($totalDays > 1) {
            if ($endSession === 'half-day') {
                $leaveCount += 0.5;
            } else {
                $leaveCount += 1; // Full day
            }
    
            // Add full days between start and end dates (excluding boundaries)
            $leaveCount += max(0, $totalDays - 2); // Full days between start and end
        }
    
        return response()->json(['total_leave_count' => $leaveCount]);
    }
    public function viewCompensatory()
    {
        $leaves  =  CompensatoryLeaveRequest::where('employee_id',Auth::user()->viewEmployee->id)->get();
        return view('employee.compensatory.all',compact('leaves'));
   
    }
    public function createCompensatory()
    {
        $employee   =  Employee::where('user_id',Auth::user()->id)->first();
        $approvers  =  LeaveApprover::where('status',1)->get();
        $employees  =  Employee::where('status',1)->get();
        return view('employee.compensatory.create-request',compact('approvers','employees','employee'));   

    }
    public function storeCompensatoryRequest(Request $request)
    {
        $employee    =  Employee::where('user_id',Auth::user()->id)->first();
       if(!EmployeeLeaveApprover::where('employee_id',$employee->id)->exists())
       {
        Alert::warning('Warning', 'No Leave approvers found!Please Contact Admin.');
        return back();
       }
       else
       {
            $empLeaveApp      =  EmployeeLeaveApprover::where('employee_id',$employee->id)->first();
            
            if($empLeaveApp->leaveApprover1 && $empLeaveApp->leaveApprover1 != 0)
            {
                $empLeaveApp1_Id     =  Employee::find($empLeaveApp->leaveApprover1)->id; 
               
            }   
            else
            {
                $empLeaveApp1_Id   = null;
            }  
            if($empLeaveApp->leaveApprover2 && $empLeaveApp->leaveApprover2 != 0)
            {
               
                $empLeaveApp2_Id     =  Employee::find($empLeaveApp->leaveApprover2)->id; 
            }   
            else
            {
                $empLeaveApp2_Id   = null;
            } 
           
                       
            $dayCount = 0;         
            $request->validate([
                'workTitle'      =>  'required|string|max:200',           
                'workDuration'   =>  'nullable',  
                'workedDate'     =>  'nullable|', 
                'fromDate'       =>  'nullable|',  
                'toDate'         =>  'nullable|', 
                'duration'       =>  'nullable', 
                'assignedBy'     =>  'nullable|numeric',          
                'reason'         =>  'nullable|max:5000', 
                'document'       =>  'nullable|mimes:doc,pdf,docx,jpeg,png,jpg',              
                ]);
                if($request->workDuration == "single")
                {
                    if($request->duration == "half")
                    {
                        $dayCount =  0.5;
                    }
                    if($request->duration == "full")
                    {
                        $dayCount =  1;
                    }                    
                }
                else
                {
                    $from         =   \Carbon\Carbon::parse($request->fromDate);
                    $to           =   \Carbon\Carbon::parse($request->toDate);                     
                    $dayCount     =   $from->diffInDays($to) + 1;   

                }
                if($request->workDuration == "single")
                {
                    $expiryDate    =   Carbon::parse($request->workedDate)->addDays(10);
                }
                else
                {
                    $expiryDate    =   Carbon::parse($request->toDate)->addDays(10);
                }
                $compRequest                   =    new CompensatoryLeaveRequest;
                $compRequest->employee_id      =    $employee->id;
                $compRequest->workedTitle      =    $request->workTitle;
                $compRequest->durationType     =    $request->workDuration;
                $compRequest->workedDate       =    $request->workedDate;
                $compRequest->workedDuration   =    $request->duration;
                $compRequest->fromDate         =    $request->fromDate;
                $compRequest->toDate           =    $request->toDate;               
                $compRequest->assigned_Person  =    $request->assignedBy;
                $compRequest->leaveApprover1   =    $empLeaveApp1_Id;
                $compRequest->leaveApprover2   =    $empLeaveApp2_Id;
                $compRequest->status                 =   "applied"; 
                $compRequest->leaveApprover1_status  =   "pending"; 
                $compRequest->leaveApprover2_status  =   "pending"; 
                $compRequest->remarks                =  $request->reason;  
                $compRequest->dayCount               =  $dayCount;
                $compRequest->expiryDate             =  $expiryDate;
                $compRequest->appliedDate            =   Carbon::parse(now()->toDateString());  
                $compRequest->document               =   0;
                $compRequest->save();
                if ($request->hasFile('leaveFile')) 
                {
                    $image           =    $request->file('leaveFile');
                    $imagename1      =    'employeeQualification_'.$compRequest->id.'_image.'.$image->getClientOriginalExtension();
                    $destinationpath =    public_path('/compensatoryRequest/');
                    $image->move($destinationpath,$imagename1);
                    $compRequest->document   =    "/compensatoryRequest/".$imagename1;
                    $compRequest->save();
                }

                if(EmployeeLeaveApprover::where('employee_id',$employee->id)->exists())
                {
                    $empLeaveApp      =  EmployeeLeaveApprover::where('employee_id',$employee->id)->first(); 
                    
                    $emp              =  Employee::find($empLeaveApp->leaveApprover1);                   
                    $leave_approver1  =  User::find($emp->user_id);           
                     $leave_approver1->notify(new CompLeaveApprovalNotification($leave_approver1,$compRequest,$employee));
                     $empLeaveApp2     =  Employee::find($empLeaveApp->leaveApprover2); 
                     $leave_approver2  =  User::find($empLeaveApp2->user_id);  
                     $leave_approver2->notify(new CompLeaveApprovalNotification($leave_approver2,$compRequest,$employee));
                     
                }
        }
        Alert::success('Success', 'Applied Successfully');
        return redirect('employee/compensatory-leave');

    }
    public function applyCompOff($id)
    {
        $employee    =  Employee::where('user_id',Auth::user()->id)->first();
        $compOff  =  CompensatoryLeaveRequest::find($id);
        return view('employee.leave.apply-compoff-leave',compact('compOff','employee'));
    }
    public function storeapplyCompOff(Request $request)
    {
       
        $request->validate([
            'compRequest'        =>  'required',           
            'leave_date_range'   =>  'required',  
            'start_session'      =>  'nullable|string|max:200',      
            'end_session'        =>  'nullable|string|max:200', 
            'leaveSubcategory'   =>  'nullable', 
            'halfDay'            =>  'nullable|string|max:200',  
            'reason'             =>  'nullable|string|max:200', 
            ]);
            $dateRange     =   $request->leave_date_range;
            list($startDate, $endDate) = explode('- ', $dateRange);
            $start         =   \Carbon\Carbon::parse($startDate);
            $end           =   \Carbon\Carbon::parse($endDate);   
            $startSession  =   $request->start_session;
            $endSession    =   $request->end_session;   
            $totalDays     =   $start->diffInDays($end) + 1;   
            $leaveCount    =   0;
       
            // Handle start date session
            if ($startSession === 'afternoon') {
                $leaveCount += 0.5;
            } elseif ($startSession === 'full-day') {
               $leaveCount += 1; // Full day
            } 
            // Handle end date session (only if start and end dates are different)
            if ($totalDays > 1)
             {
                if ($endSession === 'half-day') {
                    $leaveCount += 0.5;
                } else {
                    $leaveCount += 1; // Full day
                }
        
                 $leaveCount += max(0, $totalDays - 2); // Full days between start and end
            } 
       
            $employee     =    Employee::where('user_id',Auth::user()->id)->first(); 
            $groupSession =    GroupSession::where('group_title_id',$employee->viewGroupTitle->leave_set_title_id)->first();
           dd($groupSession);
            $shift        =    WorkSession::where('id',$groupSession->session_id)->first();
            $total_days   =     0;
            if(CompensatoryLeaveRequest::where('employee_id',$employee->id)->where('status',"approved")->exists())
            {
               $compRequest    =    CompensatoryLeaveRequest::where('employee_id',$employee->id)->where('status',"approved")->first(); 
               if($compRequest->dayCount ==  $compRequest->takenCount)
               {
                Alert::error('Sorry!','This comp off limit is over.');
                return redirect()->back();
               }
               if($compRequest->status ==  "expired")
               {
                Alert::error('Sorry!','This comp off is expired.');
                return redirect()->back();
               }
           
            }
            
            $from_date = $start->format('Y-m-d');
            $end_date  = $end->format('Y-m-d');
            if (Leave::where('userId',Auth::user()->id)->where('fromdate','<=',$from_date)->where('toDate','>=',$end_date)
                
                ->where('session',$request->session)
                ->exists())
            {
                Alert::error('Sorry!','Already a leave on this date');
                return redirect()->back();
            }
            
          
            
            // holiday checking
            if (EmployeeLeaveSet::where('employee_id', $employee->id)->exists())
             {
               $empLeaveSet =   EmployeeLeaveSet::where('employee_id', $employee->id)->first();
               $groupTitle  =   LeaveSetTitle::find($empLeaveSet->leave_set_title_id);
               $holidaySets =   HolidaySet::where('group_title_id', $groupTitle->id)->pluck('holiday_id');
               $holidays    =   Holiday::whereIn('id', $holidaySets)->get(['start_date', 'end_date']);
             
               $disabledDates = [];  
               foreach ($holidays as $holiday)
               {
                   $current = Carbon::parse($holiday->start_date);
                   $end = Carbon::parse($holiday->end_date);
           
                   while ($current <= $end) {
                       $disabledDates[] = $current->format('Y-m-d');
                       $current->addDay();
                   }
                   } 
             }
            
             $start_date = Carbon::parse($from_date);
             $end_Date   = Carbon::parse($end_date);
             $dateRange  = [];
            for ($date = $start_date; $date->lte($end_Date); $date->addDay()) 
            {
                $dateRange[] = $date->format('Y-m-d');
            }
       
            // Check if any of the requested dates are in the holiday array
            $overlappingDates = array_intersect($dateRange, $disabledDates);
        
            if (!empty($overlappingDates)) {
               Alert::info('Sorry!','Some of the selected dates are holidays '.$overlappingDates);
                   return redirect()->back();
               
            }
            $compLeave =  new EmployeeCompensatoryLeave;
            $compLeave->userId            =   Auth::user()->id;
            $compLeave->employee_id       =   $employee->id;
            $compLeave->compOff_id        =   $compRequest->id;            
            $compLeave->fromDate          =   $from_date; 
            $compLeave->toDate            =   $end_date; 
            $compLeave->leaveCount        =   $leaveCount; 
            $compLeave->reason            =   $request->reason; 
            $compLeave->session           =   $request->session; 
            if($request->session == "first_half")
            {
               $compLeave->session_fromTime  =   $shift->inTime; 
               $compLeave->session_endTime   =   $shift->halfDay; 
            }
            elseif($request->session == "second_half")
            {
               $compLeave->session_fromTime    =   $shift->afternoonstartTime; 
               $compLeave->session_endTime     =   $shift->outTime; 
            }
       
            $compLeave->startSession           =   $request->start_session; 
            $compLeave->endSession             =   $request->end_session; 
            $compLeave->status                 =   "applied"; 
            $compLeave->leaveApprover1_status  =   "pending"; 
            $compLeave->leaveApprover2_status  =   "pending"; 
            $compLeave->leaveApprover3_status  =   "pending";
            $compLeave->appliedDate            =   Carbon::parse(now()->toDateString());  
            $compLeave->document               =    0;
            $compLeave->save();
           
           //  $dept            =  Department::find($employee->department_id);
           //  $deptHead        =  DepartmentHead::where('department_id',$employee->department_id)->where('status',"ongoing")->first(); 
            if(EmployeeLeaveApprover::where('employee_id',$employee->id)->exists())
            {
               $empLeaveApp      =  EmployeeLeaveApprover::where('employee_id',$employee->id)->first(); 
               $emp              =  Employee::find($empLeaveApp->LeaveApproverOne->employee_id); 
               $leave_approver1  =  User::find($emp->user_id);           
             //  $leave_approver1->notify(new LeaveApprovalNotification($leave_approver1,$leave,$employee,$leaveType));
          
            }
            if ($request->hasFile('leaveFile')) 
            {
                $image           =    $request->file('leaveFile');
                $imagename1      =    'compensatoryRequest'.$compLeave->id.'_image.'.$image->getClientOriginalExtension();
                $destinationpath =    public_path('/compensatoryRequest/');
                $image->move($destinationpath,$imagename1);
                $compLeave->document   =    "/compensatoryRequest/".$imagename1;
                $compLeave->save();
            }          
            Alert::success('Success', 'Applied Successfully');
            return redirect('/employee/leave-management');


    }
   
}
