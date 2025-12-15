<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmploymentStatus;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class EmploymentController extends Controller
{
    public function Index(Request $request)
    {
        if ($request->ajax()) {
            $employments = EmploymentStatus::all(); // Ensure you're eager loading the relationship
    
            return DataTables::of($employments)
                ->addIndexColumn()
              
                ->addColumn('title', function ($employment) {
                    return $employment->title; // Ensure you return the title field
                })
               
               
                ->addColumn('status', function($employment) {
                    // Add conditional classes based on the status value
                    if ($employment->status == 1) {
                        return '<a href="'.route('employment.toggle', $employment->id).'"><span class="badge bg-success">Active</span></a>'; // Green for active
                    } else {
                        return '<a href="'.route('employment.toggle', $employment->id).'"><span class="badge bg-danger">Inactive</span></a>'; // Red for inactive
                    }
                })
                ->addColumn('action', function ($employment) {
                    return '<a href="'.route('employment.edit', $employment->id).'" class="editBranch btn btn-primary btn-sm">Edit</a>';
                })
                ->rawColumns(['status','action'])
                ->make(true);
        }
    
        return view('admin.employment.index');
    }
    public function create()
    {
        return view('admin.employment.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|string|max:200|unique:branches',
                    
        ]);
        $requests = [
            'title'            =>  $request->title,           
            'status'           =>  1,           
        ];
        EmploymentStatus::create($requests);
        Alert::success('Success', 'Updated Successfully');
        return redirect('admin/employment-status'); 
    }
    public function edit($id)
    {
        $employment  = EmploymentStatus::findorfail($id);
      
        return view('admin.employment.edit',compact('employment'));
    }
    public function update(Request $request, string $id)
    {
        $employment     =   EmploymentStatus::find($id);
      
        $request->validate([
            'title'             => 'required|string|max:200',                   
        ]);
        $requests = [
            'title'            =>  $request->title,          
                    
        ];
        $employment->fill($requests)->save();
        Alert::success('Success', 'Updated Successfully');   
        return redirect('admin/employment-status');
    }
}
