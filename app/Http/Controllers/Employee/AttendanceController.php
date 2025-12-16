<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\EmployeeAttendance;

class AttendanceController extends Controller
{
    public function index()
    {
        $employeeId = Auth::user()->viewEmployee->id;

        $attendances = EmployeeAttendance::where('employee_id', $employeeId)
            ->orderByDesc('date')
            ->paginate(30);

        return view('employee.attendance.index', compact('attendances'));
    }
    
}