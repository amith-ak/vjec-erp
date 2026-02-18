<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class BranchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {           
        if ($request->ajax()) {
            $branches = Branch::all();
       
            return DataTables::of($branches)
                    ->addIndexColumn()
                    ->addColumn('status', function($row) {
                        // Add conditional classes based on the status value
                        if ($row->status == 1) {
                            return '<a href="'.route('branches.toggle', $row->id).'"><span class="badge bg-success">Active</span></a>'; // Green for active
                        } else {
                            return '<a href="'.route('branches.toggle', $row->id).'"><span class="badge bg-danger">Inactive</span></a>'; // Red for inactive
                        }
                    })
                    ->addColumn('action', function($row){                       
                           
                        return  '<a href="'.route('branches.edit', $row->id).'"  data-id="' . $row->id . '" data-original-title="Edit" class="btn btn-primary btn-sm">Edit</a>';
                              
                    })
                   
                    ->rawColumns(['status','action'])
                    ->make(true);
                }
                else
                {
                    $branches = Branch::all();
                }
        return view('admin.branch.index',compact('branches'));
    }
  

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.branch.create'); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|string|max:200|unique:branches',
            'code'              => 'required|string|max:200|unique:branches',
            'establishedDate'   => 'required|date',           
        ]);
        $requests = [
            'title'            =>  $request->title,
            'code'             =>  $request->code,       
            'establishedDate'  =>  $request->establishedDate,
            'status'           =>  1,           
        ];
        Branch::create($requests);
        return redirect()
            ->route('branches.index')
            ->with('success', 'Branch Created Successfully');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
      dd($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
       $branch  = Branch::findorFail($id);
       return view('admin.branch.edit',compact('branch'));
    }

    /**
     * Update the specified resource in storage.
     */
    
    public function update(Request $request, string $id)
    {
        $branch     =   Branch::find($id);
        $request->validate([
            'title'             => 'required|string|max:200',
            'code'              => 'required|string|max:200',
            'establishedDate'   => 'required|date',           
        ]);
        $requests = [
            'title'            =>  $request->title,
            'code'             =>  $request->code,       
            'establishedDate'  =>  $request->establishedDate,
            'status'           =>  1,           
        ];
        $branch->fill($requests)->save();
        toast('Updated Successfully','success');
       
        return redirect('admin/branches');
    }
    public function toggle($id)
    {
        $branch   =  Branch::find($id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
