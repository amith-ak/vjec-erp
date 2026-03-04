<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DegreeSemester;
use App\Models\Degree;
use App\Models\Semester;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use RealRashid\SweetAlert\Facades\Alert;

class DegreeSemesterController extends Controller
{


    public function index(Request $request)
    {
        $degreeSemesters = DegreeSemester::with(['degree', 'semester'])->get();
        $degrees   = Degree::where('status', 1)->get();
        $semesters = Semester::all();
        return view('admin.degreeSemesters.index', compact('degreeSemesters','degrees','semesters'));
    }

 
    public function create()
    {
        $degrees   = Degree::where('status', 1)->get();
        $semesters = Semester::all();

        return view('admin.degreeSemesters.create', compact('degrees', 'semesters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'degree_id'   => 'required|exists:degrees,id',
            'semester_id' => 'required|exists:semesters,id',
        ]);

        DegreeSemester::create([
            'degree_id'   => $request->degree_id,
            'semester_id' => $request->semester_id,
            'status'      => 1,
        ]);

    
        Alert::success('Success', 'Degree Semester created successfully');
        return redirect('admin/degree-semesters');
    }

    public function edit($id)
    {
        $degreeSemester = DegreeSemester::findOrFail($id);
        $degrees   = Degree::where('status', 1)->get();
        $semesters = Semester::all();

        return view('admin.degreeSemesters.edit', compact(
            'degreeSemester',
            'degrees',
            'semesters'
        ));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'degree_id'   => 'required|exists:degrees,id',
            'semester_id' => 'required|exists:semesters,id',
        ]);

        $degreeSemester = DegreeSemester::findOrFail($id);

        $degreeSemester->update([
            'degree_id'   => $request->degree_id,
            'semester_id' => $request->semester_id,
        ]);

        Alert::success('Success', 'Degree Semester updated successfully');
        return redirect('admin/degree-semesters');
    }

    /**
     * Remove the specified degree semester
     */
    public function destroy($id)
    {
        DegreeSemester::findOrFail($id)->delete();


        Alert::success('Success', 'Degree Semester deleted successfully');
        return redirect('admin/degree-semesters');
    }
    public function toggleStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:degree_semesters,id',
            'status' => 'required|boolean',
        ]);

        $ds = DegreeSemester::findOrFail($request->id);
        $ds->status = $request->status;
        $ds->save();

        return response()->json(['success' => true]);
    }
}