<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class GradeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function indexOld(Request $request)
    {
        if ($request->ajax()) {
            $grades = Grade::all(); // Ensure you're eager loading the relationship
    
            return DataTables::of($grades)
                ->addIndexColumn()
              
                ->addColumn('title', function ($grade) {
                    return $grade->title; // Ensure you return the title field
                })
                ->addColumn('code', function ($grade) {
                    return $grade->code; // Ensure you return the title field
                })
                ->addColumn('salary_min', function ($grade) {
                    return $grade->salary_min; // Ensure you return the title field
                })
                ->addColumn('salary_max', function ($grade) {
                    return $grade->salary_max; // Ensure you return the title field
                })
               
                ->addColumn('bonusEligibility', function($grade) {
                    // Add conditional classes based on the status value
                    if ($grade->bonusEligibility == "YES") {
                        return '<span class="badge bg-success">YES</span>'; // Green for active
                    } else {
                        return '<span class="badge bg-danger">NO</span>'; // Red for inactive
                    }
                })
               
                ->addColumn('status', function($grade) {
                    // Add conditional classes based on the status value
                    if ($grade->status == 1) {
                        return '<a href="'.route('grades.toggle', $grade->id).'"><span class="badge bg-success">Active</span></a>'; // Green for active
                    } else {
                        return '<a href="'.route('grades.toggle', $grade->id).'"><span class="badge bg-danger">Inactive</span></a>'; // Red for inactive
                    }
                })
                ->addColumn('action', function ($grade) {
                    return '<a href="'.route('grades.edit', $grade->id).'" class="editBranch btn btn-primary btn-sm">Edit</a>';
                })
                ->rawColumns(['bonusEligibility','status','action'])
                ->make(true);
        }
    
        return view('admin.grade.index');
    }
    public function index(Request $request)
{
    if ($request->ajax()) {
        $grades = Grade::all(); // Or paginate if needed
        return DataTables::of($grades)
            ->addIndexColumn()
            ->addColumn('action', function($row) {
                return '<a href="'.route('grades.edit', $row->id).'" class="btn btn-primary btn-sm">Edit</a>';
            })
            ->addColumn('benefits', function($row) {
                // You can return the raw HTML or process it as needed
                return $row->benefits; // Assuming 'benefits' contains HTML
            })
            ->addColumn('bonusEligibility', function($grade) {
                // Add conditional classes based on the status value
                if ($grade->bonusEligibility == "YES") {
                    return '<span class="badge bg-success">YES</span>'; // Green for active
                } else {
                    return '<span class="badge bg-danger">NO</span>'; // Red for inactive
                }
            })
           
            ->addColumn('status', function($grade) {
                // Add conditional classes based on the status value
                if ($grade->status == 1) {
                    return '<a href="'.route('grades.toggle', $grade->id).'"><span class="badge bg-success">Active</span></a>'; // Green for active
                } else {
                    return '<a href="'.route('grades.toggle', $grade->id).'"><span class="badge bg-danger">Inactive</span></a>'; // Red for inactive
                }
            })
            ->addColumn('action', function ($grade) {
                return '<a href="'.route('grades.edit', $grade->id).'" class="editBranch btn btn-primary btn-sm">Edit</a>';
            })
            ->rawColumns(['bonusEligibility','status','action'])
            ->make(true);
    }
    return view('admin.grade.index');
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.grade.create'); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       
        $request->validate([
            'grade_name'        =>   'required|string|max:200|unique:grades', 
            'code'              =>   'required|string|max:200|unique:grades',   
            'salary_min'        =>   'required|string|max:200',   
            'salary_max'        =>   'required|string|max:200',   
            'bonusEligibility'  =>   'required|string|max:200',           
            'benefits'          =>   'nullable|string|max:2000',           
        ]);
        $requests = [
            'grade_name'        =>  $request->grade_name,
            'code'              =>  $request->code,
            'salary_min'        =>  $request->salary_min,
            'salary_max'        =>  $request->salary_max,
            'bonusEligibility'  =>  $request->bonusEligibility,
            'benefits'          =>  $request->benefits, 
            'status'            =>  1,           
        ];
        Grade::create($requests);
        Alert::success('Success', 'Updated Successfully');
        return redirect('admin/grades');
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
        $grade  =  Grade::findorfail($id);
        return view('admin.grade.edit',compact('grade'));  
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $grade  =  Grade::findorfail($id);
       
        $request->validate([
            'grade_name'        =>   'required|string|max:200', 
            'code'              =>   'required|string|max:200',   
            'salary_min'        =>   'required|string|max:200',   
            'salary_max'        =>   'required|string|max:200',   
            'bonusEligibility'  =>   'required|string|max:200',           
            'benefits'          =>   'nullable|string|max:2000',           
        ]);
        $requests = [
            'grade_name'        =>  $request->grade_name,
            'code'              =>  $request->code,
            'salary_min'        =>  $request->salary_min,
            'salary_max'        =>  $request->salary_max,
            'bonusEligibility'  =>  $request->bonusEligibility,
            'benefits'          =>  $request->benefits, 
                   
        ];
        $grade->fill($requests)->save();
        Alert::success('Success', 'Updated Successfully');    
        return redirect('admin/grades');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
