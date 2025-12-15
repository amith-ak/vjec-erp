<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Student;
use App\Models\Tutor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get authenticated employee
        $employee = Employee::where('user_id', Auth::id())->first();
        
        // Get ongoing tutor assignment (handle cases where no tutor is assigned)
        $tutorship = Tutor::where('employee_id', $employee->id)
                          ->where('status', "ongoing")
                          ->first();
    
        if ($request->ajax()) {
            // Fetch only required fields to optimize query performance
            $students = Student::with(['viewDepartment:id,name', 'viewBranch:id,name', 'viewBatch:id,batchName'])
                ->select('id', 'unRegistration_No', 'prefix', 'name', 'photo', 'gender', 'email', 'phone', 'dob', 'address_res', 'admissionNo', 'status')
                ->get();
    
            return DataTables::of($students)
                ->addIndexColumn()
                ->addColumn('register_no', fn($student) => $student->unRegistration_No)
                ->addColumn('name', fn($student) => $student->prefix . ' ' . $student->name)
                ->addColumn('photo', fn($student) => '<img src="' . asset($student->photo ?: 'assets/img/avatar.jpg') . '" alt="Student Image" style="width:50px; height:50px;">')
                ->addColumn('gender', fn($student) => $student->gender ?? 'N/A')
                ->addColumn('email', fn($student) => $student->email ?? 'N/A')
                ->addColumn('phone', fn($student) => $student->phone ?? 'N/A')
                ->addColumn('dob', fn($student) => $student->dob ?? 'N/A')
                ->addColumn('address', fn($student) => $student->address_res ?? 'N/A')
                ->addColumn('admissionNo', fn($student) => $student->admissionNo ?? 'N/A')
                ->addColumn('Status', fn($student) => $student->status ?? 'N/A')
                ->addColumn('action', fn($student) => '<a href="'.route('students.show', $student->id).'" class="btn btn-primary btn-sm">View</a>')
                ->rawColumns(['status', 'photo', 'action'])
                ->make(true);
        }
    
        // Ensure `$tutorship` is available before filtering students
        if ($tutorship) {
            $students = Student::where('batchId', $tutorship->batch_id)
                ->with(['viewDepartment:id,name', 'viewBranch:id,name', 'viewBatch:id,batchName'])
                ->get();
        } else {
            $students = collect(); // Return an empty collection if no tutor is assigned
        }
    
        return view('employee.student.all', compact('students'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $branches    =  Branch::all();
        $batches     =  Batch::all();
        $departments =  Department::all();
        return view('employee.student.create', compact('branches','batches','departments'));
   


    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $request->validate([
        'fullName'          =>  'required|string|max:200',
        'phone'              =>  'required|digits_between:9,13', 
        'email'              =>  'nullable', 
        'batchId'            =>  'nullable|numeric',          
        'department_id'      =>  'nullable|numeric',  
        'branchId'           =>  'nullable|numeric',  
        'dob'                =>  'required',  
        'gender'             =>  'required|string|max:200', 
        'religion'           =>  'required|string|max:200', 
        'caste'              =>  'nullable|string|max:200',  
        'admissionNo'        =>  'nullable|string|max:200', 
        'nationality'        =>  'nullable|string|max:200', 
        'address_res'        =>  'required|string|max:200',  
        'unRegistration_No'  =>  'nullable|string|max:200', 
        'address_commn'      =>  'nullable|string|max:200',
        'admissionDate'      =>  'nullable',
        'image'              =>  'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048' ,// Validate image upload
         ]);
         $student =  new Student;
         $student->prefix         =    $request->prefix;
         $student->name       =    $request->fullName;
         $student->phone          =    $request->phone;
         $student->email          =    $request->email;
         $student->dob            =    $request->dob;
         $student->gender         =    $request->gender;
         $student->religion       =    $request->religion;
         $student->caste          =    $request->caste;
         $student->batchId        =    $request->batchId;
         $student->department_id  =    $request->department_id;
         $student->branch_id      =    $request->branch_id;
         $student->courseid          =    "btech";
         $student->admissionNo       =    $request->admissionNo;
         $student->unRegistration_No =    $request->unRegistration_No;
         $student->admissionDate     =    $request->admissionDate;
         $student->nationality       =    $request->nationality;
         $student->address_res       =    $request->address_res;
         $student->address_comm      =    $request->address_commn;
         $student->status            =    "active";
         $student->photo             =     0;
         $student->save();
         if ($request->hasFile('image')) 
                {
                    $image           =    $request->file('image');
                    $imagename1      =    'student_'.$student->id.'_image.'.$image->getClientOriginalExtension();
                    $destinationpath =    public_path('/student/');
                    $image->move($destinationpath,$imagename1);
                    $student->photo   =    "/student/".$imagename1;
                    $student->save();
                }
        Alert::success('Success', 'Created Successfully');
        return redirect('employee/students');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
