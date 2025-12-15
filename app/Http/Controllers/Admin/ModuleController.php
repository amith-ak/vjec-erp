<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class ModuleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $modelname = 'Module';
        if ($request->ajax()) {
            $roles = Module::all();
    
            return DataTables::of($roles)
                ->addIndexColumn()
                ->addColumn('title', function ($role) {
                    return $role->title; // Display title
                })
                ->addColumn('slug', function ($role) {
                    return $role->slug; // Display title
                })
                ->addColumn('status', function($row) use ($modelname) {
                    $checked    =    $row->status == 1 ? 'checked' : '';
                    $statusText =    $row->status == 1 ? 'Active' : 'Inactive';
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
                ->addColumn('action', function ($role) {
                    $editRoute = route('modules.edit', $role->id); // Adjust to 'policy-type' if that's your resource name
                    return "<a href='{$editRoute}' class='editBranch btn btn-primary btn-sm'>Edit</a>";
                })
                ->rawColumns(['status', 'action']) // Allow HTML for status and action columns
                ->make(true);
        }
    
        return view('admin.module.index');
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.module.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|string|max:200|unique:branches',
            'slug'              => 'required|string|max:200',                
        ]);
        $requests = [
            'title'            =>  $request->title,   
            'slug'             =>  $request->slug,       
            'status'           =>  1,   
        ];
        Module::create($requests);
        Alert::success('Success', 'Updated Successfully');
        return redirect()->route('modules.index');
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
       $module  = Module::find($id);
       return view('admin.module.edit',compact('module'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
    
        $request->validate([
            'title' => 'required|string|max:200|unique:roles,title,' . $id, // Ensure unique title, excluding current policy type
        ]);
    
        $module = Module::findOrFail($id);  
        $module->update([
            'title'  => $request->title,
            'slug'   => $request->slug,
            'status' => $request->status ?? $module->status, // Keep current status if not provided
        ]);
    
        Alert::success('Success', 'Updated successfully');
    
        return redirect()->route('modules.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
