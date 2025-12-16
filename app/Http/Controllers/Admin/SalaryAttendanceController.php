<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmployeeAttendance;
use App\Models\Employee;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SalaryAttendanceExport;
use App\Models\Department;
use App\Models\Holiday;

class SalaryAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');
        $departmentId = $request->input('department');
        $employeeId = $request->input('employee');

        $departments = Department::all();

        // Show all employees or filter by department
        if ($departmentId) {
            $employees = Employee::where('department_id', $departmentId)->orderBy('firstName')->get();
        } else {
            $employees = Employee::orderBy('firstName')->get();
        }

        $attendances = collect();
        $holidays = collect(); // ✅ safe default

        if ($from && $to) {
            $holidays = Holiday::where('status', 1)
                ->where(function ($query) use ($from, $to) {
                    $query->whereBetween('start_date', [$from, $to])
                        ->orWhereBetween('end_date', [$from, $to]);
                })
                ->get();

            $query = EmployeeAttendance::with('employee')
                ->whereBetween('date', [$from, $to]);

            if ($employeeId) {
                $query->where('employee_id', $employeeId);
            } elseif ($departmentId) {
                $query->whereHas('employee', function ($q) use ($departmentId) {
                    $q->where('department_id', $departmentId);
                });
            }

            $attendances = $query->get()->groupBy('employee_id');
        }

        return view('admin.salary-attendance.index', compact(
            'attendances', 'from', 'to', 'departments', 'employees', 'holidays'
        ));
    }



    public function export(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');

        // Validation (optional but recommended)
        if (!$from || !$to) {
            return back()->with('error', 'Please select a date range.');
        }

        // Fetch attendance records between from and to dates
        $attendances = EmployeeAttendance::with(['employee'])
            ->whereBetween('date', [$from, $to])
            ->get()
            ->groupBy('employee_id');

        return Excel::download(new SalaryAttendanceExport($attendances, $from, $to), 'SalaryAttendance_' . $from . '_to_' . $to . '.xlsx');
    }
}

