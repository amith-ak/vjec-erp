<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Qualification;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class QualificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function Index(Request $request)
    {
        if ($request->ajax()) {
            $qualifications = Qualification ::all();
            $modelname = 'Qualification';
            
            return DataTables::of($qualifications)
                ->addIndexColumn()
                ->addColumn('title', function ($qualification) {
                    return $qualification->title;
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
                    $btn = '<a href="'.route('employees.edit', $employee->id).'" class="editBranch btn btn-primary btn-sm">Edit</a>';
                    $btn .= '<a href="'.route('employees.show', $employee->id).'" class="btn btn-primary btn-sm">View</a>';
                    return $btn;
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        } else {
            $qualifications = Qualification::all();
        }
        
        return view('admin.qualifications.index', compact('qualifications'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.qualifications.create');
  
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{

    $request->validate([
        'title'             => 'required|string|max:200|unique:branches',
                
    ]);
    $requests = [
        'title'            =>  $request->title,           
        'status'           =>  1,   
    ];
    Qualification::create($requests);
    Alert::success('Success', 'Updated Successfully');
    return redirect()->route('qualifications.index');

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
