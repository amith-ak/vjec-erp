<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\CompensatoryLeaveRequest;
use App\Models\CompletnesStatus;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\EmployeeBank;
use App\Models\EmployeeCompensatoryLeave;
use App\Models\EmployeeExperience;
use App\Models\EmployeeLeaveApprover;
use App\Models\EmployeeLeaveSet;
use App\Models\EmployeePersonalDetail;
use App\Models\EmployeeQualification;
use App\Models\EmployeeType;
use App\Models\EmploymentStatus;
use App\Models\Holiday;
use App\Models\Leave;
use App\Models\LeaveSet;
use App\Models\LeaveSetTitle;
use App\Models\Publication;
use App\Models\Role;
use App\Models\State;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class ProfileController extends Controller
{
   public function myProfile()
   {
    $employee     =  Employee::where('user_id',Auth::user()->id)->first();
    if(EmployeeLeaveSet::where('employee_id',$employee->id)->exists())
    {
        $empLeaveset    =  EmployeeLeaveSet::where('employee_id',$employee->id)->first(); 
        $leaveSets      =  LeaveSet::where('leave_set_title_id',$empLeaveset->leave_set_title_id)->get();
       
    }
    else
    {
        $empLeaveset =   null; 
        $leaveSets   =   null;
    }
    if(EmployeeBank::where('employee_id',$employee->id)->exists())
    {
        $empBank    =  EmployeeBank::where('employee_id',$employee->id)->first();
    }
    else
    {
        $empBank = null;
    }
    if(EmployeeLeaveApprover::where('employee_id',$employee->id)->exists())
    {
        $leaveApprover  =  EmployeeLeaveApprover::where('employee_id',$employee->id)->first();   
    }
    else
    {
        $leaveApprover  =  null;
    }
    $roles             =    Role::where('status',1)->get();
    $leaveSetTitles    =    LeaveSetTitle::where('status',1)->get();
    $states            =    State::all();   
    $employmentStatus  =    EmploymentStatus::where('status',1)->get();
    $employeeTypes     =    EmployeeType::where('status',1)->get();
    $departments       =    Department::where('status',1)->get();
    $designations      =    Designation::where('status',1)->get();
    $states            =    State::all();
    $employmentStatus  =    EmploymentStatus::where('status',1)->get();
    $roles             =    Role::where('status',1)->get();
    $details           =    EmployeePersonalDetail::where('employee_id',$employee->id)->get();
    $empQualifications =    EmployeeQualification::where('employee_id',$employee->id)->orderBy('priority','ASC')->get();
    $empExpeiences     =   EmployeeExperience::where('employee_id',$employee->id)->orderBy('priority','ASC')->get();
    $publications      =    Publication::where('employee_id',$employee->id)->orderBy('priority','ASC')->get();
    return view('employee.my-profile',compact('employee','empLeaveset','leaveSetTitles','leaveSets','empBank','leaveApprover','publications','empExpeiences','roles','states','employmentStatus','employeeTypes','departments','designations','details','empQualifications'));
   }
   public function getImage()
   {
      $employee       =  Employee::where('user_id',Auth::user()->id)->first();
       return view('employee.image-cropping',compact('employee'));
   }
   public function cropImageUploadAjax(Request $request)
   {
       $member = Employee::find($request->member);
       
       if ($request->has('image') && !empty($request->image)) {
           // Check if the member already has an image and remove it
           if ($member->image != null && $member->image != '0') {
               $clientImagePath = public_path($member->image);
               // Delete old image if it exists
               if (file_exists($clientImagePath)) {
                   unlink($clientImagePath);
               }
           }

           // Ensure the folder exists, if not create it
           $folderPath = public_path('profiles/');
           if (!file_exists($folderPath)) {
               mkdir($folderPath, 0755, true); // Create folder with proper permissions
           }

           // Split the base64 string into data and the image type
           $imageParts = explode(";base64,", $request->image);
           if (count($imageParts) > 1) {
               $imageTypeAux = explode("image/", $imageParts[0]);
               $imageType = $imageTypeAux[1]; // Get the image type (e.g., png, jpg)

               $imageBase64 = base64_decode($imageParts[1]); // Decode the base64 string

               // Generate a unique name for the image
               $imageName = uniqid() . '.png'; 
               $imageFullPath = $folderPath . $imageName;

               // Save the image to the folder
               file_put_contents($imageFullPath, $imageBase64);

               // Save the image name to the member record
               $member->image = 'profiles/' . $imageName; // Store the relative path
               $member->save();

               return response()->json(['success' => 'Crop Image Uploaded Successfully']);
           } else {
               return response()->json(['error' => 'Invalid image data'], 400);
           }
       }

       return response()->json(['error' => 'No image uploaded'], 400);
   }
   public function updateProfile(Request $request)
   {
    $employee     =  Employee::where('user_id',Auth::user()->id)->first();
  
    $request->validate([
        'firstName'          =>  'required|string|max:200',           
        'middleName'         =>  'nullable|string|max:200',  
        'lastName'           =>  'nullable|string|max:200',  
        'phone'              =>  'required|digits_between:9,13', 
        'email'              =>  'nullable', 
        'designation_id'     =>  'nullable|numeric',          
        'department_id'      =>  'nullable|numeric',  
        'alliedBranchId'     =>  'nullable|numeric',  
        'dob'                =>  'required',  
        'gender'             =>  'required|string|max:200', 
        'religion'           =>  'required|string|max:200', 
        'caste'              =>  'nullable|string|max:200',  
        'parish'             =>  'nullable|string|max:200', 
        'nationality'        =>  'nullable|string|max:200', 
        'addressline1'       =>  'required|string|max:200',  
        'addressline2'       =>  'nullable|string|max:200', 
        'city'               =>  'nullable|string|max:200', 
        'state'              =>  'nullable|string|max:200', 
        'zipcode'            =>  'nullable|numeric', 
        'empType_id'         =>  'nullable|string|max:200', 
        'empStatus_id'       =>  'nullable|string|max:200', 
        'joinedDate'         =>  'nullable',
        'image'              =>  'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048' ,// Validate image upload
         ]);
         $employee->prefix          =  $request->prefix;
         $employee->ktu_id          =  $request->ktu_id;        
         $employee->firstName       =  $request->firstName;
         $employee->middleName      =  $request->middleName;             
         $employee->lastName        =  $request->lastName; 
         $employee->maritalStatus   =  $request->maritalStatus; 
         $employee->phone           =   $request->phone; 
         $employee->email           =  $request->email; 
         $employee->designation_id  =  $request->designation_id; 
         $employee->department_id   =  $request->department_id; 
         $employee->alliedBranch_id =  $request->alliedBranchId; 
         $employee->dob             =  $request->dob; 
         $employee->gender          =  $request->gender; 
         $employee->religion        =  $request->religion; 
         $employee->caste           =  $request->caste; 
         $employee->parish          =  $request->parish; 
         $employee->diocese         =  $request->diocese; 
         $employee->nationality     =  $request->nationality; 
         $employee->addressline1    =  $request->addressline1; 
         $employee->addressline2    =  $request->addressline2; 
         $employee->city            =  $request->city; 
         $employee->state           =  $request->state; 
         $employee->zipcode         =  $request->zipCode; 
         $employee->old_staff_id    =  $request->staffId;   
         $employee->save();
         if(User::where('email',$request->email)->exists())
         {
             $user  =   User::where('email',$request->email)->first();
         }
         else
         {
            Alert::warning('Warning', 'Please contact College Admin!');
            return back();
         }
         
         $user->phone          =   $request->phone ;          
         $user->save();
         
       
         if(CompletnesStatus::where('employee_id',$employee->id)->where('title',"personal")->exists())
         {
            $completnesStatus = CompletnesStatus::where('employee_id',$employee->id)->where('title',"personal")->first();
         }
         else
         {
            $completnesStatus = new CompletnesStatus;
         }
         $completnesStatus->employee_id  = $employee->id;
         $completnesStatus->title   = "personal";
         $completnesStatus->status  = 1;
         $completnesStatus->save();

         Alert::success('Success', 'Updated Successfully');
         return redirect('/employee/my-profile');

   }
   public function myLeave()
   {
    $employee     =  Employee::where('user_id',Auth::user()->id)->first();
    $leaves       =  Leave::where('employee_id',$employee->id)->get();
    if(EmployeeLeaveSet::where('employee_id',$employee->id)->exists())
    {
        $empLeaveset    =  EmployeeLeaveSet::where('employee_id',$employee->id)->first(); 
        $leaveSets      =  LeaveSet::where('leave_set_title_id',$empLeaveset->leave_set_title_id)->get();
       
    }
    else
    {
        $empLeaveset = []; 
        $leaveSets   = [];
    }
    if(CompensatoryLeaveRequest::where('employee_id',$employee->id)->where('status',"approved")->exists())
    {
        $compLeaves  = CompensatoryLeaveRequest::where('employee_id',$employee->id)->where('status',"approved")->get();
    }
    else
    {
        $compLeaves  =  []; 
    }
    if(EmployeeCompensatoryLeave::where('employee_id',$employee->id)->exists())
    {
        $cleaves  = EmployeeCompensatoryLeave::where('employee_id',$employee->id)->get();
    }
    else
    {
        $cleaves  =  []; 
    }
  
    return view('employee.leave-management',compact('employee','empLeaveset','leaveSets','leaves','compLeaves','cleaves'));
   // return view('employee.my-leave-set',compact('employee','empLeaveset','leaveSets','leaves'));
   }
   

}
