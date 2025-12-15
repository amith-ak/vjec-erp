<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\State;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class StateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function Index(Request $request)
    {
        if ($request->ajax()) {
            $states = State::with('viewCountry')->get(); // Ensure you're eager loading the relationship
    
            return DataTables::of($states)
                ->addIndexColumn()
                ->addColumn('country', function ($state) {
                    return $state->viewCountry->title ?? 'N/A'; // Access the branch name here
                })
                ->addColumn('title', function ($state) {
                    return $state->title; // Ensure you return the title field
                })
                ->addColumn('code', function ($state) {
                    return $state->code; // Ensure you return the code field
                })
                
                ->addColumn('status', function($state) {
                    // Add conditional classes based on the status value
                    if ($state->status == 1) {
                        return '<a href="'.route('state.toggle', $state->id).'"><span class="badge bg-success">Active</span></a>'; // Green for active
                    } else {
                        return '<a href="'.route('state.toggle', $state->id).'"><span class="badge bg-danger">Inactive</span></a>'; // Red for inactive
                    }
                })
                ->addColumn('action', function ($state) {
                    return '<a href="'.route('state.edit', $state->id).'" class="editBranch btn btn-primary btn-sm">Edit</a>';
                })
                ->rawColumns(['status','action'])
                ->make(true);
        }
    
        return view('admin.state.index');
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {    
      $countries  =  Country::where('status','1')->get();
      return view('admin.state.create',compact('countries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|string|max:200|unique:allied_branches',
            'code'              => 'required|string|max:200|unique:allied_branches',
            'country_id'         => 'nullable|numeric',                  
        ]);
        $requests = [
            'title'            =>  $request->title,
            'code'             =>  $request->code,    
            'country_id'       =>  $request->country_id,  
            'status'           =>  1,           
        ];
        State::create($requests);
        Alert::success('Success', 'Updated Successfully');
        return redirect('admin/state');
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
        $countries  =  Country::where('status','1')->get();
        $state      =  State::find($id);
        return view('admin.state.edit',compact('state','countries'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $state     =   State::find($id);
       
        $request->validate([
            'title'             => 'required|string|max:200',
            'code'              => 'required|string|max:200',
            'country_id'        => 'nullable|numeric',
                      
        ]);
        $requests = [
            'title'            =>  $request->title,
            'code'             =>  $request->code,    
            'country_id'       =>  $request->country_id, 
            'status'           =>  1,           
        ];
        $state->fill($requests)->save();
        Alert::success('Success', 'Updated Successfully');    
        return redirect('admin/state');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
