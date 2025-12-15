<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeaveType;
use App\Models\EmployeeType;
use App\Models\Department;
use App\Models\EmploymentStatus;
use App\Models\AssignedLeave;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\DataTables;

class AssignLeaveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $assignedLeaves = AssignedLeave::with(['leaveType', 'employeeType', 'department', 'employmentStatus'])->get();

            return DataTables::of($assignedLeaves)
                ->addIndexColumn()
                ->addColumn('leave_type', function ($assignedLeave) {
                    return $assignedLeave->leaveType->title ?? 'N/A';
                })
                ->addColumn('employee_type', function ($assignedLeave) {
                    return $assignedLeave->employeeType->title ?? 'N/A';
                })
                ->addColumn('department', function ($assignedLeave) {
                    return $assignedLeave->department->title ?? 'N/A';
                })
                ->addColumn('employment_status', function ($assignedLeave) {
                    return $assignedLeave->employmentStatus->title ?? 'N/A';
                })

                ->addColumn('number_of_days', function ($assignedLeave) {
                    return $assignedLeave->number_of_days ?? 'N/A';
                })

                ->addColumn('status', function ($assignedLeave) {
                    $toggleRoute = route('assign-leave.toggle', $assignedLeave->id);
                    $badgeClass = $assignedLeave->status == 1 ? 'bg-success' : 'bg-danger';
                    $statusText = $assignedLeave->status == 1 ? 'Active' : 'Inactive';

                    return "<a href='{$toggleRoute}'><span class='badge {$badgeClass}'>{$statusText}</span></a>";
                })
                ->addColumn('action', function ($assignedLeave) {
                    $editRoute = route('assign-leave.edit', $assignedLeave->id);
                    return "<a href='{$editRoute}' class='btn btn-primary btn-sm'>Edit</a>";
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        return view('admin.assignLeave.index');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $leaveTypes = LeaveType::all();
        $employeeTypes = EmployeeType::all();
        $departments = Department::all();
        $employmentStatuses = EmploymentStatus::all();

        return view('admin.assignLeave.create', compact('leaveTypes', 'employeeTypes', 'departments', 'employmentStatuses'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the input data
        $validated = $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'employee_type_id' => 'required|exists:employee_types,id',
            'department_id' => 'required|exists:departments,id',
            'employment_status_id' => 'required|exists:employment_status,id',
            'number_of_days' => 'required|integer|min:1',
            'period_start' => 'required|date',
            'period_end' => 'required|date|after_or_equal:period_start',
        ]);
    
        // Add default status and create the record
        AssignedLeave::create(array_merge($validated, ['status' => 1]));

        Alert::success('Success', 'Leave assigned successfully');
    
        // Redirect to the index page with a success message
        return redirect()->route('assign-leave.index');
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
        $leaveTypes = LeaveType::all();
        $employeeTypes = EmployeeType::all();
        $departments = Department::all();
        $employmentStatuses = EmploymentStatus::all();
        $assignedLeave = AssignedLeave::findOrFail($id);

        return view('admin.assignLeave.edit', compact('leaveTypes', 'employeeTypes', 'departments', 'employmentStatuses','assignedLeave'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    // Validate the input data
    $validated = $request->validate([
        'leave_type_id' => 'required|exists:leave_types,id',
        'employee_type_id' => 'required|exists:employee_types,id',
        'department_id' => 'required|exists:departments,id',
        'employment_status_id' => 'required|exists:employment_status,id',
        'number_of_days' => 'required|integer|min:1',
        'period_start' => 'required|date',
        'period_end' => 'required|date|after_or_equal:period_start',
    ]);

    // Find the record by ID
    $assignedLeave = AssignedLeave::findOrFail($id);

    // Update the record with validated data
    $assignedLeave->update($validated);

    Alert::success('Success', 'Leave updated successfully');

    // Redirect to the index page with a success message
    return redirect()->route('assign-leave.index');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function toggle($id)
    {
        $assignedLeave = AssignedLeave::findOrFail($id);
        $assignedLeave->status = $assignedLeave->status == '1' ? '0' : '1';
        $assignedLeave->save();

        Alert::success('Success', 'Status updated successfully');
        return redirect()->route('assign-leave.index');
        
    }
}
