<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Fingerprint;
use Illuminate\Support\Facades\Auth;

class FingerprintController extends Controller
{
    /**
     * Show the fingerprint assignment form.
     */
    public function create()
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->firstOrFail();

        $fingerprint = Fingerprint::firstOrNew([
            'employee_id' => $employee->id
        ]);

        return view('employee.fingerprint.create', compact('employee', 'fingerprint'));
    }

    /**
     * Store or update the fingerprint number.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->firstOrFail();

        // Custom validation for uniqueness across employees
        $request->validate([
            'fingerprint_number' => [
                'required',
                'string',
                function ($attribute, $value, $fail) use ($employee) {
                    $exists = Fingerprint::where('fingerprint_number', $value)
                        ->where('employee_id', '!=', $employee->id)
                        ->exists();

                    if ($exists) {
                        $fail('This fingerprint number is already assigned to another employee.');
                    }
                },
            ],
        ]);

        Fingerprint::updateOrCreate(
            ['employee_id' => $employee->id],
            ['fingerprint_number' => $request->input('fingerprint_number')]
        );

        return redirect()->back()->with('message', 'Fingerprint number assigned successfully.');
    }
}
