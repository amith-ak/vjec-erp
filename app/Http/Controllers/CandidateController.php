<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Candidate;
use App\Models\CandidateEducation;
use App\Models\CandidateExperience;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Publication;
use App\Models\State;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Validator;
use RealRashid\SweetAlert\Facades\Alert;
use App\Mail\CandidateNotification;
use App\Models\Degree;
use Illuminate\Support\Facades\Mail;


class CandidateController extends Controller
{
   public function step1(Request $request)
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
    
        return view('candidate.application-step1',compact('designations','departments','states','candidate'));

   }
   public function step1Store(Request $request)
   {  
      $request->validate([
         'firstname'          => 'required|string|max:200|string',
         'middlename'         => 'nullable|string|max:200|string',
         'lastname'           => 'nullable|string|max:200|string',  
         'mobile'             => 'required|digits_between:9,13',    
         'email'              => 'required|email', 
         'dob'                => 'required', 
         'gender'             =>  'required|string',
         'religion'           =>  'required|string',
         'caste'              =>  'required|string',
         'parish'             =>  'nullable|string',
         'nationality'        =>  'required|string',
         'addressline1'       =>  'required|string',
         'addressline2'       =>  'nullable|string',
         'city'               =>  'nullable|string',
         'state'              =>  'required|string',
         'zipcode'            =>  'required|string',
         'postApplied'        =>  'required|string',
         'department'         =>  'required|string',        
         'resume'             =>  'nullable|mimes:doc,pdf,docx,jpeg,png,jpg',                   
     ]);
     if($request->candidateId)
     {
        $candidate  =   Candidate::find($request->candidateId);
     }
     else
     {
        $candidate  = new Candidate; 
     }
   
       
     $candidate->firstName      =  $request->firstname;
     $candidate->middleName     =  $request->middlename;    
     $candidate->lastName       =  $request->lastname;
     $candidate->gate_qualified =  $request->gate_qualified;
     $candidate->phone          =  $request->mobile;
     $candidate->email          =  $request->email;
     $candidate->dob            =  Carbon::parse($request->dob)->toDateString();
     $candidate->gender         =  $request->gender;
     $candidate->religion       =  $request->religion;
     $candidate->caste          =  $request->caste;
     $candidate->parish         =  $request->parish;
     $candidate->diocese        =  $request->diocese;
     $candidate->nationality    =  $request->nationality;
     $candidate->addressLine1   =  $request->addressline1;
     $candidate->addressLine2   =  $request->addressline2;
     $candidate->city           =  $request->city;
     $candidate->state          =  $request->state;
     $candidate->zipcode        =  $request->zipcode;
     $candidate->designation_id =  $request->postApplied;
     $candidate->department_id  =  $request->department;
     $candidate->status         =  1; 
     $candidate->job_id         =  $request->vacany_id;
        
     $candidate->resume         =  0; 
     $candidate->appliedDate    =  Carbon::now();      
     $candidate->save();
     if($request->resume) {    
         
      $image           =    $request->file('resume');
      $imagename1      =    'candidate_'.$candidate->id.'_resume.'.$image->getClientOriginalExtension();
      $destinationpath =    public_path('/candidate/');
      $image->move($destinationpath,$imagename1);
      $candidate->resume   =    "/candidate/".$imagename1;
     
     
     }
     $candidate->save();
     return redirect('applyOnline/step2/'.$candidate->id);
     
   }
   public function getStep2($id)
   {
      $courses    =  Branch::where('status',1)->get();
      $degrees    =  Degree::where('status',1)->get();
      $candidate  =  Candidate::find($id);
      return view('candidate.application-step2',compact('candidate','courses','degrees'));
   }
   public function step2Store(Request $request)
   {
       try {
           // Find the candidate by ID
           $candidate = Candidate::findOrFail($request->candidateId);
   
           // Validation rules including file validation for certificate
           $rules = [
               'institution.*'     =>  'nullable|string|max:255',
               'degree.*'          =>  'nullable|string|max:255',
               'subject.*'         =>  'nullable|string|max:255',
               'grade.*'           =>  'nullable|',
               'percentage.*'      =>  'nullable|',
               'university.*'      =>  'nullable|string|max:255',
               'start_date.*'      =>  'nullable',
               'complete_date.*'   =>  'nullable|after_or_equal:start_date.*',
               'year_of_passing.*' =>  'nullable|integer|min:1900|max:' . date('Y'),
               'certificate.*'     => 'nullable|file|mimes:pdf,jpeg,png,jpg,doc,docx|max:2048'
           ];
   
           // Validate the input
           $validator = Validator::make($request->all(), $rules);
           if ($validator->fails()) {
               return response()->json([
                   'error' => $validator->errors()->all(),
               ]);
           }
   
           // Collect data from the request
           $institutions     = $request->institution;
           $university       = $request->university;
           $degrees          = $request->degree;
           if($request->course == "Other")
           {
            $subjectId         = 0;
           }
           else
           {
            $subjectId  = $request->course;
           }
          
           $subjects         = $request->new_course;
           $grades           = $request->grade;
           $percentages      = $request->percentage;
           $start_dates      = $request->start_date;
           $complete_dates   = $request->complete_date;          
           $certificates     = $request->file('certificate'); // Get uploaded files
   
           // Prepare data for batch insert
           $insert_data = [];
           for ($i = 0; $i < count($institutions); $i++) {
               $start_date = Carbon::parse($start_dates[$i])->format('Y-m-d');
               $complete_date = Carbon::parse($complete_dates[$i])->format('Y-m-d');
   
               // Handle certificate upload (if exists)
               $certificatePath = null;
               if (isset($certificates[$i])) {
                   // Define a unique name for the file
                   $filename = 'certificate_' . $candidate->id . '_' . time() . '.' . $certificates[$i]->getClientOriginalExtension();
                   // Move the file to the public directory (or you can use storage)
                   $destinationPath = public_path('/certificates/');
                   $certificates[$i]->move($destinationPath, $filename);
                   // Save the path in the database
                   $certificatePath = '/certificates/' . $filename;
               }
   
               $insert_data[] = [
                   'institution'      => $institutions[$i],
                   'degree'           => $degrees[$i],
                   'university'       => $university[$i],
                   'grade'            => $grades[$i] ?? 0 ,
                   'percentage'       => $percentages[$i] ?? 0,
                   'candidate_id'     => $candidate->id,
                   'certificate'      => $certificatePath ?? '0',  // Save the file path or '0' if not uploaded
                   'subject'          => $subjects[$i],
                   'subjectId'        => $subjectId[$i],
                   'start_date'       => $start_date,
                   'complete_date'    => $complete_date,
                   'created_at'       => Carbon::now()->toDateString(),
                   'updated_at'       => Carbon::now()->toDateString(),
               ];
           }
   
           // Insert all education data in batch
           CandidateEducation::insert($insert_data);
   
           // Return success response
           return response()->json([
               'success' => 'Data added successfully.',
           ]);
       } catch (\Exception $e) {
           // Catch any unexpected errors and return a proper response
           return response()->json([
               'error' => 'An error occurred while processing your request: ' . $e->getMessage(),
           ], 500);
       }
   }
   public function getStep3($id)
   {
      $candidate  =  Candidate::find($id);
      return view('candidate.application-step3',compact('candidate'));
   }
   public function step3Store(Request $request)
   {
       try {
           // Find the candidate by ID
           $candidate = Candidate::findOrFail($request->candidateId);
   
           // Validation rules including file validation for certificate
           $rules = [
               'organization.*'  =>   'nullable|string|max:255',
               'job_position.*'  =>   'nullable|string|max:255',
               'period_from.*'   =>   'nullable|string|max:255',
               'period_to.*'     =>   'nullable|after_or_equal:period_from.*',
               'status.*'        =>   'nullable|string|max:255',              
               'certificate.*'   =>   'nullable|file|mimes:pdf,jpeg,png,jpg,doc,docx|max:2048' // certificate file validation
           ];
   
           // Validate the input
           $validator = Validator::make($request->all(), $rules);
           if ($validator->fails()) {
               return response()->json([
                   'error' => $validator->errors()->all(),
               ]);
           }
   
           // Collect data from the request
           $organization     = $request->organization;
           $job_position     = $request->job_position;          
           $start_dates      = $request->period_from;
           $complete_dates   = $request->period_from;          
           $certificates     = $request->file('certificate'); // Get uploaded files
           $status           = $request->status;
           // Prepare data for batch insert
           $insert_data = [];
           for ($i = 0; $i < count($organization); $i++) {
               $start_date = Carbon::parse($start_dates[$i])->format('Y-m-d');
               $complete_date = Carbon::parse($complete_dates[$i])->format('Y-m-d');
   
               // Handle certificate upload (if exists)
               $certificatePath = null;
               if (isset($certificates[$i])) {
                   // Define a unique name for the file
                   $filename = 'certificate_' . $candidate->id . '_' . time() . '.' . $certificates[$i]->getClientOriginalExtension();
                   // Move the file to the public directory (or you can use storage)
                   $destinationPath = public_path('/experinceCertificates/');
                   $certificates[$i]->move($destinationPath, $filename);
                   // Save the path in the database
                   $certificatePath = '/experinceCertificates/' . $filename;
               }
   
               $insert_data[] = [
                   'organization'      => $organization[$i],
                   'job_position'      => $job_position[$i],
                   'periodFrom'        => $start_dates[$i],
                   'periodTo'          => $complete_dates[$i],
                   'candidate_id'     => $candidate->id,
                   'certificate'      => $certificatePath ?? '0',  // Save the file path or '0' if not uploaded
                   'status'           => $status[$i],                  
                   'created_at'       => Carbon::now()->toDateString(),
                   'updated_at'       => Carbon::now()->toDateString(),
               ];
           }
   
           // Insert all education data in batch
           CandidateExperience::insert($insert_data);
   
           // Return success response
           return response()->json([
               'success' => 'Data added successfully.',
           ]);
       } catch (\Exception $e) {
           // Catch any unexpected errors and return a proper response
           return response()->json([
               'error' => 'An error occurred while processing your request: ' . $e->getMessage(),
           ], 500);
       }
   }
   public function getStep4($id)
   {
      $candidate  =  Candidate::find($id);
      return view('candidate.application-step4',compact('candidate'));
   }  

    public function step4Store(Request $request)
    {
        $candidate  =  Candidate::find($request->candidateId);       
        if ($request->input('published') === 'YES') { 
            $request->validate([
                'published'                  => 'required|in:YES,NO',
                'publications.*.title'       => 'required|string|max:255',
                'publications.*.type'        => 'required|in:journal,conference',
                'indexing.*.type'            => 'required|string',
                'publications.*.scopusLink'  => 'nullable',
                'publications.*.scholarLink' => 'nullable',
                'publications.*.year'        => 'required|integer|digits:4|min:1900|max:' . date('Y'),
            ]);          
            foreach ($request->publications as $index => $publicationData) {
                $publication        =    new Publication;
                $publication->title        =    $publicationData['title'];
                $publication->type         =    $publicationData['type'];
                $publication->indexing     =    $request->indexing[$index]['type']; // Handle the indexing field
                $publication->scopus_link  =    $publicationData['scopusLink'];
                $publication->scholar_link =    $publicationData['scholarLink'];
                $publication->year         =    $publicationData['year'];
                $publication->candidate_id =    $candidate->id;
                $publication->status       =    0;
                $publication->save();                
            }
            $candidateDetails = [
                'name' => $candidate->firstName.$candidate->middleName.$candidate->lastName,
                'email' => $candidate->email,
            ];
            
            Mail::to($candidateDetails['email'])->send(new CandidateNotification($candidateDetails));
            return redirect('applyOnline/success/'.$candidate->id)->with('success', 'Publications saved successfully!');
         }
       

        return redirect()->back()->with('error', 'No publications were submitted.');
    }
    public function successMessage($id)
    {
      $candidate  =  Candidate::find($id);          
      return view('candidate.success-message',compact('candidate'));
    }


   
   

   
 
}
