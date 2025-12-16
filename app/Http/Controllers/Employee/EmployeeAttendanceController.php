<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmployeeAttendance;
use App\Models\EmployeeAttendanceLog;
use App\Models\Employee;
use App\Models\Fingerprint;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class EmployeeAttendanceController extends Controller
{
    /**
     * Show the punch in/out page with today's log records.
     */
    public function index()
    {
        $employee = Auth::user();

        $logsToday = EmployeeAttendanceLog::where('employee_id', $employee->id)
            ->whereDate('date', Carbon::today())
            ->orderBy('timestamp')
            ->get();

        return view('employee.EmployeeAttendance.index', compact('logsToday'));
    }

    /**
     * Handle punch in or punch out.
     */
    public function punch(Request $request)
    {
        $user = Auth::user();
        $employee = $user->employee;

        if (!$employee) {
            abort(403, 'Employee record not found.');
        }

        $now = Carbon::now();

        $lastPunch = EmployeeAttendanceLog::where('employee_id', $employee->id)
            ->whereDate('date', $now->toDateString())
            ->latest('timestamp')
            ->first();

        $type = ($lastPunch && $lastPunch->type === 'in') ? 'out' : 'in';

        // Log the punch
        EmployeeAttendanceLog::create([
            'employee_id' => $employee->id,
            'date' => $now->toDateString(),
            'timestamp' => $now,
            'type' => $type,
        ]);

        $workSession = $employee->workSessions()->first(); // One shift assumed
        $shiftIn = $workSession ? Carbon::parse($workSession->inTime) : null;
        $shiftOut = $workSession ? Carbon::parse($workSession->outTime) : null;

        $attendance = EmployeeAttendance::firstOrNew([
            'employee_id' => $employee->id,
            'date' => $now->toDateString(),
        ]);
        $attendance->attendance_mode = 'punch';

        if ($type === 'in') {
            if (!$attendance->in_time) {
                $attendance->in_time = $now->format('H:i:s');
                $attendance->late_punchin = ($shiftIn && $now->greaterThan($shiftIn->copy()->addSeconds(59)))
                    ? $now->diffInMinutes($shiftIn)
                    : 0;
            }
        }

        if ($type === 'out') {
            $attendance->out_time = $now->format('H:i:s');
            $attendance->early_punchout = ($shiftOut && $now->lessThan($shiftOut))
                ? $shiftOut->diffInMinutes($now)
                : 0;

            // ✅ Auto-run final summary on punch-out
            app(\App\Http\Controllers\Admin\EmployeeAttendanceSummaryController::class)
                ->processSummary(new \Illuminate\Http\Request(['date' => $now->toDateString()]));
        }

        $attendance->save();

        return redirect()->route('employee-attendance.page')
            ->with('message', 'Punched ' . strtoupper($type) . ' at ' . $now->format('h:i A'));
    }

    /**
     * Show a live summary of today’s work, breaks, overtime, etc.
     */
    public function summary()
    {
        $user = auth()->user();
        $employee = Employee::where('user_id', $user->id)->firstOrFail();
        $today = now()->toDateString();

        $logsToday = EmployeeAttendanceLog::where('employee_id', $employee->id)
            ->whereDate('date', $today)
            ->orderBy('timestamp')
            ->get();

        $workSession = $employee->workSessions()->first();
        $shiftIn = $workSession ? Carbon::parse($workSession->inTime) : null;
        $shiftOut = $workSession ? Carbon::parse($workSession->outTime) : null;

        $workedMinutes = 0;
        $latePunchIn = 0;
        $earlyPunchOut = 0;
        $invalidOutMinutes = 0;
        $extendedMidBreakMinutes = 0;

        $inTime = null;
        $midBreakStart = Carbon::createFromTime(12, 0);
        $midBreakEnd = Carbon::createFromTime(14, 0);

        $validBreaks = [
            ['start' => Carbon::createFromTime(11, 0), 'end' => Carbon::createFromTime(11, 10)],
            ['start' => Carbon::createFromTime(15, 0), 'end' => Carbon::createFromTime(15, 10)],
        ];

        foreach ($logsToday as $log) {
            $time = Carbon::parse($log->timestamp);

            if ($log->type === 'in') {
                $inTime = $time;

                if ($shiftIn && $time->gt($shiftIn->copy()->addSeconds(59))) {
                    $latePunchIn += $time->diffInMinutes($shiftIn);
                }
            } elseif ($log->type === 'out' && $inTime) {
                $outTime = $time;
                $workedMinutes += $outTime->diffInMinutes($inTime);

                if ($shiftOut && $outTime->lt($shiftOut)) {
                    $earlyPunchOut += $shiftOut->diffInMinutes($outTime);
                }

                if ($inTime->between($midBreakStart, $midBreakEnd) && $outTime->between($midBreakStart, $midBreakEnd)) {
                    $midBreakDuration = $outTime->diffInMinutes($inTime);
                    if ($midBreakDuration > 50) {
                        $extendedMidBreakMinutes += $midBreakDuration - 50;
                    }
                }

                $valid = false;
                foreach ($validBreaks as $break) {
                    if ($inTime->between($break['start'], $break['end']) && $outTime->between($break['start'], $break['end'])) {
                        $valid = true;
                        break;
                    }
                }

                if (!$valid && !$inTime->between($midBreakStart, $midBreakEnd)) {
                    $invalidOutMinutes += $outTime->diffInMinutes($inTime);
                }

                $inTime = null;
            }
        }

        $expectedMinutes = 420; // 7 hours
        $totalWorked = $workedMinutes;
        $extraUnderTime = $extendedMidBreakMinutes + $invalidOutMinutes;

        $overtime = max(0, $totalWorked - $expectedMinutes);
        $undertime = max(0, $expectedMinutes - $totalWorked) + $extraUnderTime;

        return view('employee.EmployeeAttendance.summary', compact(
            'logsToday',
            'workedMinutes',
            'latePunchIn',
            'earlyPunchOut',
            'extendedMidBreakMinutes',
            'invalidOutMinutes',
            'overtime',
            'undertime',
            'employee'
        ));
    }
    public function fingerprintPunch(Request $request)
    {
        $fingerprintId = $request->input('fingerprint_id');

        $finger = Fingerprint::where('fingerprint_id', $fingerprintId)->first();

        if (!$finger || !$finger->employee) {
            return response()->json([
                'status' => 'error',
                'message' => 'Fingerprint not recognized'
            ], 404);
        }

        $employee = $finger->employee;
        $now = Carbon::now();

        // Determine next punch type
        $lastPunch = EmployeeAttendanceLog::where('employee_id', $employee->id)
            ->whereDate('date', $now->toDateString())
            ->latest('timestamp')
            ->first();

        $type = ($lastPunch && $lastPunch->type === 'in') ? 'out' : 'in';

        // Create log
        EmployeeAttendanceLog::create([
            'employee_id' => $employee->id,
            'date' => $now->toDateString(),
            'timestamp' => $now,
            'type' => $type,
        ]);

        $workSession = $employee->workSessions()->first(); // assumes one shift
        $shiftIn = $workSession ? Carbon::parse($workSession->inTime) : null;
        $shiftOut = $workSession ? Carbon::parse($workSession->outTime) : null;

        $attendance = EmployeeAttendance::firstOrNew([
            'employee_id' => $employee->id,
            'date' => $now->toDateString(),
        ]);
        $attendance->attendance_mode = 'punch';

        if ($type === 'in' && !$attendance->in_time) {
            $attendance->in_time = $now->format('H:i:s');
            $attendance->late_punchin = ($shiftIn && $now->gt($shiftIn->copy()->addSeconds(59)))
                ? $now->diffInMinutes($shiftIn)
                : 0;
        }

        if ($type === 'out') {
            $attendance->out_time = $now->format('H:i:s');
            $attendance->early_punchout = ($shiftOut && $now->lt($shiftOut))
                ? $shiftOut->diffInMinutes($now)
                : 0;

            // Auto calculate summary
            app(\App\Http\Controllers\Admin\EmployeeAttendanceSummaryController::class)
                ->processSummary(new Request(['date' => $now->toDateString()]));
        }

        $attendance->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Punch ' . strtoupper($type) . ' recorded at ' . $now->format('h:i A'),
            'employee' => $employee->name,
        ]);
    }

}
