<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlliedBranch;
use App\Models\Branch;
use Illuminate\Http\Request;

use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class AlliedBranchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function Index(Request $request)
    {
        if ($request->ajax()) {
            $branches = AlliedBranch::with('viewBranch')->get(); // Ensure you're eager loading the relationship
   
            return DataTables::of($branches)
                ->addIndexColumn()
                ->addColumn('branch', function ($branch) {
                    return $branch->viewBranch->title ?? 'N/A'; // Access the branch name here
                })
                ->addColumn('title', function ($branch) {
                    return $branch->title; // Ensure you return the title field
                })
                ->addColumn('code', function ($branch) {
                    return $branch->code; // Ensure you return the code field
                })
                ->addColumn('establishedDate', function ($branch) {
                    return $branch->establishedDate; // Ensure you return the established date
                })
                ->addColumn('status', function($branch) {
                    // Add conditional classes based on the status value
                    if ($branch->status == 1) {
                        return '<a href="'.route('branches.toggle', $branch->id).'"><span class="badge bg-success">Active</span></a>'; // Green for active
                    } else {
                        return '<a href="'.route('branches.toggle', $branch->id).'"><span class="badge bg-danger">Inactive</span></a>'; // Red for inactive
                    }
                })
                ->addColumn('action', function ($branch) {
                    return '<a href="'.route('allied-branches.edit', $branch->id).'" class="editBranch btn btn-primary btn-sm">Edit</a>';
                })
                ->rawColumns(['status','action'])
                ->make(true);
        }
    
        return view('admin.alliedBranch.index');
    }
    
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       $branches  =  Branch::where('status','1')->get();
       return view('admin.alliedBranch.create',compact('branches'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|string|max:200|unique:allied_branches',
            'code'              => 'required|string|max:200|unique:allied_branches',
            'branch_id'         => 'nullable|numeric',
            'establishedDate'   => 'required|date',           
        ]);
        $requests = [
            'title'            =>  $request->title,
            'code'             =>  $request->code,    
            'branch_id'        =>  $request->branch_id,   
            'establishedDate'  =>  $request->establishedDate,
            'status'           =>  1,           
        ];
        AlliedBranch::create($requests);
        Alert::success('Success', 'Updated Successfully');
        return redirect('admin/allied-branches');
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
        $branches  =  Branch::where('status','1')->get();
        $allied    =  AlliedBranch::find($id);
        return view('admin.alliedBranch.edit',compact('branches','allied'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $allied     =   AlliedBranch::find($id);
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
            'status'           =>  1,           
        ];
        $allied->fill($requests)->save();
        Alert::success('Success', 'Updated Successfully');    
        return redirect('admin/allied-branches');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
