<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompletnesStatus;
use App\Models\Employee;
use App\Models\EmployeeExperience;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use Validator;

class EmployeeExperienceController extends Controller
{
    public function create($id)
    {
        $employee  =  Employee::find($id);
        return view('admin.employee.add-experience', compact('employee'));
    }

    public function store1(Request $request)
    {
        $employee = Employee::findOrFail($request->employeeId);

        // Validation rules including file validation for certificate

        $validated = $request->validate([
            'forms.*.organization'       => 'required|string',
            'forms.*.job_position'       => 'required|string',
            'forms.*.employment_nature'  => 'required|in:Regular,Contractual,Freelance,Stipend',
            'forms.*.duty_nature'        => 'required|in:Administrative,Technical,Supervisory,Operational,Teaching',
            'forms.*.period_from'        => 'required|date',
            'forms.*.period_to'          => 'required|date|after_or_equal:forms.*.period_from',
            'forms.*.status'             => 'required|string',
            'forms.*.certificate'        => 'nullable|string',
        ]);

        // Validate the input
        $validator = Validator::make($request->all(), $validated);
        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->errors()->all(),
            ]);
        }
        foreach ($validated['forms'] as $form) {
            $certificatePath = null;
            if (isset($form['certificate'])) {
                // Define a unique name for the file
                $filename = 'employeeExperience_' . $employee->id . '_' . time() . '.' . $form['certificate']->getClientOriginalExtension();
                // Move the file to the public directory (or you can use storage)
                $destinationPath = public_path('/experiences/');
                $form['certificate']->move($destinationPath, $filename);
                // Save the path in the database
                $certificatePath = '/experiences/' . $filename;
            }
            EmployeeExperience::create([
                'organizationName'    => $form['organization'],
                'designation'         => $form['job_position'],
                'employmentNature'    => $form['employment_nature'],
                'dutyNature'          => $form['duty_nature'],
                'employee_id'         =>    $employee->id,
                'fromDate'            => $form['period_from'],
                'toDate'              => $form['period_to'],
                'status'              => $form['status'],
                'employmentPayNature' => null,
                'priority'            => null,
                'certificate'      => $certificatePath ?? '0',
                'created_at'       => Carbon::now()->toDateString(),
                'updated_at'       => Carbon::now()->toDateString(),
            ]);
        }

        return response()->json([
            'success' => 'Data added successfully.',
        ]);
    }
    public function store(Request $request)
    {
        $employee = Employee::findOrFail($request->employeeId);

        // Validation rules including file validation for certificate
        $rules = [
            'forms.*.organization'       => 'required|string',
            'forms.*.job_position'       => 'required|string',
            'forms.*.employment_nature'  => 'required|in:Regular,Contractual,Freelance,Stipend',
            'forms.*.duty_nature'        => 'required|in:Administrative,Technical,Supervisory,Operational,Teaching',
            'forms.*.period_from'        => 'required|date',
            'forms.*.period_to'          => 'nullable|date|after_or_equal:forms.*.period_from',
            'forms.*.status'             => 'required|string',
            'forms.*.certificate'        => 'nullable|file|mimes:doc,pdf,docx,jpeg,png,jpg|max:2048',
        ];

        // Validate the request
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->errors()->all(),
            ], 422);
        }

        foreach ($validator->validated()['forms'] as $form) {
            $certificatePath = null;

            if (isset($form['certificate'])) {
                // Define a unique name for the file
                $filename = 'employeeExperience_' . $employee->id . '_' . time() . '.' . $form['certificate']->getClientOriginalExtension();
                // Move the file to the public directory (or use storage)
                $destinationPath = public_path('/experiences/');
                $form['certificate']->move($destinationPath, $filename);
                // Save the path in the database
                $certificatePath = '/experiences/' . $filename;
            }

            // Insert into the EmployeeExperience table
            EmployeeExperience::create([
                'organizationName'    => $form['organization'],
                'designation'         => $form['job_position'],
                'employmentNature'    => $form['employment_nature'],
                'dutyNature'          => $form['duty_nature'],
                'employee_id'         => $employee->id,
                'fromDate'            => $form['period_from'],
                'toDate'              => $form['period_to'],
                'status'              => $form['status'],
                'employmentPayNature' => null,
                'priority'            => 0,
                'certificate'         => $certificatePath ?? null,
                'created_at'          => now(),
                'updated_at'          => now(),
            ]);
        }
        if (CompletnesStatus::where('employee_id', $employee->id)->where('title', "experiences")->exists()) {
            $completnesStatus = CompletnesStatus::where('employee_id', $employee->id)->where('title', "experiences")->first();
        } else {
            $completnesStatus = new CompletnesStatus();
        }
        $completnesStatus->employee_id     = $employee->id;
        $completnesStatus->title   = "experiences";
        $completnesStatus->status  = 1;
        $completnesStatus->save();

        return redirect('admin/employees/' . $employee->id)->with('success', 'Experiences saved successfully!');
    }
    public function reorderee(Request $request)
    {
        $data = $request->validate([
            'ids' => 'required|array', // The IDs of the reordered records
            'ids.*' => 'integer', // Each ID must be an integer
        ]);

        foreach ($data['ids'] as $priority => $id) {
            EmployeeExperience::where('id', $id)->update(['priority' => $priority + 1]);
        }

        return response()->json(['success' => true, 'message' => 'Records reordered successfully.']);
    }
    public function reorder(Request $request)
    {
        $data = $request->validate([
            'employee_id' => 'required|integer',
            'model'       => 'required|string', // The model to be updated
            'ids'         => 'required|array',  // The IDs of the reordered records
            'ids.*'       => 'integer',         // Each ID must be an integer
        ]);

        $modelClass = "App\\Models\\" . $data['model'];
        try {
            // Begin a transaction to ensure data consistency
            DB::beginTransaction();
            if (!class_exists($modelClass)) {
                return response()->json(['success' => false, 'message' => 'Invalid model specified.'], 400);
            }
            // Optional: Filter records by employee ID if provided
            $query = $modelClass::query();
            if ($request->has('employee_id')) {
                $query->where('employee_id', $data['employee_id']);
            }

            // Reorder the records by assigning new priorities based on the provided order
            foreach ($data['ids'] as $priority => $id) {
                $query->where('id', $id)->update(['priority' => $priority + 1]);
            }

            // Commit the transaction
            DB::commit();

            return response()->json(['success' => true, 'message' => 'Records reordered successfully.']);
        } catch (\Exception $e) {
            // Rollback the transaction if an error occurs
            DB::rollBack();

            return response()->json(['success' => false, 'message' => 'An error occurred while reordering records.'], 500);
        }
    }

    public function edit($id)
    {
        $experience  =   EmployeeExperience::findOrFail($id);
        $employee    =   Employee::find($experience->employee_id);
        return view('admin.employee.edit-experience', compact('experience', 'employee'));
    }
    public function update(Request $request, $id)
    {
        $experience = EmployeeExperience::findOrFail($id);

        $experience->organizationName = $request->organization;
        $experience->designation = $request->job_position;
        $experience->employmentNature = $request->employment_nature;
        $experience->dutyNature = $request->duty_nature;
        $experience->fromDate = $request->period_from;
        $experience->toDate = $request->period_to;
        $experience->status = $request->status;

        // certificate upload
        if ($request->hasFile('certificate')) {

            // delete old file
            if ($experience->certificate && file_exists(public_path($experience->certificate))) {
                unlink(public_path($experience->certificate));
            }

            $file = $request->file('certificate');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/experience'), $filename);

            $experience->certificate = 'uploads/experience/' . $filename;
        }

        $experience->save();

        Alert::success('Success', 'Updated Successfully');
        return redirect('admin/employees/' . $experience->employee_id);
        // return redirect()->back()->with('success', 'Experience updated successfully');
    }
    public function deleteExperience($id)
    {
        $experience = EmployeeExperience::findOrFail($id);

        // Delete certificate file if exists
        if (!empty($experience->certificate) && $experience->certificate != '0') {

            $filePath = public_path($experience->certificate);

            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // Delete record
        $experience->delete();

        return redirect()->back()->with('success', 'Experience deleted successfully.');
    }
}
