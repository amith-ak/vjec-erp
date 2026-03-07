<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BatchBranch;
use App\Models\Branch;
use App\Models\Degree;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class BranchController extends Controller
{
    
    public function index()
    {
        $branches = Branch::with('degree')->get();
        $degrees = Degree::where('status', 1)->get();
        return view('admin.branch.index', compact('branches','degrees'));
    }

  

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $degrees = Degree::all();
        return view('admin.branch.create',compact('degrees')); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'degree_id'        => 'required|exists:degrees,id',
            'title'             => 'required|string|max:200|unique:branches',
            'code'              => 'required|string|max:200|unique:branches',
            'establishedDate'   => 'required|date',           
        ]);
        $requests = [
            'degree_id'        =>  $request->degree_id,
            'title'            =>  $request->title,
            'code'             =>  $request->code,       
            'establishedDate'  =>  $request->establishedDate,
            'status'           =>  1,           
        ];
        Branch::create($requests);
        Alert::success('Success', 'Branch created successfully');
        return redirect('admin/branches');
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
       $degrees = Degree::all();
       return view('admin.branch.edit',compact('branch','degrees'));
    }

    /**
     * Update the specified resource in storage.
     */
    
    public function update(Request $request, string $id)
    {
        $branch     =   Branch::find($id);
        $request->validate([
            'degree_id'         => 'required|exists:degrees,id',
            'title'             => 'required|string|max:200',
            'code'              => 'required|string|max:200',
            'establishedDate'   => 'required|date',           
        ]);
        $requests = [
            'degree_id'        =>  $request->degree_id,
            'title'            =>  $request->title,
            'code'             =>  $request->code,       
            'establishedDate'  =>  $request->establishedDate,
            'status'           =>  1,           
        ];
        $branch->update($requests);
        Alert::success('Success', 'Updated Successfully');
        return redirect('admin/branches');
    }
      public function toggleStatus(Request $request)
        {
            $request->validate([
                'id' => 'required|exists:branches,id',
                'status' => 'required|boolean',
            ]);

            $branch = Branch::findOrFail($request->id);
            $branch->status = $request->status;
            $branch->save();

            return response()->json(['success' => true]);
        }
  
    public function destroy($id)
    {
        $branch = Branch::findOrFail($id);

        // Check if any active batch is using this branch
        $hasActiveBatches = BatchBranch::where('branch_id', $branch->id)
            ->whereHas('academicBatch', function($query) {
                $query->where('status', 1); // assuming 'status' marks active/inactive batch
            })
            ->exists();

        if ($hasActiveBatches) {
            Alert::error('Error', 'Cannot delete this branch. Active batches exist.');
            return redirect('admin/branches');
        }

        // Safe to delete
        $branch->delete();

        Alert::success('Success', 'Branch deleted successfully');
        return redirect('admin/branches');
    }



}