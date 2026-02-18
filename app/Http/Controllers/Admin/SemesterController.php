<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class SemesterController extends Controller
{
    public function index()
    {
        $semesters = Semester::all();
        return view('admin.semesters.index', compact('semesters'));
    }

    public function create()
    {
        return view('admin.semesters.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'code'  => 'required|string|max:50|unique:semesters,code',
        ]);
        Semester::create($request->all());
        Alert::success('Success', 'Semester created successfully');
        return redirect('admin/semesters');
    }
    public function edit(Semester $semester)
    {
        return view('admin.semesters.edit', compact('semester'));
    }
    public function update(Request $request, Semester $semester)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'code'  => 'required|string|max:50|unique:semesters,code,' . $semester->id,
        ]);
        $semester->update($request->all());
        Alert::success('Success', 'Semester updated successfully');
        return redirect('admin/semesters');
    }
    public function destroy(Semester $semester)
    {
        $semester->delete();
        Alert::success('Success', 'Semester deleted successfully');
        return redirect('admin/semesters');
    }
}
