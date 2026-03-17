<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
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
    $degrees = Degree::with('qualification')->get();   
    $qualifications  = Qualification::where('status',1)->get();
    return view('admin.degree.index',compact('degrees','qualifications'));
    }

  
    public function toggleStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:degrees,id',
            'status' => 'required|boolean'
        ]);

        Degree::where('id', $request->id)
            ->update(['status' => $request->status]);

        return response()->json(['success' => true]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $request->validate([
            'qualification_id' => 'required|exists:qualifications,id',
            'title'            => 'required|string|max:200|regex:/^[A-Za-z\s]+$/|unique:degrees,title',
            'duration'         => 'nullable|integer|min:1|max:5',
            'degree_type_flag' => 'required|in:0,1',
        ]);

        Degree::create([
            'qualification_id' => $request->qualification_id,
            'title'            => $request->title,
            'duration'         => $request->duration,
            'status'           => 1,
            'degree_type_flag' => $request->degree_type_flag, // 1 = Branches, 0 = Specializations

        ]);
        Alert::success('Success', 'Created successfully');
        return redirect()->route('degree.index');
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
            'title'            => 'required|string|max:200|regex:/^[A-Za-z\s]+$/|unique:degrees,title',
            'duration'         => 'nullable|integer|min:1|max:5',
            'degree_type_flag' => 'required|in:0,1',
        ]);
        $degree->update([
            'qualification_id' => $request->qualification_id,
            'title'            => $request->title,
            'duration'         => $request->duration,
            'degree_type_flag' => $request->degree_type_flag, // 1 = Branches, 0 = Specializations
           
        ]);
        Alert::success('Success', 'Updated successfully');
        return redirect()->route('degree.index');


    }

    /**
     * Remove the specified resource from storage.
     */
 public function destroy(string $id)
{
    $degree = Degree::find($id);

    if (!$degree) {
        Alert::error('Error', 'Degree not found');
        return redirect()->route('degree.index');
    }

    // Check if degree is used in any ACTIVE branches
    $hasActiveBranches = Branch::where('degree_id', $degree->id)
        ->where('status', 1)
        ->exists();

    if ($hasActiveBranches) {
        Alert::warning(
            'Action Blocked',
            'Cannot delete this degree. It is assigned to active branches.'
        );
        return redirect()->route('degree.index');
    }

    // Safe to delete
    $degree->delete();

    Alert::success('Success', 'Degree deleted successfully');
    return redirect()->route('degree.index');
}
}