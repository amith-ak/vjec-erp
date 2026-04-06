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


        $employee = Employee::where('user_id', Auth::id())->first();

        $tutorship = Tutor::where('employee_id', $employee->id)
            ->where('status', "ongoing")
            ->first();

        if ($request->ajax()) {

            $students = Student::query()
                ->leftJoin('department_students as ds', 'ds.student_id', '=', 'students.id')
                ->leftJoin('semester_students as ss', 'ss.student_id', '=', 'students.id')
                ->leftJoin('student_addresses as sa', function ($join) {
                    $join->on('sa.student_id', '=', 'students.id')
                        ->where('sa.type', 'permanent');
                })
                ->leftJoin('student_documents as sd', function ($join) {
                    $join->on('sd.student_id', '=', 'students.id')
                        ->where('sd.document_type', 'photo'); // OR 'profile_photo'
                })

                ->select(
                    'students.id',
                    'students.university_registration_no',
                    'students.first_name',
                    'students.last_name',
                    'students.admission_no',
                    'students.gender',
                    'students.email',
                    'students.phone',
                    'students.date_of_birth',
                    'students.image',
                    'students.status',
                    'sa.address_line1',
                    'sa.city',
                    'sa.state',
                    'sd.file_path as photo_path',

                );

            // ================= FILTER BY TUTOR =================
            if ($tutorship) {

                if ($tutorship->department_id) {
                    $students->where('ds.department_id', $tutorship->department_id);
                }

                if ($tutorship->batchId) {
                    //   $students->where('ss.academic_year_id', $tutorship->batchId);
                }
                // print_r($tutorship);die;
            } else {
                $students->whereRaw('1=0'); // no tutor → no students
            }

            return DataTables::of($students)
                ->addIndexColumn()

                ->addColumn('register_no', fn($s) => $s->university_registration_no ?? '-')

                ->addColumn('name', function ($s) {
                    return $s->first_name . ' ' . $s->last_name;
                })

                ->addColumn('photo', function ($s) {

                    if (!empty($s->photo_path)) {
                        $url = asset('storage/' . $s->photo_path);
                    } elseif (!empty($s->image)) {
                        $url = asset('storage/' . $s->image); // fallback
                    } else {
                        $url = asset('assets/img/avatar.jpg');
                    }

                    return '<img src="' . $url . '" width="40" height="40" class="rounded-circle">';
                })

                ->addColumn('address', function ($s) {
                    return $s->address_line1
                        ? $s->address_line1 . ', ' . $s->city . ', ' . $s->state
                        : '-';
                })

                ->addColumn('status', function ($s) {
                    return $s->status == 'active'
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>';
                })

                ->addColumn('action', function ($s) {
                    return '<a href="' . route('students.show', $s->id) . '" class="btn btn-sm btn-primary">View</a>';
                })

                ->rawColumns(['photo', 'status', 'action'])
                ->make(true);
        }

        return view('employee.student.all');
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $branches    =  Branch::all();
        $batches     =  Batch::all();
        $departments =  Department::all();
        return view('employee.student.create', compact('branches', 'batches', 'departments'));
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
            'image'              =>  'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Validate image upload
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
        if ($request->hasFile('image')) {
            $image           =    $request->file('image');
            $imagename1      =    'student_' . $student->id . '_image.' . $image->getClientOriginalExtension();
            $destinationpath =    public_path('/student/');
            $image->move($destinationpath, $imagename1);
            $student->photo   =    "/student/" . $imagename1;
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
        $student = Student::with([
            'viewFamily',
            'viewEducation',
            'viewAddress',
            'viewDocuments',
            'viewStudentDepartment',
            'viewSemester'
        ])->findOrFail($id);


        return view('employee.student.view', compact('student'));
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
