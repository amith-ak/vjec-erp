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
        if ($request->ajax()) {
            // Eager load viewBranch and departmentHeads relationships
            $departments = Department::with(['viewBranch', 'departmentHeads'])->get();

            return DataTables::of($departments)
                ->addIndexColumn()
                ->addColumn('title', fn($department) => e($department->title))
                ->addColumn('branch', fn($department) => e($department->viewBranch->title ?? 'N/A'))
                ->addColumn('code', fn($department) => e($department->code))
                ->addColumn('establishedDate', fn($department) => Carbon::parse($department->establishedDate)->format('d-m-Y'))
                ->addColumn('status', function ($department) {
                    $statusBadge = $department->status == 1
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>';
                    return '<a href="'.route('department.toggle', $department->id).'">'.$statusBadge.'</a>';
                })
                ->addColumn('action', function ($department) {
                    if ($department->departmentHeads && $department->departmentHeads->count() === 0) {
                        $btn = '<a href="'.route('department.head', $department->id).'" class="btn btn-success btn-sm">Head</a>';
                    } else {
                        $btn = '<a href="'.route('department.viewHead', $department->id).'" class="btn btn-info btn-sm">View</a>';
                    }
                    $btn .= '<a href="'.route('department.edit', $department->id).'" class="btn btn-warning btn-sm">Edit</a>';
                    return $btn;
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        return view('admin.department.index');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $branches  =  Branch::where('status','1')->get();
        return view('admin.department.create',compact('branches'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|string|max:200',
            'code'              => 'required|string|max:200',
            'branch_id'         => 'nullable|numeric',
            'location'          => 'nullable|string|max:200',
            'establishedDate'   => 'required|date',           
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
        $branches    =  Branch::where('status','1')->get();
        $department  =  Department::find($id);
        return view('admin.department.edit',compact('department','branches'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $department     =   Department::find($id);
        $request->validate([
            'title'             => 'required|string|max:200',
            'code'              => 'required|string|max:200',
            'branch_id'         => 'nullable|numeric',
            'establishedDate'   => 'required|date',           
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
        $department      =  Department::find($id);
        $departmentHeads =  DB::table('employees')
                                ->join('employee_roles', 'employees.id', '=', 'employee_roles.employee_id')
                                ->join('roles', 'employee_roles.role_id', '=', 'roles.id')
                                ->where('roles.slug', 'department_head')
                                ->select('employees.*', 'roles.title as role_name', 'roles.slug as role_slug')
                                ->get(); 
                               
        return view('admin.department.assign-head',compact('department','departmentHeads'));
    }
   
    public function storeAssignedHead(Request $request, $id)
    {
        $request->validate([
            'departmentHead' => 'required|exists:employees,id',
            'fromDate'       => 'nullable|date',
            'toDate'         => 'nullable|date|after_or_equal:fromDate',
        ]);

        $department = Department::findOrFail($id);
        $employee   = Employee::findOrFail($request->departmentHead);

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
            $head->status        = 'ongoing';
            $head->save();

            DB::commit();
            Alert::success('Success', 'Assigned Successfully');
            return redirect('admin/department');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Error', 'Something went wrong: ' . $e->getMessage());
            return redirect()->back();
        }
    }
    public function viewDetails($id)
    {
        $department   =   Department::find($id); 
        if(DepartmentDetail::where('department_id',$department->id)->exists())
        {
            $deptDetail   =   DepartmentDetail::where('department_id',$department->id)->first();
       
        }
        else{
            $deptDetail = null; 
        }
        $hod          =   DepartmentHead::where('department_id',$department->id)->where('status',"ongoing")->first(); 
      
        return view('admin.department.view-department-details',compact('department','hod','deptDetail'));
   
        
    }
    public function storeDetails(Request $request,$id)
    {
        $department  =  Department::find($id);
       
        $request->validate([
            'address'    => 'required|max:2000',
            'phone'      => 'required|digits_between:9,13', 
            'vision'     => 'nullable|max:5000',
            'mission'    => 'nullable|max:5000',
            'longGoals'  => 'nullable|max:5000',
            'shortGoals' => 'nullable|max:5000',
            'cos' => 'nullable|mimes:doc,pdf,docx,jpeg,png,jpg,xls,xlsx|max:2048',
        ]);
       
        $detail     =   new DepartmentDetail;
        $detail->department_id  =   $department->id;
        $detail->address        =   $request->address;
        $detail->phone          =   $request->phone;
        $detail->vision         =   $request->vision;
        $detail->mission        =   $request->mission;
        $detail->shortGoals     =   $request->shortGoals;
        $detail->longGoals      =   $request->longGoals;
        $detail->cos            =   0;
        $detail->save();
        if ($request->hasFile('cos')) 
        {
            $image           =    $request->file('cos');
            $imagename1      =    'departmentCos_'.$detail->id.'_image.'.$image->getClientOriginalExtension();
            $destinationpath =    public_path('/departmentCos/');
            $image->move($destinationpath,$imagename1);
            $detail->cos   =    "/departmentCos/".$imagename1;
            $detail->save();
        }
        Alert::success('Success', 'Updated Successfully');
        return back();

    }
    public function viewEmployees($id)
    {
        $employees =  Employee::where('department_id',$id)->get();
        dd($employees);
    } 

}
