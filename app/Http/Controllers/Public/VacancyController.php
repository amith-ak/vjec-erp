<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use RealRashid\SweetAlert\Facades\Alert;
use App\Models\Branch;
use App\Models\Candidate;
use App\Models\CandidateEducation;
use App\Models\CandidateExperience;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Publication;
use App\Models\State;


class VacancyController extends Controller
{

    // public function index(Request $request)
    // {
    //     if ($request->ajax()) {
    //         // Fetch all jobs along with their relationships
    //         $jobs = Job::with(['department', 'qualifications', 'employmentStatus', 'designation'])
    //                 ->where('status', '1') // Add condition to filter by status
    //                 ->get();

    //         $modelName = 'Job';
    
    //         return DataTables::of($jobs)
    //             ->addIndexColumn()
    
    //             // Add all columns from the Job model
    //             ->addColumn('designation', function ($job) {
    //                 return $job->designation->title ?? 'N/A';
    //             })                
    //             ->addColumn('description', function ($job) {
    //                 return $job->description ?? 'N/A';
    //             })
    //             ->addColumn('payscale', function ($job) {
    //                 return $job->payscale ?? 'N/A';
    //             })
    //             ->addColumn('vacancy_count', function ($job) {
    //                 return $job->vacancy_count ?? 'N/A';
    //             })
    //             ->addColumn('school', function ($job) {
    //                 return $job->school ?? 'N/A';
    //             })
    //             ->addColumn('email', function ($job) {
    //                 return $job->email ?? 'N/A';
    //             })
                
    //             ->addColumn('department', function ($job) {
    //                 return $job->department->title ?? 'N/A';
    //             })
    //             ->addColumn('qualification', function ($job) {
    //                 return $job->qualifications->title ?? 'N/A';
    //             })
    //             ->addColumn('employment_status', function ($job) {
    //                 return $job->employmentStatus->title ?? 'N/A';
    //             })
    
    //             // Add action buttons for editing and viewing
    //             ->addColumn('action', function ($job) {
    //                 $btn = '<a href="' . route('vacancies.step1', $job->id) . '" class="btn btn-primary btn-sm">Apply</a>';
    //                 return $btn;
    //             })
    
    //             ->rawColumns(['status', 'action'])
    //             ->make(true);
    //     }
    
    //     return view('public.vacancy');
    // }

    public function index()
    {
        $jobs = Job::where('status', '1')
        ->with(['department', 'employmentStatus', 'qualifications', 'designation'])
        ->get(); 
        
        return view('public.vacancyNew', compact('jobs'));
    }
    



    public function step1(Request $request,$id)
    {
     
         if($request->candidateId)
         {
             if(Candidate::where('id',$request->candidateId)->exists())
             {
                 $candidate = Candidate::find($request->candidateId);
             }
             else
             {
                 Alert::warning('Error','No candidate found!');
                 return back(); 
             }
         
         }
         else
         {
             $candidate = null;
         }
         $designations   =   Designation::where('status','1')->get();
         $departments    =   Department::where('status','1')->get();
         $states         =   State::where('status','1')->get();     
     
         return view('candidate.application-step1',compact('designations','departments','states','candidate','id'));
 
    }



    

}
