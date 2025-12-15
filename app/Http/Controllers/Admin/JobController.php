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
use App\Models\InterviewSchedule;
use App\Models\InterviewSlot;
use App\Models\candidate_interview_schedule;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use RealRashid\SweetAlert\Facades\Alert;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Exports\CandidateInterviewScheduleExport;
use Illuminate\Support\Facades\Response;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\CandidateInterviewSchedule;
use Illuminate\Support\Facades\Mail;
use App\Mail\InterviewReminderMail;
use Illuminate\Support\Str;

use App\Mail\InterviewBoardReminderMail;

use App\Models\User;
use App\Models\InterviewBoard;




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
                    $btn = '<div class="d-flex flex-wrap justify-content-center">';
                    $btn .= '<a href="' . route('job.edit', $job->id) . '" class="btn btn-primary btn-sm d-inline-block" style="min-width: 100px; margin: 5px;">Edit</a>';
                    $btn .= '<a href="' . route('job.show', $job->id) . '" class="btn btn-secondary btn-sm d-inline-block" style="min-width: 100px; margin: 5px;">View</a>';
                    $btn .= '<a href="' . route('job.schedule', $job->id) . '" class="btn btn-success btn-sm d-inline-block" style="min-width: 100px; margin: 5px;">Schedule</a>';
                    $btn .= '<a href="' . route('interview.index',$job->id) . '" class="btn btn-danger btn-sm d-inline-block" style="min-width: 100px; margin: 5px;">Interview</a>';
                    $btn .= '</div>';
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
      //  'status' => 'nullable|string|in:active', // Default value handled below
        'department_id' => 'required|exists:departments,id',
        'qualification_id' => 'required|exists:qualifications,id',
        'employment_status_id' => 'required|exists:employment_status,id',
    ]);

    // Set default values for optional fields
 //   $validatedData['status'] = $validatedData['status'] ?? 'active';

    // Update the Job record with validated data
    $job->update([
        'designation_id' => $validatedData['designation_id'],
        'description' => $validatedData['description'] ?? $job->description,
        'payscale' => $validatedData['payscale'] ?? $job->payscale,
        'vacancy_count' => $validatedData['vacancy_count'] ?? $job->vacancy_count,
        'school' => $validatedData['school'],
      //  'status' => $validatedData['status'],
        'email' => $validatedData['email'],
        'department_id' => $validatedData['department_id'],
        'qualification_id' => $validatedData['qualification_id'],
        'employment_status_id' => $validatedData['employment_status_id'],
    ]);

    // Redirect back with a success message
    return redirect()->route('job.index')->with('success', 'Job updated successfully.');
}

public function show(Request $request, $jobId) 
{
    $job = Job::findOrFail($jobId);

    if ($request->ajax()) {
        $candidates = Candidate::where('job_id', $jobId);

        // Apply filters
        if ($request->gender) {
            $candidates->where('gender', $request->gender);
        }
        if ($request->religion) {
            $candidates->where('religion', $request->religion);
        }
        if ($request->diocese) {
            $candidates->where('diocese', $request->diocese);
        }
        if ($request->state) {
            $candidates->where('state', $request->state);
        }

        if ($request->filled('status')) {
            $candidates->where('isShortListed', $request->status);
        }

        return DataTables::of($candidates->select([
                'id', 
                DB::raw("CONCAT(firstName, ' ', lastName) as full_name"), 
                'email', 
                'phone', 
                'isShortListed'
            ])->get())
            ->addIndexColumn()
            ->addColumn('job_title', function ($candidate) use ($job) {
                return $job->designation->title ?? 'N/A';
            })
            ->addColumn('status', function ($candidate) {
                // Dropdown for status
                $statuses = [
                    '1' => 'Shortlisted',
                    '0' => 'Not Reviewed',
                    '-1' => 'Not Shortlisted',
                    '2' => 'Offer Letter Sent',
                    '3' =>'Offer Accepted',
                    '-2'=>'Offer Accepted',
                ];
                $options = '';
                foreach ($statuses as $key => $value) {
                    $selected = $candidate->isShortListed == $key ? 'selected' : ''; // Use isShortListed field
                    $options .= '<option value="' . $key . '" ' . $selected . '>' . $value . '</option>';
                }
                return '
                    <select class="form-control change-status" data-id="' . $candidate->id . '">
                        ' . $options . '
                    </select>';
            })
            ->addColumn('action', function ($candidate) {
                return '
                    <a href="' . route('candidates.showPage1', $candidate->id) . '" 
                       class="btn btn-secondary btn-sm">View</a>';
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }

    $dioceses = Candidate::select('diocese')->distinct()->pluck('diocese');
    $states = Candidate::select('state')->distinct()->pluck('state');
    $genders = Candidate::select('gender')->distinct()->pluck('gender');
    $religions = Candidate::select('religion')->distinct()->pluck('religion');

    return view('admin.job.candidateList', compact('job', 'dioceses', 'states', 'genders', 'religions'));
}


   
public function updateStatus(Request $request)
    {
        // Validate incoming data
        $request->validate([
            'id' => 'required|exists:candidates,id', // Ensure candidate ID exists in the database
            'status' => 'required|in:1,0,-1', // Ensure status is one of the valid values
        ]);
        

        // Find candidate by ID and update status
        $candidate = Candidate::find($request->id);
        $candidate->isShortListed = $request->status;
        $token = Str::random(40);
        $candidate->offer_token = $token;
        $candidate->save(); // Save the updated candidate

        // Return success response
        return response()->json(['message' => 'Candidate status updated successfully.']);
    }

    public function schedule($id)
{
    // Find the job by ID
    $job = Job::findOrFail($id);

    $ShortlistedCandidatesCount = Candidate::where('job_id', $id)
                                    ->where('isShortlisted', 1)
                                    ->count();

    // Retrieve the job schedule
    $schedule = InterviewSchedule::where('job_id', $id)->first();

    // If the schedule exists, get its slots
    $slots = $schedule ? $schedule->slots : collect(); // Ensure `$slots` is not null


    // Pass the job data to a scheduling view
    return view('admin.job.schedule', compact('job','ShortlistedCandidatesCount','schedule','slots'));
}




public function storeSchedule(Request $request, $jobId)
{
    // Validate the incoming request
    $validated = $request->validate([
        'interview_mode' => 'required|in:online,offline',
        'link' => 'nullable|url|required_if:interview_mode,online',
        'location' => 'nullable|string|required_if:interview_mode,offline',
        'duration' => 'required|integer|min:1',
        'break_after_candidates' => 'nullable|integer|min:1',
        'break_duration' => 'nullable|integer|min:1',
        'interview_date' => 'required|array|min:1',
        'interview_date.*' => 'required|date',
        'from_time' => 'required|array|min:1',
        
        'to_time' => 'required|array|min:1',
       
        'status' => 'required|in:scheduled,completed,canceled',
    ]);

    // Custom validation to ensure to_time is after from_time
    foreach ($request->input('from_time') as $index => $fromTime) {
        $toTime = $request->input('to_time')[$index];

        if (strtotime($toTime) <= strtotime($fromTime)) {
            return redirect()->back()
                ->withErrors(["to_time.$index" => 'The to_time must be after from_time.'])
                ->withInput();
        }
    }

    // Check if a schedule already exists for this job
    $schedule = InterviewSchedule::where('job_id', $jobId)->first();

    if ($schedule) {
        // Update existing schedule
        $schedule->update([
            'interview_mode' => $validated['interview_mode'],
            'link' => $request->input('link', null),
            'location' => $request->input('location', null),
            'duration' => $validated['duration'],
            'break_after_candidates' => $validated['break_after_candidates'] ?? null,
            'break_duration' => $validated['break_duration'] ?? null,
            'status' => $validated['status'],
        ]);

        // Delete old slots
        $schedule->slots()->delete();

    } else {
        // Create a new schedule if none exists
        $schedule = InterviewSchedule::create([
            'job_id' => $jobId,
            'interview_mode' => $validated['interview_mode'],
            'link' => $request->input('link', null),
            'location' => $request->input('location', null),
            'duration' => $validated['duration'],
            'break_after_candidates' => $validated['break_after_candidates'] ?? null,
            'break_duration' => $validated['break_duration'] ?? null,
            'status' => $validated['status'],
        ]);
    }

    // Loop through the interview slots and save them
    foreach ($validated['interview_date'] as $index => $date) {
        InterviewSlot::create([
            'schedule_id' => $schedule->id,
            'interview_date' => $date,
            'from_time' => $validated['from_time'][$index],
            'to_time' => $validated['to_time'][$index],
        ]);
    }

    /////////candidate_interview_shedule/////////////
    
    // Fetch candidates with full name and id for the specified jobId
    $candidates = DB::table('candidates')
        ->where('job_id', $jobId)
        ->where('isShortListed', 1)
        ->select(
            'id',
            DB::raw("CONCAT(firstName, ' ', COALESCE(middleName, ''), ' ', lastName) AS name"),
            'phone'
        )
        ->get();
    
    // Convert the result into an array of associative arrays
    $candidates = $candidates->map(function ($candidate) {
        return [
            'id' => $candidate->id,
            'name' => trim($candidate->name), // Ensure no extra spaces
            'phone' => $candidate->phone
        ];
    })->toArray();
    
    // Fetch interview schedule details
    $interview_schedule = InterviewSchedule::where('job_id', $jobId)->first();
    $link = $interview_schedule->link;
    $interview_mode = $interview_schedule->interview_mode;
    $duration = $interview_schedule->duration;
    $break_after_candidates = $interview_schedule->break_after_candidates;
    $break_duration = $interview_schedule->break_duration;

    CandidateInterviewSchedule::where('job_id', $jobId)->delete();

    
    // Fetch available slots for the specific jobId from the database
    $availableSlots = DB::table('interview_slots')
        ->where('schedule_id', $interview_schedule->id)
        ->select('interview_date', 'from_time', 'to_time')
        ->orderBy('interview_date')
        ->orderBy('from_time')
        ->get();
    
    $schedule = [];
    $candidateIndex = 0;
    
    foreach ($availableSlots as $slot) {
        $fromTime = Carbon::parse($slot->from_time);
        $toTime = Carbon::parse($slot->to_time);
        $assignedCount = 0;
    
        while ($fromTime->lt($toTime) && $candidateIndex < count($candidates)) {
            $interviewEnd = $fromTime->copy()->addMinutes($duration);
    
            // Ensure there is enough time for a slot
            if ($interviewEnd->lte($toTime)) {
                $schedule[] = [
                    'schedule_id' => $interview_schedule->id,
                    'job_id' => $jobId,
                    'candidate_name' => $candidates[$candidateIndex]['name'],
                    'candidate_id' => $candidates[$candidateIndex]['id'],
                    'phone' => $candidates[$candidateIndex]['phone'],
                    'interview_date' => $slot->interview_date,
                    'interview_time' => $fromTime->format('H:i'),
                    'duration' => $duration,
                    'status' => 'scheduled',
                    'link' => $interview_schedule->link,
                    'mode' => $interview_mode,
                    'location' => $interview_schedule->location,
                    'remarks' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
    
                $candidateIndex++;
                $assignedCount++;
    
                // Add a break after every N candidates
                if ($assignedCount % $break_after_candidates == 0) {
                    $fromTime->addMinutes($break_duration);
                }
            }
    
            // Move the start time forward
            $fromTime->addMinutes($duration);
        }
    
        // Stop scheduling if all candidates are assigned
        if ($candidateIndex >= count($candidates)) {
            break;
        }
    }
    
    // Handle unassigned candidates
    $this->assignUnscheduledCandidates($schedule, $candidates, $candidateIndex,$jobId);
    
    // Save the schedule into the database
    $this->saveScheduleToDatabase($schedule);

    $this->sendEmailReminderToInterviewBoard($jobId);
    
    return redirect()->route('job.index')->with('success', 'Interviews scheduled successfully.');
}
    
    /**
     * Handles unassigned candidates by adding them to the schedule with null values.
     */
    private function assignUnscheduledCandidates(&$schedule, $candidates, $candidateIndex,$jobId)
    {
        $interview_schedule = InterviewSchedule::where('job_id', $jobId)->first();
        while ($candidateIndex < count($candidates)) {
            $schedule[] = [
                'schedule_id' => $interview_schedule->id, // Optional
                'job_id' => $jobId,
                'candidate_name' => $candidates[$candidateIndex]['name'],
                'candidate_id' => $candidates[$candidateIndex]['id'],
                'phone' => $candidates[$candidateIndex]['phone'],
                'interview_date' => null,
                'interview_time' => null,
                'duration' =>$interview_schedule->duration,
                'status' => 'unscheduled',
                'mode' => $interview_schedule->interview_mode,
                'link' => $interview_schedule-> link,
                'location' => $interview_schedule->location,
                'remarks' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $candidateIndex++;
        }
    }
    
    /**
     * Saves the interview schedule to the database.
     */
    private function saveScheduleToDatabase($schedule)
    {
        foreach ($schedule as $entry) {
            DB::table('candidate_interview_schedules')->insert($entry);
        }
    }



    
    public function candidateSchedule($id) 
    {
        // Fetch schedules for the specific job and sort by interview_date and interview_time
        $schedules = CandidateInterviewSchedule::where('job_id', $id)
            ->orderBy('interview_date', 'asc') // Sort by interview_date in ascending order
            ->orderBy('interview_time', 'asc') // Sort by interview_time in ascending order
            ->get();

            $interviewSchedule = InterviewSchedule::where('job_id', $id)->first(); 
        
    
        // Return the view with the fetched and sorted schedule data
        return view('admin.job.candidateScheduleList', compact('schedules','id','interviewSchedule'));
    }

   
    
    public function candidateScheduleExport($id) 
{
    $schedules = CandidateInterviewSchedule::where('job_id', $id)
        ->orderBy('interview_date', 'asc')
        ->orderBy('interview_time', 'asc')
        ->get();

    $exportData = $schedules->map(function ($schedule, $index) {
        return [
            'Sl No' => $index + 1,
            'Candidate Name' => $schedule->candidate_name,
            'Interview Date' => $schedule->interview_date,
            'Interview Time' => $schedule->interview_time,
            'Phone' => $schedule->phone,
            'Duration (mins)' => $schedule->duration,
            'Status' => ucfirst($schedule->status),
            'Mode' => ucfirst($schedule->mode),
            'Location' => ucfirst($schedule->location),
            'Remarks' => $schedule->remarks ?? 'N/A',
        ];
    });

    $fileName = "Candidate_Interview_Schedules_" . now()->format('Y_m_d_His') . ".xlsx";

    return Excel::download(new class($exportData) implements 
        \Maatwebsite\Excel\Concerns\FromCollection, 
        \Maatwebsite\Excel\Concerns\WithHeadings {

        private $data;
        
        public function __construct($data)
        {
            $this->data = $data;
        }
        
        // Provide the data for export
        public function collection()
        {
            return collect($this->data);
        }
        
        // Define the headings for the Excel file
        public function headings(): array
        {
            return [
                'Sl No',
                'Candidate Name',
                'Interview Date',
                'Interview Time',
                'Phone',
                'Duration (mins)',
                'Status',
                'Mode',
                'Location',
                'Remarks',
            ];
        }
    }, $fileName);
}


public function sendEmailReminder($id) 
{
    $candidateSchedules = CandidateInterviewSchedule::where('job_id', $id)
        ->get();

    $errors = []; // Array to collect errors

    foreach ($candidateSchedules as $candidateSchedule) {
        // Fetch the candidate associated with the schedule
        $candidate = Candidate::where('id', $candidateSchedule->candidate_id)->first();

        if ($candidate) {
            try {
                // Attempt to send the email reminder
                Mail::to($candidate->email)->send(new InterviewReminderMail($candidateSchedule));

                // Update the email_status field to 'sent'
                $candidateSchedule->email_status = 'sent';
                $candidateSchedule->save();

            } catch (\Exception $e) {
                // Log the error and collect it for displaying later
                \Log::error('Failed to send email to ' . $candidate->email . ': ' . $e->getMessage());
                $errors[] = 'Failed to send email to ' . $candidate->email . ' - ' . $e->getMessage();
            }
        }
    }

    // Redirect with success or failure messages
    if (empty($errors)) {
        return redirect()->route('job.candidateSchedule', ['id' => $id])
            ->with('success', 'Email reminders sent successfully!');
    } else {
        return redirect()->route('job.candidateSchedule', ['id' => $id])
            ->with('warning', 'Some emails failed to send: ' . implode(', ', $errors));
    }
}



public function sendEmailReminderToInterviewBoard($jobId)
{
    // Fetch job details
    $job = Job::find($jobId);
    $interviewSchedule =InterviewSchedule::where('job_id',$jobId)->first();
    $interviewSlots =InterviewSlot::where('schedule_id', $interviewSchedule->id)->get();  
    
    if (!$job) {
        return response()->json(['message' => 'vacancy not found'], 404);
    }

    $boardMembers = InterviewBoard::where('job_id',$jobId)->get();


    if ($boardMembers->isEmpty()) {
        return response()->json(['message' => 'No interview board members found,Create Interview Board'], 404);
    }
   

    foreach ($boardMembers as $member) {
        // Send email to each board member
        Mail::to($member->email)->send(new InterviewBoardReminderMail($job, $member,$interviewSlots,$interviewSchedule));
    }

    return response()->json(['message' => 'Email reminders sent successfully']);
}



}
