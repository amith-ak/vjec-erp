<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Department;
use App\Models\Qualification;
use App\Models\EmploymentStatus;
use App\Models\Designation;
use App\Models\Candidate;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use RealRashid\SweetAlert\Facades\Alert;


class JobController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            // Fetch all jobs along with their relationships
            $jobs = Job::with(['department', 'qualifications', 'employmentStatus','designation'])->get();
            $modelName = 'Job';
    
            return DataTables::of($jobs)
                ->addIndexColumn()
    
                // Add all columns from the Job model
                ->addColumn('designation', function ($job) {
                    return $job->designation->title ?? 'N/A';
                })                
                // ->addColumn('description', function ($job) {
                //     return $job->description ?? 'N/A';
                // })
                ->addColumn('payscale', function ($job) {
                    return $job->payscale ?? 'N/A';
                })
                ->addColumn('vacancy_count', function ($job) {
                    return $job->vacancy_count ?? 'N/A';
                })
                ->addColumn('school', function ($job) {
                    return $job->school ?? 'N/A';
                })
                ->addColumn('email', function ($job) {
                    return $job->email ?? 'N/A';
                })
                ->addColumn('status', function ($job) use ($modelName) {
                    $checked = $job->status == 1 ? 'checked' : '';
                    $statusText = $job->status == 1 ? 'Active' : 'Inactive';
    
                    return '<div class="demo-vertical-spacing">
                                <label class="switch">
                                    <input type="checkbox" data-model="' . $modelName . '" class="switch-input is-valid status-toggle" data-id="' . $job->id . '" ' . $checked . '>
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label">' . $statusText . '</span>
                                </label>
                            </div>';
                })
                ->addColumn('department', function ($job) {
                    return $job->department->title ?? 'N/A';
                })
                ->addColumn('qualification', function ($job) {
                    return $job->qualifications->title ?? 'N/A';
                })
                ->addColumn('employment_status', function ($job) {
                    return $job->employmentStatus->title ?? 'N/A';
                })
    
                // Add action buttons for editing and viewing
                ->addColumn('action', function ($job) {
                    $btn = '<a href="' . route('job.edit', $job->id) . '" class="btn btn-primary btn-sm d-inline-block me-2" style="min-width: 80px;margin:2px">Edit</a>';
                    $btn .= '<a href="' . route('job.show', $job->id) . '" class="btn btn-secondary btn-sm d-inline-block" style="min-width: 80px;margin:2px">View</a>';
                    return $btn;
                })
                         
                ->rawColumns(['status', 'action'])
                ->make(true);
        }
    
        return view('admin.job.index');
    }
    
    public function create()
    { 
        $departments=Department::all();
        $qualifications=Qualification::all();
        $employmentStatuses=EmploymentStatus::all();
        $designation=Designation::all();
        //
        return view('admin.job.create',compact('departments','qualifications','employmentStatuses','designation'));

    }


    public function store(Request $request)
{
    
    // Validate the incoming request
    $validator = Validator::make($request->all(), [
        'designation_id' => 'required|exists:designations,id',
        'description' => 'nullable|string',
        'email' => 'required|email|max:255', // Changed to validate as email
        'payscale' => 'nullable|numeric',
        'vacancy_count' => 'nullable|integer',
        'school' => 'required|string|in:sanjose academy,school of management,schools of engineering', 
        'status' => 'nullable|string|in:active', // If default is 'active', you may skip this.
        'department_id' => 'required|exists:departments,id',
        'qualification_id' => 'required|exists:qualifications,id', // Ensure qualification table exists
        'employment_status_id' => 'required|exists:employment_status,id',
    ]);

    // If validation fails, return back with errors
    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // Create a new Job record using the validated data
    $job = Job::create([
        'designation_id' => $request->input('designation_id'),
        'description' => $request->input('description'),
        'payscale' => $request->input('payscale'),
        'vacancy_count' => $request->input('vacancy_count'),
        'school' => $request->input('school'), // Corrected to singular
        'status' => '1', // Default status
        'email' => $request->input('email'),
        'department_id' => $request->input('department_id'),
        'qualifications_id' => $request->input('qualification_id'),
        'employment_status_id' => $request->input('employment_status_id'),
    ]);

    // Return a response after storing the job
    return redirect()->route('job.index')->with('success', 'Job created successfully.');
}


public function show(Request $request, $jobId)
{
    // Fetch the job by ID (make sure the job exists)
    $job = Job::findOrFail($jobId);

    if ($request->ajax()) {
        // Fetch all candidates related to the specific job by jobId
        $candidates = Candidate::where('job_id', $jobId)
            ->select(['id', 'firstName', 'lastName', 'email', 'phone']) // Include only necessary fields
            ->get(); // Get the candidates

        return DataTables::of($candidates)
            ->addIndexColumn() // Add an index column
            ->addColumn('job_title', function ($candidate) use ($job) {
                // Access the job title directly from the $job object
                return $job->designation->title ?? 'N/A'; // Assuming the job has a designation with a title
            })
            ->addColumn('action', function ($candidate) {
                // Action buttons for viewing and editing
                $btn = '<a href="' . route('job.show', $candidate->id) . '" class="btn btn-secondary btn-sm d-inline-block me-2" style="min-width: 80px;margin:2px">View</a>';
                $btn .= '<a href="' . route('job.edit', $candidate->id) . '" class="btn btn-primary btn-sm d-inline-block" style="min-width: 80px;margin:2px">Edit</a>';
                return $btn; // Return action buttons
            })
            ->rawColumns(['action']) // Make action column HTML render correctly
            ->make(true); // Return the response as JSON for DataTables
    }

    // If not an AJAX request, render the candidates index page
    return view('admin.job.candidateList', compact('job'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $job = Job::findOrFail($id);
        $departments=Department::all();
        $qualifications=Qualification::all();
        $employmentStatuses=EmploymentStatus::all();
        $designations=Designation::all();
        //
        return view('admin.job.edit',compact('departments','qualifications','employmentStatuses','job','designations'));
    
       
    }

    public function update(Request $request, $id)
{
    // Find the Job record by ID
    $job = Job::findOrFail($id);

    // Validate the incoming request
    $validatedData = $request->validate([
        'designation_id' => 'required|exists:designations,id',
        'description' => 'nullable|string',
        'email' => 'required|email|max:255', // Validate as a proper email address
        'payscale' => 'nullable|numeric',
        'vacancy_count' => 'nullable|integer',
        'school' => 'required|string|in:sanjose academy,school of management,schools of engineering',
        'status' => 'nullable|string|in:active', // Default value handled below
        'department_id' => 'required|exists:departments,id',
        'qualification_id' => 'required|exists:qualifications,id',
        'employment_status_id' => 'required|exists:employment_status,id',
    ]);

    // Set default values for optional fields
    $validatedData['status'] = $validatedData['status'] ?? 'active';

    // Update the Job record with validated data
    $job->update([
        'designation_id' => $validatedData['designation_id'],
        'description' => $validatedData['description'] ?? $job->description,
        'payscale' => $validatedData['payscale'] ?? $job->payscale,
        'vacancy_count' => $validatedData['vacancy_count'] ?? $job->vacancy_count,
        'school' => $validatedData['school'],
        'status' => $validatedData['status'],
        'email' => $validatedData['email'],
        'department_id' => $validatedData['department_id'],
        'qualification_id' => $validatedData['qualification_id'],
        'employment_status_id' => $validatedData['employment_status_id'],
    ]);

    // Redirect back with a success message
    return redirect()->route('job.index')->with('success', 'Job updated successfully.');
}


}
