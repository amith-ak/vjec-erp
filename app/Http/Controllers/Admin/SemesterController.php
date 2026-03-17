<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
            'title' => [
                'required',
                'string',
                'max:255',
                'regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/'
            ],
            'code' => [
                'required',
                'string',
                'max:50',
                'regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/',
                'unique:semesters,code'
            ],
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
            'title' => [
                'required',
                'string',
                'max:255',
                'regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/'
            ],
            'code' => [
                'required',
                'string',
                'max:50',
                'regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/',
            ],
        ]);
        $semester->update($request->all());
        Alert::success('Success', 'Semester updated successfully');
        return redirect('admin/semesters');
    }
    public function destroy(Semester $semester)
    {
        // Check if this semester is used in any batch_branch_semesters
        $isUsed = DB::table('batch_branch_semesters')
            ->where('semester_id', $semester->id)
            ->exists();

        if ($isUsed) {
            Alert::error('Error', 'Cannot delete this semester. It is assigned to one or more branches.');
            return redirect('admin/semesters');
        }

        // Safe to delete
        $semester->delete();

        Alert::success('Success', 'Semester deleted successfully');
        return redirect('admin/semesters');
    }
}