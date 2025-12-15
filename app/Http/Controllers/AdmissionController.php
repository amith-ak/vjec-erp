<?php

namespace App\Http\Controllers;

use App\Models\AdmissionEnquiry;
use App\Models\ApplicantParentDetail;
use App\Models\Branch;
use App\Models\Student;
use App\Models\User;
use App\Notifications\AdmissionNotification;
use Illuminate\Http\Request;

class AdmissionController extends Controller
{
    public function step1()
    {
        $branches  = Branch::all();
        return view('admission.step1',compact('branches'));
    }
    public function storeStep1(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:200|string',            
            'mobile'        => 'required|digits_between:9,13',    
            'email'         => 'required|email',            
            'gender'        =>  'required|string',
            'religion'      =>  'required|string',
            'caste'         =>  'required|string',
            'parish'        =>  'nullable|string',           
            'address_res'   =>  'required|string|max:2000',
            'branchId'      =>  'required|numeric',
                             
        ]);
        $year  =   now()->year;       
        $applicantPrefix  =  'VJEC'.$year;      
        $appNo            =   AdmissionEnquiry::all()->max('appNo')+1;
        $applicantId      =   $applicantPrefix.'-'.$appNo;
        $applicant        =   new AdmissionEnquiry;
        $applicant->name  =  $request->name;
        if($request->gender == "male" )
        {
            $applicant->prefix  = "Mr.";
        }
        else
        {
            $applicant->prefix  = "Ms.";
        }
        $applicant->appNo          =     $appNo;
        $applicant->appPrefix      =     $applicantPrefix;
        $applicant->academicYear   =     $year;
        $applicant->mobile         =     $request->mobile;
        $applicant->email          =     $request->email;
        $applicant->gender         =     $request->gender;
        $applicant->admissionFor   =     $request->admissionFor;
        $applicant->branchId       =     $request->branchId;
        $applicant->religion       =     $request->religion;
        $applicant->caste          =     $request->caste;
        $applicant->address_res    =     $request->address_res;
        $applicant->applicationStatus = "submitted";
        $applicant->applicantId       =  $applicantId;
        $applicant->admissionStatus = "applied";
        $applicant->save();
        if(ApplicantParentDetail::where('admission_enquiry_id',$applicant->id)->exists())
        {
            $parentDetail  =  ApplicantParentDetail::where('admission_enquiry_id',$applicant->id)->first();
        }
        else
        {
            $parentDetail  =  new ApplicantParentDetail;
        }
        $parentDetail->admission_enquiry_id     =   $applicant->id;
        $parentDetail->guardName     =   $request->parent;
        $parentDetail->guardMobile   =   $request->parentMobile;
        $parentDetail->save();
        $password  = "admission@".$year;
        if(User::where('email',$request->email)->exists())
        {
            $user =  User::where('email',$request->email)->first();
        }
        else
        {
            $user  =  new User;
        }
        $user->name        =   $request->name;
        $user->email       =   $request->email;
        $user->userType    =   "applicant";
        $user->userName    =   $applicantId;
        $user->phone       =   $request->mobile;
        $user->branch_id   =   $request->branchId;
        $user->password    =   $password;
        $user->save();  
        $applicant->userId =   $user->id;   
        $applicant->save(); 

        $user->notify(new AdmissionNotification($user,$password));       
        return redirect('admission/step1/success/'.$applicant->id);

    }
    public function step1Success($id)
    {
        $year  =   now()->year;
        $applicant  =  AdmissionEnquiry::find($id);        
        return view('admission.step1-success',compact('applicant','year'));
       
    }
}
