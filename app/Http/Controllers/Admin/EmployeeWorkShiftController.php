<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\WorkSession;
use Illuminate\Http\Request;

class EmployeeWorkShiftController extends Controller
{
    public function assignForm()
    {
        $employees = Employee::where('status', 1)->get();
        $workSessions = WorkSession::where('status', 1)->get();

        return view('admin.workSession.assign-workshift', compact('employees', 'workSessions'));
    }

    public function assignStore(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'work_session_id' => 'required|exists:work_sessions,id',
        ]);

        $employee = Employee::find($request->employee_id);
        $employee->workSessions()->sync([$request->work_session_id]); // sync or attach as per requirement

        return back()->with('message', 'Work shift assigned successfully.');
    }
}
