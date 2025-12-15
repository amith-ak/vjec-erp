<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Designation;
use App\Models\EmployeeType;
use App\Models\Grade;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class DesignationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function Index(Request $request)
    {
        if ($request->ajax()) {
            $designations = Designation::with('viewEmployeeType','viewGrade')->get(); // Ensure you're eager loading the relationship
    
            return DataTables::of($designations)
                ->addIndexColumn()
                ->addColumn('title', function ($designation) {
                    return $designation->title; // Ensure you return the title field
                })
             
                ->addColumn('employeeType_id', function ($designation) {
                    return $designation->viewEmployeeType->title ?? 'N/A'; // Access the branch name here
                })
                ->addColumn('grade_id', function ($designation) {
                    return $designation->viewGrade->grade_name ?? 'N/A'; // Access the branch name here
                })
                ->addColumn('experience', function ($designation) {
                    return $designation->experience_required; // Ensure you return the code field
                })
                ->addColumn('description', function ($designation) {
                    return $designation->description; // Ensure you return the code field
                })          
                ->addColumn('status', function($designation) {
                    // Add conditional classes based on the status value
                    if ($designation->status == 1) {
                        return '<a href="'.route('designations.toggle', $designation->id).'"><span class="badge bg-success">Active</span></a>'; // Green for active
                    } else {
                        return '<a href="'.route('designations.toggle', $designation->id).'"><span class="badge bg-danger">Inactive</span></a>'; // Red for inactive
                    }
                })
                ->addColumn('action', function ($branch) {
                    return '<a href="'.route('designation.edit', $branch->id).'" class="editBranch btn btn-primary btn-sm">Edit</a>';
                })
                ->rawColumns(['status','action'])
                ->make(true);
        }
    
        return view('admin.designation.index');
    }
  
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $grades     =   Grade::where('status',1)->get();
        $empTypes   =   EmployeeType::where('status',1)->get();       

        return view('admin.designation.create',compact('grades','empTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    
        $request->validate([
            'title'                 => 'required|string|max:200|unique:designations',   
            'experience_required'   => 'nullable|numeric|',   
            'grade'                 => 'required|numeric',   
            'empType'               => 'required|numeric',            
            'description'           => 'nullable|string|max:2000',           
        ]);
        $requests = [
            'title'                 =>  $request->title,
            'experience_required'   =>  $request->experience_required,
            'grade_id'              =>  $request->grade,
            'employeeType_id'       =>  $request->empType,
            'description'           =>  $request->description, 
            'status'                =>  1,           
        ];
        Designation::create($requests);
        Alert::success('Success', 'Updated Successfully');
        return redirect('admin/designation');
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
       $designation  =  Designation::findorfail($id);
       return view('admin.designation.edit',compact('designation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $desigantion     =   Designation::find($id);
        $request->validate([
            'title'             => 'required|string|max:200',
            'description'       => 'nullable|string|max:2000',
                     
        ]);
        $requests = [
            'title'            =>  $request->title,
            'description'      =>  $request->description,
        ];
        $desigantion->fill($requests)->save();
        Alert::success('Success', 'Updated Successfully');    
        return redirect('admin/designation');
    }
    public function toggle(string $id)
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
