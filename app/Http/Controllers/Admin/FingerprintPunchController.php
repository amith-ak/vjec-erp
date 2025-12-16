<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Fingerprint;
use App\Models\EmployeeAttendanceLog;
use Carbon\Carbon;

class FingerprintPunchController extends Controller
{
    public function index()
    {
        return view('admin.fingerprint.punch');
    }

    public function store(Request $request)
    {
        $request->validate([
            'fingerprint_data' => 'required|string'
        ]);

        $fingerprint = Fingerprint::where('fingerprint_data', $request->fingerprint_data)->first();

        if (!$fingerprint) {
            return back()->with('error', 'Fingerprint not recognized.');
        }

        $employee = $fingerprint->employee;
        $now = Carbon::now();
        $today = $now->toDateString();

        // Get the last punch today (if any)
        $lastPunch = EmployeeAttendanceLog::where('employee_id', $employee->id)
            ->whereDate('date', $today)
            ->orderBy('timestamp', 'desc')
            ->first();

        // Determine punch type
        if (!$lastPunch) {
            $type = 'in'; // First punch of the day
        } else {
            $type = $lastPunch->type === 'in' ? 'out' : 'in';
        }

        // Store punch
        EmployeeAttendanceLog::create([
            'employee_id' => $employee->id,
            'date' => $today,
            'timestamp' => $now,
            'type' => $type,
        ]);

        return back()->with('success', ucfirst($type) . ' punch recorded for ' . $employee->name . ' at ' . $now->format('h:i:s A'));
    }
}
