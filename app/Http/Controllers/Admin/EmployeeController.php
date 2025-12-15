<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlliedBranch;
use App\Models\Appointment;
use App\Models\CompletnesStatus;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\EmployeeExperience;
use App\Models\EmployeePersonalDetail;
use App\Models\EmployeeQualification;
use App\Models\EmployeeType;
use App\Models\EmploymentStatus;
use App\Models\Publication;
use App\Models\Role;
use App\Models\State;
use App\Models\User;
use App\Notifications\EmployeeAccountNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   
    public function Index(Request $request)
    {
        if ($request->ajax()) {
            $employees = Employee::with('viewEmployeeType', 'viewDepartment', 'viewDesignation', 'viewPayscale')->get();
            $modelname = 'Employee';
            
            return DataTables::of($employees)
                ->addIndexColumn()
              
                ->addColumn('name', function ($employee) {
                    return $employee->firstName . ' ' . ($employee->middleName ? $employee->middleName . ' ' : '') . $employee->lastName. ' | ' . $employee->staffId_prefix.'-'.$employee->staffId;
                })
                ->addColumn('employeeType', function ($employee) {
                    return $employee->viewEmployeeType->title ?? 'N/A';
                })
                ->addColumn('department', function ($employee) {
                    return $employee->viewDepartment->title ?? 'N/A';
                })
                ->addColumn('designation', function ($employee) {
                    return $employee->viewDesignation->title ?? 'N/A';
                })
                ->addColumn('image', function ($employee) {
                    $imageUrl = $employee->image ? asset($employee->image) : asset('assets/img/avatar.jpg');
                    return '<img src="' . $imageUrl . '" alt="Employee Image" style="width:50px; height:50px;">';
                })
                
                ->addColumn('payscale', function ($employee) {
                    return $employee->viewPayscale->title ?? 'N/A';
                })
                ->addColumn('status', function($row) use ($modelname) {
                    $checked = $row->status == 1 ? 'checked' : '';
                    $statusText = $row->status == 1 ? 'Active' : 'Inactive';

                    return '<div class="demo-vertical-spacing">
                                <label class="switch">
                                    <input type="checkbox" data-model="'.$modelname.'" class="switch-input is-valid status-toggle" data-id="'.$row->id.'" '.$checked.'>
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label">'.$statusText.'</span>
                                </label>
                            </div>';
                })
                ->addColumn('action', function ($employee) {
                    return '<a href="'.route('employees.show', $employee->id).'" class="btn btn-primary btn-sm">View</a>';
                   
                })
                ->rawColumns(['status', 'image', 'action'])
                ->make(true);
        } else {
            $employees = Employee::with('viewEmployeeType', 'viewDepartment', 'viewDesignation', 'viewPayscale')->get();
        }
        
        return view('admin.employee.index', compact('employees'));
    }

    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       $employeeTypes     =    EmployeeType::where('status',1)->get();
       $departments       =    Department::where('status',1)->get();
       $designations      =    Designation::where('status',1)->get();
       $states            =    State::all();
       $employmentStatus  =    EmploymentStatus::where('status',1)->get();
       return view('admin.employee.create',compact('employeeTypes','departments','designations','states','employmentStatus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $collgeCode = 'VJEC';
       $request->validate([
        'firstName'          =>  'required|string|max:200',           
        'middleName'         =>  'nullable|string|max:200',  
        'lastName'           =>  'nullable|string|max:200',  
        'phone'              =>  'required|digits_between:9,13', 
        'email'              =>  'required|unique:users', 
        'designation_id'     =>  'required|numeric',          
        'department_id'      =>  'required|numeric',  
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
        'employeeType_id'    =>  'nullable|string|max:200', 
        'empStatus_id'       =>  'nullable|string|max:200', 
        'joinedDate'         =>  'required',
        'image'              => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048' ,// Validate image upload
         ]); 
         $department  =  Department::find($request->department_id);
        
         if(Employee::where('department_id',$department->id)->exists())
         {
            $staffId = Employee::where('department_id',$department->id)->max('staffId');
         }
         else
         {
            $staffId = 0;
         }
         
         $uniquePrefix = $collgeCode.'-'.$department->code;
        
         $employee    =   new Employee;
         $employee->prefix           =  $request->prefix;
         $employee->ktu_id           =  $request->ktu_id;
         $employee->staffId          =  $staffId + 1; 
         $employee->staffId_prefix   =  $uniquePrefix;      
         $employee->firstName        =  $request->firstName;
         $employee->middleName       =  $request->middleName;
         $employee->lastName         =  $request->lastName;         
         $employee->maritalStatus    =  $request->maritalStatus; 
         $employee->phone            =   $request->phone; 
         $employee->email            =  $request->email; 
         $employee->designation_id   =  $request->designation_id; 
         $employee->department_id    =  $request->department_id; 
         $employee->alliedBranch_id  =  $request->alliedBranchId; 
         $employee->dob              =  $request->dob; 
         $employee->gender           =  $request->gender; 
         if($request->religion == "Other")
         {
            $religion = $request->newReligion;

         }
         else
         {
            $religion = $request->religion;
         }
         $employee->religion         =  $religion; 
         $employee->caste            =  $request->caste; 
         $employee->parish           =  $request->parish; 
         $employee->diocese          =  $request->diocese; 
         $employee->addressline1     =  $request->addressline1; 
         $employee->addressline2     =  $request->addressline2; 
         $employee->city             =  $request->city; 
         $employee->state            =  $request->state; 
         $employee->zipcode          =  $request->zipcode; 
         $employee->employeeType_id   =  $request->employeeType_id; 
         $employee->religion            =  $religion; 
         $employee->caste               =  $request->caste; 
         $employee->parish              =  $request->parish; 
         $employee->diocese             =  $request->diocese; 
         $employee->nationality         =  $request->nationality; 
         $employee->addressline1        =  $request->addressline1; 
         $employee->addressline2        =  $request->addressline2; 
         $employee->city                =  $request->city; 
         $employee->state               =  $request->state; 
         $employee->zipcode             =  $request->zipcode; 
         $employee->employeeType_id     =  $request->employeeType_id; 
         $employee->emplymentStatus_id  =  $request->empStatus_id; 
         $employee->status              =  1; 
         $employee->joinedDate          =  $request->joinedDate;   
         $employee->image               =  0;       
         $employee->save();
        if ($request->hasFile('image')) 
        {
            $image           =    $request->file('image');
            $imagename1      =    'employeeProfile_'.$employee->id.'_image.'.$image->getClientOriginalExtension();
            $destinationpath =    public_path('/profiles/');
            $image->move($destinationpath,$imagename1);
            $employee->image   =    "/profiles/".$imagename1;
            $employee->save();
        }

        $password = 'vjec1234';
        if(User::where('email',$request->email)->exists())
        {
            $user  =   User::where('email',$request->email)->first();
        }
        else
        {
            $user   =   new User;
        }
        $user->name           =   $request->firstName.''.$request->middleName.''.$request->lastName;
        $user->email          =   $request->email ;  
        $user->userType       =   "employee" ;  
        $user->phone          =   $request->phone ;  
        $user->department_id  =   $request->department_id ;  
        $user->designation_id =   $request->designation_id ;  
        $user->branch_id      =   $request->branch_id ;
        $user->password       =   bcrypt($password);
        $user->userName       =   $employee->staffId_prefix.$employee->staffId ;  
        $user->save();
        $employee->user_id    =   $user->id;
        $employee->save();
        $appointment  =  new Appointment;
        $appointment->employee_id     =  $employee->id;
        $appointment->department_id   =  $request->department_id;
        $appointment->designation_id  =  $request->designation_id;
        $appointment->fromDate        =  $request->joinedDate;
        $appointment->status          =  "ongoing";
        $appointment->save();
       
        $user->notify(new EmployeeAccountNotification($user,$password));
        Alert::success('Success', 'Created Successfully');
        return redirect('admin/employees');
    }
    public function getAllied($categoryId)
    {
        $department    =  Department::find($categoryId);
        $subcategories =  AlliedBranch::where('branch_id', $department->branch_id)->get();
        
      
        return response()->json($subcategories);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
       $employee  =  Employee::find($id);
       $employeeTypes     =    EmployeeType::where('status',1)->get();
       $departments       =    Department::where('status',1)->get();
       $designations      =    Designation::where('status',1)->get();
       $states            =    State::all();
       $employmentStatus  =    EmploymentStatus::where('status',1)->get();
       $details           =    EmployeePersonalDetail::where('employee_id',$employee->id)->get();
       $empQualifications =    EmployeeQualification::where('employee_id',$employee->id)->orderBy('priority','ASC')->get();
   
    //    foreach ($empQualifications as $priority => $empQualification)
    //    {
    //     EmployeeQualification::where('id', $empQualification->id)->update(['priority' => $priority + 1]);
       $count             =    CompletnesStatus::where('employee_id',$employee->id)->get()->count();
       $publications      =    Publication::where('employee_id',$employee->id)->orderBy('priority','ASC')->get();
    //    foreach ($publications as $priority => $publication)
    //    {
    //     Publication::where('id', $publication->id)->update(['priority' => $priority + 1]);
    //    } 
       $percentage        =   ($count / 5) * 100;
       $empExpeiences     =   EmployeeExperience::where('employee_id',$employee->id)->orderBy('priority','ASC')->get();
    //     {
    //     EmployeeExperience::where('id', $empExpeience->id)->update(['priority' => $priority + 1]);
    //     } 
      // return view('admin.employee.profile',compact('employee','states','employeeTypes','departments','designations','employmentStatus','details','empQualifications','percentage','publications','empExpeiences'));
      return view('admin.employee.profile-new',compact('employee','states','employeeTypes','departments','designations','employmentStatus','details','empQualifications','percentage','publications','empExpeiences'));
    
    }
    public function viewImage($id)
    {
        $employee  =  Employee::find($id);
        return view('admin.employee.image-cropping',compact('employee'));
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


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
       $employee          =    Employee::find($id);
       $employeeTypes     =    EmployeeType::where('status',1)->get();
       $departments       =    Department::where('status',1)->get();
       $designations      =    Designation::where('status',1)->get();
       $states            =    State::all();
       $employmentStatus  =    EmploymentStatus::where('status',1)->get();
       return view('admin.employee.edit-employee',compact('employeeTypes','departments','designations','states','employmentStatus','employee'));


    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //dd($request->all());
        $employee  =  Employee::find($id);
        $request->validate([
            'firstName'          =>  'required|string|max:200',           
            'middleName'         =>  'nullable|string|max:200',  
            'lastName'           =>  'nullable|string|max:200',  
            'phone'              =>  'required|digits_between:9,13', 
            'email'              =>  'required', 
            'designation_id'     =>  'required|numeric',          
            'department_id'      =>  'required|numeric',  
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
            'joinedDate'         =>  'required',
            'image'              => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048' ,// Validate image upload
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
             $employee->employeeType_id =  $request->empType_id; 
             $employee->emplymentStatus_id  =  $request->empStatus_id;             
             $employee->joinedDate          =  $request->joinedDate; 
             $employee->staffId             =  $request->staffId;   
             $employee->save();
             if(CompletnesStatus::where('employee_id',$employee->id)->where('title',"personal")->exists())
             {
                $completnesStatus = CompletnesStatus::where('employee_id',$employee->id)->where('title',"personal")->first();
             }
             else
             {
                $completnesStatus = new CompletnesStatus;
             }
             $completnesStatus->title   = "personal";
             $completnesStatus->status  = 1;
             $completnesStatus->save();
             $password = 'vjec1234';
             if(User::where('email',$request->email)->exists())
             {
                 $user  =   User::where('email',$request->email)->first();
             }
             else
             {
                 $user   =   new User;
             }
             $user->name           =   $request->firstName.''.$request->middleName.''.$request->lastName;
             $user->email          =   $request->email ;  
             $user->userType       =   "employee" ;  
             $user->phone          =   $request->phone ;  
             $user->department_id  =   $request->department_id ;  
             $user->designation_id =   $request->designation_id ;  
             $user->branch_id      =   $request->branch_id ;
             $user->password       =   bcrypt($password);
             $user->userName       =   $employee->staffId_prefix.$employee->staffId ;  
             $user->save();
             $employee->user_id    =   $user->id;
             $employee->save();
             if(Appointment::where('employee_id',$employee->id)->exists())
             {
                $appointment  =  Appointment::where('employee_id',$employee->id)->first();
             }
             else
             {
                $appointment  =  new Appointment;
             }
             
            $appointment->employee_id     =  $employee->id;
            $appointment->department_id   =  $employee->department_id;
            $appointment->designation_id  =  $employee->designation_id;
            $appointment->fromDate        =  $employee->joinedDate;
            $appointment->status          =  "ongoing";
            $appointment->save();
            
             $user->notify(new EmployeeAccountNotification($user,$password));
            

             Alert::success('Success', 'Created Successfully');
             return redirect('admin/employees/'.$employee->id);

    }
    public function getPersonal($id)
    {
        $employee  =  Employee::find($id);
        return view('admin.employee.get-personal-details',compact('employee'));
   
    }
    public function storePersonal(Request $request,$id)
    {
        $employee  =  Employee::find($id);
       
        $request->validate([
            
            'fullName'           =>  'required|string|max:200',  
            'relation'           =>  'required|string|max:200',  
            'phone'              =>  'nullable|digits_between:9,13', 
            'email'              =>  'nullable',            
            'dob'                =>  'required',  
            'blood_group'        =>  'nullable|string|max:200', 
            'profesion'          =>  'nullable|string|max:200', 
            'organization'       =>  'nullable|string|max:200',  
            'course'             =>  'nullable|string|max:200', 
            'institution'        =>  'nullable|string|max:200', 
            'place'              =>  'nullable|string|max:200',           
             ]); 
             $age = Carbon::parse($request->dob)->age;
             $requests = [
                'employee_id'        =>  $employee->id,               
                'dependentName'      =>  $request->fullName,
                'relation'           =>  $request->relation,
                'dob'                =>  $request->dob,
                'age'                =>  $age, 
                'phone'              =>  $request->phone,    
                'email'              =>  $request->email, 
                'status'             =>  $request->status,   
                'profession'         => $request->profesion,
                'organization'       => $request->organization,
                'course'             => $request->course,
                'institution'        => $request->institution,
                'place'              => $request->place,
                'blood_group'        =>  $request->blood_group
            ];
            EmployeePersonalDetail::create($requests);
            Alert::success('Success', 'Updated Successfully');
            return redirect('admin/employees/'.$employee->id);

    }
    public function getMember($id)
    {
        $member  =  EmployeePersonalDetail::find($id);
        return view('admin.employee.update-family-member',compact('member'));
    }
    public function updateMember(Request $request,$id)
    {
        $member  =  EmployeePersonalDetail::find($id);
        $request->validate([
            
            'fullName'           =>  'required|string|max:200',  
            'relation'           =>  'required|string|max:200',  
            'phone'              =>  'nullable|digits_between:9,13', 
            'email'              =>  'nullable',            
            'dob'                =>  'required',  
            'blood_group'        =>  'nullable|string|max:200', 
            'profesion'          =>  'nullable|string|max:200', 
            'organization'       =>  'nullable|string|max:200',  
            'course'             =>  'nullable|string|max:200', 
            'institution'        =>  'nullable|string|max:200', 
            'place'              =>  'nullable|string|max:200', 
                   
             ]); 
             $age = Carbon::parse($request->dob)->age;
             $requests = [
               
                'dependentName'      =>  $request->fullName,
                'relation'           =>  $request->relation,
                'dob'                =>  $request->dob,
                'age'                =>  $age, 
                'phone'              =>  $request->phone,    
                'email'              =>  $request->email,    
                'profession'         =>  $request->profesion,
                'organization'       =>  $request->organization,
                'course'             =>  $request->course,
                'institution'        =>  $request->institution,
                'place'              =>  $request->place,
                'blood_group'        =>  $request->blood_group,
                'status'             =>  $request->status,    
            ];
            $member->update($requests);
            Alert::success('Success', 'Updated Successfully');
            return redirect('admin/employees/'.$member->employee_id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function addAppointment($id)
    {
        $employee        =   Employee::find($id);
        $departments     =   Department::all();
        $designations    =   Designation::all();
        return view('admin.employee.add-appointment',compact('employee','departments','designations'));

    }
    public function storeAppointment(Request $request,$id)
    {
        $employee = Employee::find($id);
        $validatedData = $request->validate([
            'departmentId'  => 'required|numeric',  
            'designationId' => 'required|numeric',  
            'fromDate'      => 'required|date',                   
            'status'        => 'required|string|max:200',
            'toDate'        => 'required_unless:status,ongoing|date|nullable',
        ]);
        $appointment  =  new Appointment;
       
        $appointment->create([
            'employee_id'    => $employee->id,
            'designation_id' => $validatedData['designationId'],
            'department_id'  => $validatedData['departmentId'],
            'fromDate'       => $validatedData['fromDate'],
            'toDate'         => $validatedData['toDate'] ?? null, 
            'status'         => $validatedData['status'],
        ]);
        Alert::success('Success', 'Updated Successfully');
        return redirect('admin/employee/settings/'.$employee->id);
    }
    public function editAppointment($id)
    {
        $appointment     =   Appointment::find($id);
        $departments     =   Department::all();
        $designations    =   Designation::all();
        return view('admin.employee.edit-appointment',compact('appointment','departments','designations'));
      
    }
    public function updateAppointment(Request $request, $id)
    {
        
        $appointment = Appointment::findOrFail($id);  

        $validatedData = $request->validate([
            'departmentId'  => 'required|numeric',  
            'designationId' => 'required|numeric',  
            'fromDate'      => 'required|date',                   
            'status'        => 'required|string|max:200',
            'toDate'        => 'required_unless:status,ongoing|date|nullable',
        ]);
       
    
        $appointment->update([
            'designation_id' => $validatedData['designationId'],
            'department_id'  => $validatedData['departmentId'],
            'fromDate'       => $validatedData['fromDate'],
            'toDate'         => $validatedData['toDate'] ?? null, 
            'status'         => $validatedData['status'],
        ]);
    
       
        Alert::success('Success', 'Updated Successfully');
        return redirect('admin/employee/settings/'.$appointment->employee_id);
    }
    
}
