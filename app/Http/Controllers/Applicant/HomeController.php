<?php 
  namespace App\Http\Controllers\Applicant;
  use App\Http\Controllers\Controller;
  use App\Models\AdmissionCategory;
  use App\Models\AdmissionEnquiry;
  use App\Models\ApplicantCertificate;
  use App\Models\ApplicantEducation;
  use App\Models\ApplicantParentDetail;
  use App\Models\ApplicantPreference;
  use App\Models\Branch;
  use App\Models\EntranceDetail;
  use App\Models\State;
  use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
  use Illuminate\Support\Facades\Auth;
  use RealRashid\SweetAlert\Facades\Alert;

  class HomeController extends Controller
  {
    public function index()
    {
      $user       =   Auth::user();
      $applicant  =   AdmissionEnquiry::find($user->viewApplicant->id);     
      $branches   =   Branch::all();
      $states     =   State::all();
      $admissionCategories =  AdmissionCategory::all();
      $keamStatus   =   EntranceDetail::where('admission_enquiry_id',$applicant->id)->where('examType',"KEAM")->first();
     
      $jeeStatus    =   EntranceDetail::where('admission_enquiry_id',$applicant->id)->where('examType',"JEE")->first();
      return view('applicant.admission-step2',compact('applicant','branches','states','admissionCategories','keamStatus','jeeStatus'));

    }
    public function storeStep2(Request $request,$id)
    {
      $request->validate([
        'name'               =>  'required|string|max:200',
        'mobile'             =>  'required|digits_between:9,13', 
        'email'              =>  'nullable', 
        'batchId'            =>  'nullable|numeric',          
        'Domicile'           =>  'nullable|numeric',  
        'branchId'           =>  'nullable|numeric',  
        'dob'                =>  'required',  
        'gender'             =>  'required|string|max:200', 
        'religion'           =>  'required|string|max:200', 
        'caste'              =>  'nullable|string|max:200',  
        'casteCategory'      =>  'nullable|string|max:200',  
        'bloodGroup'         =>  'nullable|string|max:200',
        'admissionNo'        =>  'nullable|string|max:200', 
        'nationality'        =>  'nullable|string|max:200', 
        'address_res'        =>  'required|string|max:2000',  
        'unRegistration_No'  =>  'nullable|string|max:200', 
        'address_commn'      =>  'nullable|string|max:200',
        'admissionDate'      =>  'nullable',
        'fatherName'         =>  'required|string|max:200', 
        'fatherEmail'        =>  'required|email', 
        'fatherMobile'       =>  'required|digits_between:9,13',
        'fatherOccup'        =>  'required|string|max:200', 
        'motherName'         =>  'required|string|max:200', 
        'motherEmail'        =>  'required|email', 
        'motherMobile'       =>  'required|digits_between:9,13',
        'motherOccup'        =>  'required|string|max:200', 
        'guardianName'       =>  'required|string|max:200', 
        'guardMobile'        =>  'required|digits_between:9,13',
        'parentAddress_res'  =>  'required|string|max:2000',
        'parentAddress_comm' =>  'required|string|max:2000',
        'image'              =>  'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048' ,// Validate image upload
        ]);
        $applicant  =   AdmissionEnquiry::find($id);
        $applicant->mobile         =     $request->mobile;
        $applicant->email          =     $request->email;
        $applicant->gender         =     $request->gender;
        $applicant->dob            =     $request->dob;
        $applicant->admissionFor   =     $request->admissionFor;
        $applicant->branchId       =     $request->branchId;
        $applicant->religion       =     $request->religion;
        $applicant->caste          =     $request->caste;
        $applicant->casteCategory  =     $request->casteCategory;
        $applicant->nationality    =     $request->nationality;
        $applicant->bloodGroup      =     $request->bloodGroup;
        $applicant->state_dominicle =     $request->Domicile;
        $applicant->aadharNo        =     $request->aadharNo;
        $applicant->address_res     =     $request->address_res;
        $applicant->save();

        //family updations 

        if(ApplicantParentDetail::where('admission_enquiry_id',$applicant->id)->exists())
        {
            $parentDetail  =  ApplicantParentDetail::where('admission_enquiry_id',$applicant->id)->first();
        }
        else
        {
            $parentDetail  =  new ApplicantParentDetail;
        }
        
        $parentDetail->admission_enquiry_id     =   $applicant->id;
        $parentDetail->guardName     =   $request->guardianName;
        $parentDetail->guardMobile   =   $request->guardMobile;
        $parentDetail->fatherName    =   $request->fatherName;
        $parentDetail->fatherMobile  =   $request->fatherMobile;
        $parentDetail->fatherEmail   =   $request->fatherEmail;
        $parentDetail->fatherOccup   =   $request->fatherOccup;
        $parentDetail->motherName    =   $request->motherName;
        $parentDetail->motherMobile  =   $request->motherMobile;
        $parentDetail->motherEmail   =   $request->motherEmail;
        $parentDetail->motherOccup   =   $request->motherOccup;
        $parentDetail->addressComm   =   $request->parentAddress_comm;
        $parentDetail->addressPer    =   $request->parentAddress_comm;
        $parentDetail->save();
          //users table updations 
          $year   =  now()->year;
        $password  = "admission@".$year;
        $user  =  User::find($applicant->userId);
        $user->name        =   $request->name;
        $user->email       =   $request->email;
        $user->userType    =   "applicant";     
        $user->phone       =   $request->mobile;
        $user->branch_id   =   $request->branchId;
      
        $user->save();  
        $applicant->userId =   $user->id;   
        $applicant->save(); 
        Alert::success('Success', 'Updated Successfully');
        return back();

    }
    public function storePreferences(Request $request,$id)
    {
    
      $applicant  =  AdmissionEnquiry::find($id);
      $request->validate([
        'admissionFor'          =>  'required|string|max:200',    
        'admissionCategory'     =>  'required|numeric',        
        'branchId'              =>  'required|numeric',  
        'option2'               =>  'nullable|numeric', 
        'option3'               =>  'nullable|numeric',  
        'option4'               =>  'nullable|numeric',  
        'option5'               =>  'nullable|numeric',  
        'option6'               =>  'nullable|numeric',  
        'option7'               =>  'nullable|numeric',  
        'option8'               =>  'nullable|numeric',  
        'option9'               =>  'nullable|numeric',  
        'option10'               =>  'nullable|numeric',  
      
        ]);
        if(ApplicantPreference::where('admission_enquiry_id',$applicant->id)->exists())
        {
            $preference  =   ApplicantPreference::where('admission_enquiry_id',$applicant->id)->first();
        }
        else
        {
            $preference  =   new ApplicantPreference;
        }
        
        $preference->course                 =  $request->admissionFor;
        $preference->admission_enquiry_id   =  $applicant->id;
        $preference->admission_category_id  =  $request->admissionCategory;
        $preference->option1                =  $request->branchId;
        $preference->option2                =  $request->option2;
        $preference->option3                =  $request->option3;
        $preference->option4                =  $request->option4;
        $preference->option5                =  $request->option5;
        $preference->option6                =  $request->option6;
        $preference->option7                =  $request->option7;
        $preference->option8                =  $request->option8;
        $preference->option9                =  $request->option9;
        $preference->option10               =  $request->option10;
        $preference->save();

        // updating admission enquirees

        $applicant->admission_category_id   =   $request->admissionCategory;
        $applicant->save();

        Alert::success('Success', 'Updated Successfully');
        return back();
    }
    public function storeEducations(Request $request,$id)
    {
    
      $applicant  =  AdmissionEnquiry::find($id);   
      $request->validate([
        'admission_type'      =>  'required|string|max:200',    
        'admissionCategory'   =>  'required|numeric',        
        'institution'        =>  'required|string|max:200',  
        'university'          =>  'nullable|string|max:200', 
        'regNo'               =>  'nullable|string|max:200',  
        'totalMark'           =>  'nullable|numeric',  
        'secMark'             =>  'nullable|numeric',  
        'board'               =>  'nullable|string|max:200',  
        'physics_marks'       =>  'nullable|numeric',  
        'physics_max'         =>  'nullable|numeric',  
        'physics_percentage'  =>  'nullable',  
        'chemistry_marks'     =>  'nullable|numeric',  
        'chemistry_max'       =>  'nullable|numeric',  
        'chemistry_percentage'=>  'nullable',  
        'maths_marks'         =>  'nullable|numeric',  
        'maths_max'           =>  'nullable|numeric',  
        'maths_percentage'    =>  'nullable', 
        'entrance'            =>  'nullable |string|max:200'  
        ]);
        if(ApplicantEducation::where('admission_enquiry_id',$applicant->id)->exists())
        {
          $education      =   ApplicantEducation::where('admission_enquiry_id',$applicant->id)->first();
        }
        else{
          $education      =   new ApplicantEducation;
        }
        
        $education->admission_enquiry_id   =   $applicant->id;
        $education->admission_category_id  =   $request->admissionCategory;
        $education->admission_type         =   $request->admission_type;
        $education->qualification          =   $request->qualification;
        $education->institution            =   $request->institution;
        $education->university             =   $request->university;
        $education->registrationNo         =   $request->regNo;
        $education->passYear               =   $request->passYear;
        $education->totalMarks             =   $request->totalMark;
        $education->acheivedMarks          =   $request->secMark;
        $education->phyMarks               =   $request->physics_marks;
        $education->phyMax                 =   $request->physics_max;
        $education->phyPerc                =   $request->physics_percentage;
        $education->chemMarks              =   $request->chemistry_marks;
        $education->chemMax                =   $request->chemistry_max;
        $education->chemPerc               =   $request->chemistry_percentage;
        $education->mathsMarks             =   $request->maths_marks;
        $education->mathMax                =   $request->maths_max;
        $education->mathPerc               =   $request->maths_percentage;
        $education->pcm                    =   $request->pcm_total;
        $education->pcmPerc                =   $request->pcm_percentage;
        $education->passYear               =   $request->passYear;
        $education->percentage             =   $request->percentage;
        $education->grade                  =   $request->grade;
        if($request->entrance == "other")
        {
          $education->attend_entrance  = "no";
        }
        else
        {
          $education->attend_entrance  = "yes";
        }
        $education->exam1  =  $request->entrance1;
        $education->exam2  =  $request->entrance2;
        $education->save();
        Alert::success('Success', 'Updated Successfully');
        return back();

    }
    public function updateEntrance(Request $request,$id)
    {
    
      $applicant  =  AdmissionEnquiry::find($id);   
      $request->validate([
        'exam_type'               =>  'required|string|max:200',    
        'application_number'      => 'required_if:exam_type,KEAM|nullable|string|max:50',
        'jee_application_number'  =>  'required_if:exam_type,JEE|nullable|string|max:50',      
        'roll_no'                 =>  'required_if:exam_type,KEAM|nullable|string|max:50',
        'jee_roll_no'             =>  'required_if:exam_type,JEE|nullable|string|max:50',  
        'normalized_score'        =>  'nullable', 
        'percentile'              =>  'nullable',  
        'rank'                    =>  'nullable|numeric',  
        'maths_mark_session1'     =>  'nullable|numeric',  
        'maths_mark_session2'     =>  'nullable|',  
        'maths_final'             =>  'nullable|numeric',  
        'physics_mark_session1'   =>  'nullable|numeric',  
        'physics_mark_session2'   =>  'nullable',  
        'physics_final'           =>  'nullable|numeric',  
        'chemistry_mark_session1' =>  'nullable|numeric',  
        'chemistry_mark_session2' =>  'nullable',  
        'chemistry_final'         =>  'nullable',  
        'total_session1'          =>  'nullable',  
        'total_session2'          =>  'nullable', 
        'final_total'             =>  'nullable'  ,
        'nta_score'               =>  'nullable'  ,      
      
      ]);
    
      if(EntranceDetail::where('admission_enquiry_id',$applicant->id)->where('examType',$request->exam_type)->exists())
      {
        $entranceStatus  =  EntranceDetail::where('admission_enquiry_id',$applicant->id)->where('examType',$request->exam_type)->first();
      }
      else
      {
        $entranceStatus  =  new EntranceDetail;
      }

      $entranceStatus->admission_enquiry_id  =  $applicant->id;
      $entranceStatus->examType           =  $request->exam_type;
      if($request->exam_type == "KEAM")
      {
        $entranceStatus->applicationNo      =  $request->application_number;
        $entranceStatus->rollNo             =  $request->roll_no;
      }
      else
      {
         $entranceStatus->applicationNo      =  $request->jee_application_number;
         $entranceStatus->rollNo             =  $request->jee_roll_no;
      }
      
      $entranceStatus->physics_session1    =  $request->physics_mark_session1;
      $entranceStatus->maths_session1      =  $request->maths_mark_session1;
      $entranceStatus->chemistry_session1  =  $request->chemistry_mark_session1;
      $entranceStatus->physics_session2    =  $request->physics_mark_session2;
      $entranceStatus->maths_session2      =  $request->maths_mark_session2;
      $entranceStatus->chemistry_session2       =  $request->chemistry_mark_session2;
      $entranceStatus->physics_final       =  $request->physics_final;
      $entranceStatus->maths_final         =  $request->maths_final;
      $entranceStatus->chem_final          =  $request->chemistry_final;
      $entranceStatus->session1_percentile =  $request->total_session1;
      $entranceStatus->session2_percentile =  $request->total_session2;
      $entranceStatus->total_percentile    =  $request->final_total;
      $entranceStatus->nta_score           =  $request->nta_score;
      if($request->exam_type == "KEAM")
      {
        $entranceStatus->normalized_score    =  $request->normalized_score;

      }
    
      $entranceStatus->keam_percentile     =  $request->percentile;
      if($request->exam_type == "KEAM")
      {
      $entranceStatus->rank                =  $request->keamRank;
      }
      if($request->exam_type == "JEE")
      {
      $entranceStatus->rank                =  $request->jeeRank;
      }

      $entranceStatus->save();
    
      Alert::success('Success', 'Updated Successfully');
      return back();
    }
    public function submitCertificate(Request $request,$id)
    {
    
      $applicant  =  AdmissionEnquiry::find($id);   
      // Define validation rules
        $rules = [
          'certificates' => 'required|array|min:1', // At least one certificate must be selected
        ];

      // List of allowed file types
      $allowedMimeTypes = ['pdf', 'jpg', 'jpeg', 'png'];

      // Define validation for each file input
      $certificateFields = [
          'sslc', 'hse', 'entrance_ScoreCard', 'allotmentMemo', 
          'tc', 'aadharCard', 'keamAllotment', 'sponsorFrom', 
          'validVisa', 'passport', 'passBook', 'photo'
      ];

    foreach ($certificateFields as $field) {
    
        if ($request->hasFile($field)) {
            $rules[$field] = 'file|mimes:' . implode(',', $allowedMimeTypes) . '|max:2048'; // Max 2MB
        }
    }

    // Validate the request
    $validatedData = $request->validate($rules, [
        'certificates.required' => 'You must select at least one certificate.',
        'certificates.min' => 'Select at least one certificate to upload.',
        '*.mimes' => 'Only PDF, JPG, JPEG, and PNG files are allowed.',
        '*.max' => 'Each file must be less than 2MB.',
    ]);

    // Process file uploads
    
    foreach ($certificateFields as $field)
    {
    
      if(ApplicantCertificate::where('admission_enquiry_id',$applicant->id)->where('title',$request->$field)->exists())
      {
        $appliCertificate =  ApplicantCertificate::where('admission_enquiry_id',$applicant->id)->where('title',$request->$field)->first();
      }
      else
      {
        $appliCertificate =  new ApplicantCertificate;
      }
      
      $appliCertificate->admission_enquiry_id  =  $applicant->id;
      $appliCertificate->title                 =  $field;
      $appliCertificate->certificate           =  0;
      $appliCertificate->save();
        if ($request->hasFile($field))
        {
          $image           =    $request->file($field);
          $imagename1      =    'student_'.$field.'_'.$applicant->id.'_image.'.$image->getClientOriginalExtension();
          $destinationpath =    public_path('/applicantCertificates/');
          $image->move($destinationpath,$imagename1);
          $appliCertificate->certificate   =    "/applicantCertificates/".$imagename1;
          $appliCertificate->save();
          
        }
    }

    return back()->with('success', 'Certificates uploaded successfully.');
    }
    public function reviewApplications($id)
    {
      $applicant  =  AdmissionEnquiry::find($id)->with('viewCertificates','viewPreference','viewFamily'); 
      return view('applicant.review-application',compact('applicant'));

    }
    public function declaFormSubmission(Request $request,$id)
    {
      
      $applicant  =  AdmissionEnquiry::find($id);
      $applicant->place =  $request->place;
      $applicant->finalSubdate =  Carbon::parse($request->date)->toDateString();
      $applicant->candSign =  0;
      $applicant->parentSign =  0;
      $applicant->terms =  "yes";
      $applicant->applicationStatus = "submitted";
      $applicant->save();
      if ($request->hasFile('candiSign')) 
      {
          $image           =    $request->file('candiSign');
          $imagename1      =    'candidateSign'.$applicant->id.'_image.'.$image->getClientOriginalExtension();
          $destinationpath =    public_path('/applicantSignature/');
          $image->move($destinationpath,$imagename1);
          $applicant->candSign   =    "/applicantSignature/".$imagename1;
          $applicant->save();
      }
      if ($request->hasFile('parentSign')) 
      {
          $image           =    $request->file('parentSign');
          $imagename1      =    'parentSign'.$applicant->id.'_image.'.$image->getClientOriginalExtension();
          $destinationpath =    public_path('/parentSignature/');
          $image->move($destinationpath,$imagename1);
          $applicant->parentSign   =    "/parentSignature/".$imagename1;
          $applicant->save();
      }
      Alert::success('Success','Submitted successfully');
      return back();
  
    }
  }
