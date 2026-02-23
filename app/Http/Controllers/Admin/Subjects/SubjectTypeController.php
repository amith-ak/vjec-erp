<?php

namespace App\Http\Controllers\Admin\Subjects;

use App\Http\Controllers\Controller;
use App\Models\SubjectType;
use Illuminate\Http\Request;

class SubjectTypeController extends Controller
{
    public function index()
    {
        $subjectTypes = SubjectType::orderBy('id', 'asc')->get();
        return view('admin.subjects.subject-types.index', compact('subjectTypes'));
    }

    public function create()
    {
        return view('admin.subjects.subject-types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            
        ]);

        SubjectType::create($request->all());

        return redirect()->route('admin.subject-types.index')
            ->with('success', 'Subject Type Created Successfully');
    }

    public function edit(SubjectType $subjectType)
    {
        return view('admin.subjects.subject-types.edit', compact('subjectType'));
    }

    public function update(Request $request, SubjectType $subjectType)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|boolean'
        ]);

        $subjectType->update($request->all());

        return redirect()->route('admin.subject-types.index')
            ->with('success', 'Subject Type Updated Successfully');
    }

    public function destroy(SubjectType $subjectType)
    {
        $subjectType->delete();

        return redirect()->route('admin.subject-types.index')
            ->with('success', 'Subject Type Deleted Successfully');
    }
}