<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeLeaveSet;
use App\Models\Holiday;
use App\Models\HolidaySet;
use App\Models\LeaveSetTitle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {          
      return view('employee.dashboard');
    }
    public function viewHolidays()
    {
      $holidays  =  Holiday::where('status',1)->get();
      return view('employee.view-holidays',compact('holidays'));
    }
    public function getHolidays()
    {
        $employee     =  Employee::where('user_id',Auth::user()->id)->first();
        if (EmployeeLeaveSet::where('employee_id', $employee->id)->exists()) {
          $empLeaveSet =   EmployeeLeaveSet::where('employee_id', $employee->id)->first();
          $groupTitle  =   LeaveSetTitle::find($empLeaveSet->leave_set_title_id);
          $holidaySets =   HolidaySet::where('group_title_id', $groupTitle->id)->pluck('holiday_id');
          $holidays    =   Holiday::whereIn('id', $holidaySets)->get(['start_date', 'end_date']);
         }  
        $disabledDates = [];
    
        foreach ($holidays as $holiday) {
            $current = Carbon::parse($holiday->start_date);
            $end = Carbon::parse($holiday->end_date);
    
            while ($current <= $end) {
                $disabledDates[] = $current->format('Y-m-d');
                $current->addDay();
            }
        }
  
        return response()->json($disabledDates);
    }
    public function checkHoliday(Request $request)
   {
    $date      =     $request->input('date');
    $isHoliday =     Holiday::where('start_date', $date)->orwhere('end_date',$date)->exists();
   
    if($isHoliday)
    {
      //return response()->json(['isHoliday' => $isHoliday]);
      return "Please choose another date ,selected date is a holiday!.." ;
    }
   }
  
   
   
}
