<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\InterviewBoard;
use App\Models\Employee;
use App\Models\Candidate;
use Illuminate\Support\Facades\Mail;
use App\Mail\OfferLetterMail;
use Symfony\Component\HttpFoundation\StreamedResponse;


class InterviewController extends Controller
{
    
    public function index($job)
{
    // Fetch users along with their associated employee and department
    $users = User::with(['ViewEmployee.viewDepartment'])->get(['id', 'name']);

    // Fetch interview boards for the given job
    $interviewBoards = InterviewBoard::where('job_id', $job)->get();

    // Return the view with the required data
    return view('admin.interview.index', compact('users', 'interviewBoards', 'job'));
}



    public function store(Request $request)
    {
        
        // Validate the incoming request data
        $request->validate([
            'user_id' => 'required|exists:users,id', // Ensure the user exists in the users table
        ]);
    
        // Retrieve the user by ID
        $user = User::find($request->user_id);
    
        // Retrieve the associated employee record by user_id
        $employee = Employee::where('user_id', $request->user_id)->first();
    
        // If the employee exists, you can proceed to save the interview board details
        if ($employee) {
            // Prepare the data for the interview board entry
            $interviewBoardData = [
                'job_id' => $request->job_id,
                'employee_name' => $user->name,
                'email'         =>$user->email,
                'employee_designation' => $employee->viewDesignation->title,
                'employee_type' => $employee->viewemployeeType->title,
                'department' => $employee->viewDepartment->title,
            ];
    
            // Save the interview board data
            InterviewBoard::create($interviewBoardData);
    
            return redirect()->route('interview.index', $request->job_id)
                     ->with('success', 'Interview board entry saved successfully.');
    }
}


    public function destroy(Request $request, $id)
{
    $jobId = $request->input('job_id'); // Retrieve the job_id from the request

    // Find and delete the specific interview board record
    $board = InterviewBoard::findOrFail($id);
    $board->delete();

    // Redirect to the job-specific page or index with success message
    return redirect()->route('interview.index',$jobId )
        ->with('success', 'Record deleted successfully!');
}



public function result($jobId)
{
    // Paginate the candidates (for example, 10 per page)
    $candidates = Candidate::where('job_id', $jobId)
        ->whereIn('isShortListed', [1, 2,3,-2])
        ->orderBy('score', 'desc') // Sort by score in descending order
        ->paginate(10); // Change the number as needed for the candidates per page

    return view('admin.interview.result', compact('candidates','jobId'));
}




    public function sendOffer($candidateId)
{
    $candidate = Candidate::with(['viewDepartment', 'viewDesignation'])->findOrFail($candidateId);
    

    // Send email
    Mail::to($candidate->email)->send(new OfferLetterMail($candidate));

    // Update the status of the candidate
    $candidate->isShortListed = 2;
    $candidate->save();

    // Get the jobId from the candidate
    $jobId = $candidate->job_id;

    // Get candidates for the job
    $candidates = Candidate::where('job_id', $jobId)
        ->whereIn('isShortListed', [1, 2])
        ->orderBy('score', 'desc') // Sort by score in descending order
        ->get();

    // Store the candidates in the session
    session(['candidates' => $candidates]);

    // Redirect to the result page with a success message and the jobId
    return redirect()->route('interview.result', ['jobId' => $jobId])
        ->with('success', 'Offer letter sent successfully to ' . $candidate->firstName);
}



public function exportToExcel()
    {
        $fileName = 'interview_results.csv';

        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
        ];

        $callback = function () {
            $handle = fopen('php://output', 'w');
            // Add the headers
            fputcsv($handle, [
                'Sl. No',
                'Employee Name',
                'Email',
                'Phone',
                'Department',
                'Status',
                'Score',
            ]);

            // Fetch candidates and write rows
            $candidates = Candidate::with('viewDepartment')->get();
            foreach ($candidates as $index => $candidate) {
                fputcsv($handle, [
                    $index + 1,
                    $candidate->firstName . ' ' . $candidate->lastName,
                    $candidate->email,
                    $candidate->phone,
                    optional($candidate->viewDepartment)->title,
                    $this->getStatus($candidate->isShortListed),
                    $candidate->score,
                ]);
            }

            fclose($handle);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    private function getStatus($isShortListed)
    {
        return match ($isShortListed) {
            1 => 'Shortlisted',
            0 => 'Not Reviewed',
            -1 => 'Not Shortlisted',
            2 => 'Offer Letter Sent',
            3 =>'Offer Accepted',
            -2=>'Offer Accepted',
            default => 'N/A',
        };
    }


    public function acceptOffer($token)
    {
        $candidate = Candidate::where('offer_token', $token)->firstOrFail();
    
        // Update candidate's status
        $candidate->isShortListed = 3; // Status for "Accepted"
        $candidate->save();
    
        // Return a view for the accepted offer
        return view('public.offer_accept', compact('candidate'));
    }
    
    public function rejectOffer($token)
    {
        $candidate = Candidate::where('offer_token', $token)->firstOrFail();
    
        // Update candidate's status
        $candidate->isShortListed = -2; // Status for "Rejected"
        $candidate->save();
    
        // Return a view for the rejected offer
        return view('public.offer_rejected', compact('candidate'));
    }


    public function viewTheOfferLetter($candidateId)
    {
        // Fetch the candidate details along with department and designation
        $candidate = Candidate::with(['viewDepartment', 'viewDesignation'])->findOrFail($candidateId);
    
        // Construct the full name dynamically
        $candidateName = trim("{$candidate->firstName} {$candidate->middleName} {$candidate->lastName}");
    
        // Extract position and department details
        $position = $candidate->viewDesignation->title ?? 'Unknown Position';
        $department = $candidate->viewDepartment->title ?? 'Unknown Department';
    
        // Generate offer acceptance and rejection links
        $acceptLink = route('offer.accept', ['token' => $candidate->offer_token]);
        $rejectLink = route('offer.reject', ['token' => $candidate->offer_token]);
    
        // Fetch the job ID related to the candidate
        $jobId = $candidate->job_id;
    
        // Pass all variables to the view
        return view('emails.offer_letter', compact('candidate', 'jobId', 'candidateName', 'position', 'department', 'acceptLink', 'rejectLink'));
    }
    
    
    
    
    


}
