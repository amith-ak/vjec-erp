<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\EmployeeAttendanceLog;
use App\Models\EmployeeAttendance;
use Carbon\Carbon;
use App\Exports\AttendanceExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Department;


class EmployeeAttendanceSummaryController extends Controller
{
    public function processSummary(Request $request)
    {
        $date = $request->date ?? now()->toDateString();
        $employees = Employee::all();

        foreach ($employees as $employee) {
            $logs = EmployeeAttendanceLog::where('employee_id', $employee->id)
                ->whereDate('date', $date)
                ->orderBy('timestamp')
                ->get();

            if ($logs->isEmpty()) {
                EmployeeAttendance::updateOrCreate(
                    ['employee_id' => $employee->id, 'date' => $date],
                    [
                        'status' => 'Absent',
                        'attendance_mode' => 'punch',
                        'break_minutes' => 0,
                        'total_minutes' => 0,
                        'expected_minutes' => 0,
                        'overtime_minutes' => 0,
                        'undertime_minutes' => 0,
                        'late_punchin' => 0,
                        'early_punchout' => 0,
                        'remarks' => 'No punches recorded.',
                    ]
                );
                continue;
            }

            $inTime = $logs->where('type', 'in')->first()?->timestamp;
            //$outTime = $logs->where('type', 'out')->last()?->timestamp;
            $outTime = $logs->last()?->timestamp;


            if (!$inTime || !$outTime) {
                EmployeeAttendance::updateOrCreate(
                    ['employee_id' => $employee->id, 'date' => $date],
                    [
                        'status' => 'Absent',
                        'attendance_mode' => 'punch',
                        'break_minutes' => 0,
                        'total_minutes' => 0,
                        'expected_minutes' => 0,
                        'overtime_minutes' => 0,
                        'undertime_minutes' => 0,
                        'late_punchin' => 0,
                        'early_punchout' => 0,
                        'remarks' => 'Incomplete punch',
                    ]
                );
                continue;
            }

            $workSession = $employee->workSessions()->first();
            if (!$workSession) continue;

            $shiftStart = Carbon::parse($date . ' ' . $workSession->inTime);
            $shiftEnd = Carbon::parse($date . ' ' . $workSession->outTime);
            $expectedMinutes = $shiftEnd->diffInMinutes($shiftStart) - 70;

            $actualIn = Carbon::parse($inTime);
            $actualOut = Carbon::parse($outTime);

            $effectiveIn = $actualIn->lt($shiftStart) ? $shiftStart : $actualIn;
            $effectiveOut = $actualOut->gt($shiftEnd) ? $shiftEnd : $actualOut;
            $totalShiftMinutes = $effectiveOut->diffInMinutes($effectiveIn);

            // Break Calculation
            $punches = $logs->values();
            $totalBreak = 0;
            $allowedBreakUsed = 0;
            $lastOut = null;

            $allowedWindows = [
                ['start' => '11:00', 'end' => '11:10', 'max' => 10],
                ['start' => '12:10', 'end' => '14:00', 'max' => 50],
                ['start' => '15:00', 'end' => '15:10', 'max' => 10],
            ];

            $windowUsed = [0, 0, 0];

            foreach ($punches as $punch) {
                if ($punch->type === 'out') {
                    $lastOut = Carbon::parse($punch->timestamp);
                } elseif ($punch->type === 'in' && $lastOut) {
                    $nextIn = Carbon::parse($punch->timestamp);
                    $duration = $nextIn->diffInMinutes($lastOut);
                    $totalBreak += $duration;

                    foreach ($allowedWindows as $index => $slot) {
                        $slotStart = Carbon::parse($date . ' ' . $slot['start']);
                        $slotEnd = Carbon::parse($date . ' ' . $slot['end']);

                        $overlapStart = $lastOut->copy()->max($slotStart);
                        $overlapEnd = $nextIn->copy()->min($slotEnd);

                        if ($overlapStart < $overlapEnd) {
                            $overlap = $overlapEnd->diffInMinutes($overlapStart);
                            $windowUsed[$index] += $overlap;
                        }
                    }

                    $lastOut = null;
                }
            }

            // Clamp allowed break usage
            foreach ($windowUsed as $i => $used) {
                $allowedBreakUsed += min($used, $allowedWindows[$i]['max']);
            }

            $unauthorizedBreak = max(0, $totalBreak - $allowedBreakUsed);

            // Time calculations
            $latePunchIn = $actualIn->gt($shiftStart) ? $actualIn->diffInMinutes($shiftStart) : 0;
            $earlyPunchOut = $actualOut->lt($shiftEnd) ? $shiftEnd->diffInMinutes($actualOut) : 0;

            $netWorkMinutes = $totalShiftMinutes - $unauthorizedBreak;

            // $overtime = max(0, $netWorkMinutes - $expectedMinutes);
            // Calculate overtime based on early in and late out
            $beforeShift = $actualIn->lt($shiftStart) ? $shiftStart->diffInMinutes($actualIn) : 0;
            $afterShift = $actualOut->gt($shiftEnd) ? $actualOut->diffInMinutes($shiftEnd) : 0;

            $rawOvertime = $beforeShift + $afterShift;

            $undertime = $unauthorizedBreak + $latePunchIn + $earlyPunchOut;
            // Adjust overtime after deducting undertime
            //$overtime = max(0, $rawOvertime - $undertime);
            //if under time greater than zero than overtime will be zero
            $overtime = ($undertime > 0) ? 0 : $rawOvertime;


            // Attendance status
            if (!$actualIn || !$actualOut) {
                $status = 'Absent';
            } elseif ($latePunchIn > 0 && $earlyPunchOut > 0) {
                $status = 'Absent';
            } elseif ($latePunchIn > 0 || $earlyPunchOut > 0) {
                $status = 'Half Present';
            } else {
                $status = 'Present';
            }

            EmployeeAttendance::updateOrCreate(
                ['employee_id' => $employee->id, 'date' => $date],
                [
                    'in_time' => $actualIn->format('H:i:s'),
                    'out_time' => $actualOut->format('H:i:s'),
                    'attendance_mode' => 'punch',
                    'late_punchin' => $latePunchIn,
                    'early_punchout' => $earlyPunchOut,
                    'break_minutes' => $totalBreak,
                    'total_minutes' => $netWorkMinutes,
                    'expected_minutes' => $expectedMinutes,
                    'overtime_minutes' => $overtime,
                    'undertime_minutes' => $undertime,
                    'status' => $status,
                    'remarks' => null,
                ]
            );
        }

        return response()->json(['message' => '✅ Attendance summary processed for ' . $date]);
    }

    public function index()
    {
        $employeeId = auth()->user()->employee->id;
        $attendances = EmployeeAttendance::where('employee_id', $employeeId)
            ->orderBy('date', 'desc')
            ->paginate(30);

        return view('employee.attendance.index', compact('attendances'));
    }

    public function adminIndex(Request $request)
    {
        $date = $request->date ?? now()->toDateString();
        $departmentId = $request->department;
        $employeeId = $request->employee;

        $query = EmployeeAttendance::with(['employee.department', 'employee.workSessions'])
            ->whereDate('date', $date);

        if ($departmentId) {
            $query->whereHas('employee', function ($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            });
        }

        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }

        $attendances = $query->get()->groupBy(function ($attendance) {
            return $attendance->employee->department->title ?? 'No Department';
        });

        $departments = Department::all();

        // If department is selected, only get employees from that department
        $employees = \App\Models\Employee::when($departmentId, function ($query) use ($departmentId) {
            $query->where('department_id', $departmentId);
        })->orderBy('firstName')->get();

        return view('admin.attendance.index', compact('attendances', 'departments', 'employees', 'date', 'departmentId', 'employeeId'));
    }

    public function exportExcel(Request $request)
    {
        $date = $request->date ?? now()->toDateString();
        $departmentId = $request->department ?? null;
        $employeeId = $request->employee ?? null;
        $fileName = 'Attendance_' . $date . '.xlsx';

        return Excel::download(new AttendanceExport($date, $departmentId, $employeeId), $fileName);
    }
}
