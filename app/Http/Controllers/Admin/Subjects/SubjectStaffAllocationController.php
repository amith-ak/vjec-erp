<?php

namespace App\Http\Controllers\Admin\Subjects;

use App\Http\Controllers\Controller;
use App\Models\BranchSemesterSubject;
use App\Models\Employee;
use App\Models\EmployeeSubject;
use Illuminate\Http\Request;

class SubjectStaffAllocationController extends Controller
{
    public function index($branchSemester)
{
    $subjects = BranchSemesterSubject::with([
        'subject',
        'employeeSubjects.employee'
    ])
    ->where('branch_semester_id', $branchSemester)
    ->get();

    $employees = Employee::where('status',1)->get();

    return view('admin.subjects.staff-allocation.index', [
        'branchSemester' => $branchSemester,
        'subjects' => $subjects,
        'employees' => $employees
    ]);
}
public function assignStaff(Request $request)
{
    $request->validate([
        'employee_id' => 'required',
        'branch_semester_subject_id' => 'required'
    ]);

    $exists = EmployeeSubject::where('employee_id',$request->employee_id)
        ->where('branch_semester_subject_id',$request->branch_semester_subject_id)
        ->exists();

    if($exists){
        return response()->json([
            'success'=>false,
            'message'=>'Staff already assigned'
        ]);
    }

    EmployeeSubject::create([
        'employee_id' => $request->employee_id,
        'branch_semester_subject_id' => $request->branch_semester_subject_id,
        'academic_batch_id' => null,
        'status' => 1
    ]);

    return response()->json([
        'success'=>true,
        'message'=>'Staff assigned successfully'
    ]);
}
public function removeStaff(Request $request)
{
    $staff = EmployeeSubject::findOrFail($request->id);

    $staff->delete();

    return response()->json([
        'success'=>true
    ]);
}
}
