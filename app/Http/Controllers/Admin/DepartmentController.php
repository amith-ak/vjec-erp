<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Department;
use App\Models\DepartmentDetail;
use App\Models\DepartmentHead;
use App\Models\Employee;
use App\Models\EmployeeQualification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        $departments = Department::with(['viewBranch', 'departmentHeads', 'viewDetails'])->get();

        $branches = Branch::where('status', 1)->get();

        return view('admin.department.index', compact('departments', 'branches'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => [
                'required',
                'string',
                'max:200',
                'regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/'
            ],
            'code' => [
                'required',
                'string',
                'max:200',
                'regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/'
            ],
            'branch_id' => 'nullable|numeric',

            'location' => [
                'nullable',
                'string',
                'max:200',
                'regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/'
            ],

            'establishedDate' => 'required|date|before_or_equal:today',
        ]);
        $requests = [
            'title'            =>  $request->title,
            'code'             =>  $request->code,
            'branch_id'        =>  $request->branch_id,
            'establishedDate'  =>  $request->establishedDate,
            'location'         =>  $request->location,
            'status'           =>  1,
        ];
        Department::create($requests);
        Alert::success('Success', 'Updated Successfully');
        return redirect('admin/department');
    }

    public function toggleStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:departments,id',
            'status' => 'required|boolean',
        ]);

        $department = Department::findOrFail($request->id);
        $department->status = $request->status;
        $department->save();

        return response()->json(['success' => true]);
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $branches    =  Branch::where('status', '1')->get();
        $department  =  Department::find($id);
        return view('admin.department.edit', compact('department', 'branches'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $department     =   Department::find($id);
        $request->validate([
            'title' => [
                'required',
                'string',
                'max:200',
                'regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/'
            ],
            'code' => [
                'required',
                'string',
                'max:200',
                'regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/'
            ],
            'branch_id' => 'nullable|numeric',

            'location' => [
                'nullable',
                'string',
                'max:200',
                'regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/'
            ],

            'establishedDate' => 'required|date|before_or_equal:today',
        ]);
        $requests = [
            'title'            =>  $request->title,
            'code'             =>  $request->code,
            'branch_id'        =>  $request->branch_id,
            'establishedDate'  =>  $request->establishedDate,
            'location'         =>  $request->location,
            'status'           =>  1,
        ];
        $department->fill($requests)->save();
        Alert::success('Success', 'Updated Successfully');
        return redirect('admin/department');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function assignHead($id)
    {
        $department = Department::findOrFail($id);

        $departmentHeads = DB::table('employees')
            ->join('employee_roles', 'employees.id', '=', 'employee_roles.employee_id')
            ->join('roles', 'employee_roles.role_id', '=', 'roles.id')
            ->where('roles.slug', 'department_head')
            ->where('employees.department_id', $id)
            ->select('employees.*', 'roles.title as role_name', 'roles.slug as role_slug')
            ->get();

        $deptDetail = DepartmentDetail::where('department_id', $id)->first();
        $assignedHead = DepartmentHead::where('department_id', $department->id)
            ->where('status', 'ongoing')
            ->orderBy('fromDate', 'desc')
            ->first();
        // dd($assignedHead);
        return view(
            'admin.department.assign-head',
            compact('department', 'departmentHeads', 'deptDetail', 'assignedHead')
        );
    }

    public function storeAssignedHead(Request $request, $id)
    {
        $request->validate([
            'departmentHead' => ['required', 'exists:employees,id'],
            'fromDate'       => ['required', 'date'],
            'toDate'         => ['nullable', 'date', 'after_or_equal:fromDate'],
            'status'         => ['required', 'in:ongoing,completed'],
        ], [
            'departmentHead.required' => 'Please select an employee.',
            'departmentHead.exists'   => 'Selected employee is invalid.',
            'fromDate.required'       => 'From date is required.',
            'fromDate.date'           => 'From date must be a valid date.',
            'toDate.date'             => 'To date must be a valid date.',
            'toDate.after_or_equal'   => 'To date must be after or equal to From date.',
        ]);

        $department = Department::findOrFail($id);
        $employee   = Employee::findOrFail($request->departmentHead);
        $from = Carbon::parse($request->fromDate)->toDateString();
        $to   = $request->toDate ? Carbon::parse($request->toDate)->toDateString() : null;

        /*
    |--------------------------------------------------------------------------
    | Check Date Overlap in same department
    |--------------------------------------------------------------------------
    */

        $exists = DepartmentHead::where('department_id', $department->id)
            ->where(function ($query) use ($from, $to) {

                $query->where('fromDate', '<=', $to ?? $from)
                    ->where(function ($q) use ($from) {
                        $q->whereNull('toDate')
                            ->orWhere('toDate', '>=', $from);
                    });
            })
            ->exists();

        if ($exists) {
            Alert::error('Error', 'HOD already assigned for this date range in this department.');
            return redirect()->back()->withInput();
        }


        $existingHead = DepartmentHead::where('department_id', $department->id)
            ->where('employee_id', $request->departmentHead)
            ->where('status', 'ongoing')
            ->first();

        if ($existingHead) {
            Alert::error('Error', 'This employee is already assigned as the head for this department.');
            return redirect()->back();
        }

        DB::beginTransaction();
        try {
            $head = new DepartmentHead();
            $head->department_id = $department->id;
            $head->employee_id   = $request->departmentHead;
            $head->user_id       = $employee->user_id;
            $head->fromDate      = $request->fromDate ? Carbon::parse($request->fromDate)->toDateString() : now()->toDateString();
            $head->toDate        = $request->toDate ? Carbon::parse($request->toDate)->toDateString() : null;
            $head->status        = $request->status;
            $head->save();

            DB::commit();
            Alert::success('Success', 'Assigned Successfully');
            // return redirect('admin/department');
            return redirect()->route('department.head', $department->id)->with('activeTab', 'navs-tab-details');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Error', 'Something went wrong: ' . $e->getMessage());
            return redirect()->route('department.index');
        }
    }
    public function updateHead($id)
    {
        $assignedHead = DepartmentHead::findOrFail($id);
        $department   = $assignedHead->department;

        // Get all employees eligible for department head
        $departmentHeads = DB::table('employees')
            ->join('employee_roles', 'employees.id', '=', 'employee_roles.employee_id')
            ->join('roles', 'employee_roles.role_id', '=', 'roles.id')
            ->where('roles.slug', 'department_head')
            ->select('employees.*')
            ->get();

        return view('admin.department.updateHeadModal', compact('assignedHead', 'department', 'departmentHeads'));
    }
    public function updateAssignedHead(Request $request, $id)
    {
        $request->validate([
            'departmentHead' => ['required', 'exists:employees,id'],
            'fromDate'       => ['required', 'date'],
            'toDate'         => ['nullable', 'date', 'after_or_equal:fromDate'],
            'status'         => ['required', 'in:ongoing,completed']
        ], [
            'departmentHead.required' => 'Please select an employee.',
            'departmentHead.exists'   => 'Selected employee is invalid.',
            'fromDate.required'       => 'From date is required.',
            'fromDate.date'           => 'From date must be a valid date.',
            'toDate.date'             => 'To date must be a valid date.',
            'toDate.after_or_equal'   => 'To date must be after or equal to From date.',
        ]);

        $head = DepartmentHead::findOrFail($id);
        $employee = Employee::findOrFail($request->departmentHead);

        $from = Carbon::parse($request->fromDate)->toDateString();
        $to   = $request->toDate ? Carbon::parse($request->toDate)->toDateString() : null;

        /*
        |--------------------------------------------------------------------------
        | Check Date Overlap (Ignore current record)
        |--------------------------------------------------------------------------
        */

        $exists = DepartmentHead::where('department_id', $head->department_id)
            ->where('id', '!=', $head->id)
            ->where(function ($query) use ($from, $to) {

                $query->where('fromDate', '<=', $to ?? $from)
                    ->where(function ($q) use ($from) {
                        $q->whereNull('toDate')
                            ->orWhere('toDate', '>=', $from);
                    });
            })
            ->exists();

        if ($exists) {
            Alert::error('Error', 'HOD already assigned for this date range in this department.');
            return redirect()->back()->withInput();
        }

        /*
        |--------------------------------------------------------------------------
        | Only one ongoing HOD per department
        |--------------------------------------------------------------------------
        */

        if ($request->status == 'ongoing') {

            $ongoing = DepartmentHead::where('department_id', $head->department_id)
                ->where('status', 'ongoing')
                ->where('id', '!=', $head->id)
                ->exists();

            if ($ongoing) {
                Alert::error('Error', 'This department already has another ongoing HOD.');
                return redirect()->back()->withInput();
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Update Data
        |--------------------------------------------------------------------------
        */

        $head->update([
            'employee_id' => $request->departmentHead,
            'user_id'     => $employee->user_id,
            'fromDate'    => $from,
            'toDate'      => $to,
            'status'      => $request->status
        ]);

        Alert::success('Success', 'Department Head Updated Successfully');

        return redirect()->back();
    }
    public function viewDetails($id)
    {
        $department = Department::findOrFail($id);

        $deptDetail = DepartmentDetail::where('department_id', $department->id)->first();

        // Ongoing HOD
        $hod = DepartmentHead::where('department_id', $department->id)
            ->where('status', 'ongoing')
            ->first();
        // All eligible employees for HOD dropdown
        $departmentHeads = DB::table('employees')
            ->join('employee_roles', 'employees.id', '=', 'employee_roles.employee_id')
            ->join('roles', 'employee_roles.role_id', '=', 'roles.id')
            ->where('roles.slug', 'department_head')
            ->where('employees.department_id', $id)
            ->select('employees.*')
            ->get();

       // Team Members with Designation
    $teamMembers = Employee::with('viewDesignation')
                    ->where('department_id', $id)
                    ->get();
        if (!$deptDetail && !$hod) {
            return redirect()->route('department.index')
                ->with('warning', 'Please configure the department before viewing.');
        }

        return view(
            'admin.department.view-department-details',
            compact('department', 'hod', 'departmentHeads', 'deptDetail','teamMembers')
        );
    }
    public function storeDetails(Request $request, $id)
    {
        $department = Department::findOrFail($id);

        $request->validate([
            'address'    => 'required|string|max:2000',
            'phone'      => 'required|digits_between:7,10',
            'vision'     => 'nullable|string|max:5000',
            'mission'    => 'nullable|string|max:5000',
            'longGoals'  => 'nullable|string|max:5000',
            'shortGoals' => 'nullable|string|max:5000',
        ]);

        DepartmentDetail::updateOrCreate(
            ['department_id' => $department->id], // condition
            [
                'address'    => $request->address,
                'phone'      => $request->phone,
                'vision'     => $request->vision,
                'mission'    => $request->mission,
                'shortGoals' => $request->shortGoals,
                'longGoals'  => $request->longGoals,
            ]
        );

        Alert::success('Success', 'Department Details Saved Successfully');
        return back();
    }
    public function viewEmployees($id)
    {
        $employees =  Employee::where('department_id', $id)->get();
    }
}
