<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Degree;
use App\Models\Qualification;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class DegreeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function Index(Request $request)
    {
        if ($request->ajax()) {
            $degrees = Degree::with('viewQualification')->get(); // Ensure you're eager loading the relationship
            $modelname = 'Degree';
            return DataTables::of($degrees)
                ->addIndexColumn()
               
                ->addColumn('title', function ($degree) {
                    return $degree->title; // Ensure you return the title field
                })
                ->addColumn('qualification', function ($degree) {
                    return $degree->viewQualification->title ?? 'N/A'; // Access the branch name here
                })
                ->addColumn('duration', function ($degree) {
                    return $degree->duration; // Ensure you return the code field
                })
               
                ->addColumn('status', function($row) use ($modelname) {
                    $checked    = $row->status == 1 ? 'checked' : '';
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
                ->addColumn('action', function ($degree) {
                    $btn = '<a href="'.route('degree.edit', $degree->id).'" class="editBranch btn btn-primary btn-sm">Edit</a>';
                    $btn .= '<a href="'.route('degree.show', $degree->id).'" class="btn btn-primary btn-sm">View</a>';
                    return $btn;
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }    
        return view('admin.degree.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $qualifications  = Qualification::where('status',1)->get();
        return view('admin.degree.create',compact('qualifications'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'qualification_id' => 'required|exists:qualifications,id',
            'title'            => 'required|string|max:200|unique:degrees',
            'duration'         => 'nullable|string|max:200',
        ]);

        Degree::create([
            'qualification_id' => $request->qualification_id,
            'title'            => $request->title,
            'duration'         => $request->duration,
            'status'           => 1,
        ]);

        Alert::success('Success', 'Created successfully');
        return redirect()->route('degree.index');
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
        $degree          =  Degree::find($id);
        $qualifications  =  Qualification::where('status',1)->get();
        return view('admin.degree.edit',compact('degree','qualifications'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $degree          =  Degree::find($id);
        $request->validate([
            'qualification_id' => 'required|exists:qualifications,id',
            'title'            => 'required|string|max:200|unique:degrees',
            'duration'         => 'nullable|string|max:200',
        ]);
        $degree->update([
            'qualification_id' => $request->qualification_id,
            'title'            => $request->title,
            'duration'         => $request->duration,
           
        ]);
        Alert::success('Success', 'Updated successfully');
        return redirect()->route('degree.index');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
