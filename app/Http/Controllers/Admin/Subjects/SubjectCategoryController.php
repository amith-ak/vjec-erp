<?php

namespace App\Http\Controllers\Admin\Subjects;

use App\Http\Controllers\Controller;
use App\Models\SubjectCategory;
use Illuminate\Http\Request;

class SubjectCategoryController extends Controller
{
    public function index()
    {
        $subjectCategories = SubjectCategory::orderBy('id', 'asc')->get();
        return view('admin.subjects.subject-categories.index', compact('subjectCategories'));
    }

    public function create()
    {
        return view('admin.subjects.subject-categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        SubjectCategory::create([
            'title' => $request->title,
            'status' => 1
        ]);

        return redirect()->route('admin.subject-categories.index')
            ->with('success', 'Subject Category Created Successfully');
    }

    public function edit(SubjectCategory $subjectCategory)
    {
        return view('admin.subjects.subject-categories.edit', compact('subjectCategory'));
    }

    public function update(Request $request, SubjectCategory $subjectCategory)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|boolean',
        ]);

        $subjectCategory->update([
            'title' => $request->title,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.subject-categories.index')
            ->with('success', 'Subject Category Updated Successfully');
    }

    public function destroy(SubjectCategory $subjectCategory)
    {
        $subjectCategory->delete();

        return redirect()->route('admin.subject-categories.index')
            ->with('success', 'Subject Category Deleted Successfully');
    }
}