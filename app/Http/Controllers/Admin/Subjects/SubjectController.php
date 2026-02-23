<?php

namespace App\Http\Controllers\Admin\Subjects;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\Scheme;
use App\Models\SubjectType;
use App\Models\SubjectCategory;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Storage;

class SubjectController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Index (Server-side DataTable)
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $subjects = Subject::with(['scheme', 'subjectType', 'subjectCategory']);

            return DataTables::of($subjects)
                ->addIndexColumn()

                ->addColumn('scheme', fn($row) => $row->scheme->title ?? 'N/A')

                ->addColumn('type', fn($row) => $row->subjectType->title ?? 'N/A')

                ->addColumn('category', fn($row) => $row->subjectCategory->title ?? 'N/A')

                ->addColumn('status_toggle', function ($row) {

                    $checked = $row->status ? 'checked' : '';
                    $text    = $row->status ? 'Active' : 'Inactive';
                    $color   = $row->status ? 'text-success' : 'text-warning';

                    return '
                        <label class="switch switch-success gap-2 mb-0">
                            <input type="checkbox" class="switch-input subject-toggle"
                                data-id="'.$row->id.'"
                                data-target="status-'.$row->id.'"
                                '.$checked.'>

                            <span class="switch-toggle-slider">
                                <span class="switch-on"></span>
                                <span class="switch-off"></span>
                            </span>

                            <span id="status-'.$row->id.'" 
                                class="switch-label '.$color.'">
                                '.$text.'
                            </span>
                        </label>';
                })

                ->addColumn('action', function ($row) {
                    return '
                        <a href="'.route('subjects.edit',$row->id).'"
                            class="btn btn-sm btn-primary">Edit</a>

                        <form action="'.route('subjects.destroy',$row->id).'"
                            method="POST" style="display:inline;">
                            '.csrf_field().'
                            '.method_field('DELETE').'
                            <button class="btn btn-sm btn-danger"
                                onclick="return confirm(\'Delete this subject?\')">
                                Delete
                            </button>
                        </form>';
                })

                ->rawColumns(['status_toggle','action'])
                ->make(true);
        }

        return view('admin.subjects.subjects.index');
    }

    /*
    |--------------------------------------------------------------------------
    | Create
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('admin.subjects.subjects.create', [
            'schemes'     => Scheme::all(),
            'types'       => SubjectType::all(),
            'categories'  => SubjectCategory::all(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Store
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'code'  => 'required|unique:subjects,code',
            'title' => 'required|string|max:255',
            'syllabus' => 'nullable|mimes:pdf|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('syllabus')) {
            $data['syllabus'] = $request->file('syllabus')
                ->store('subjects/syllabus', 'public');
        }

        Subject::create($data);

        Alert::success('Success', 'Subject created successfully');
        return redirect()->route('subjects.index');
    }

    /*
    |--------------------------------------------------------------------------
    | Edit
    |--------------------------------------------------------------------------
    */
    public function edit(Subject $subject)
    {
        return view('admin.subjects.subjects.edit', [
            'subject'     => $subject,
            'schemes'     => Scheme::all(),
            'types'       => SubjectType::all(),
            'categories'  => SubjectCategory::all(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Update
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, Subject $subject)
    {
        $request->validate([
            'code'  => 'required|unique:subjects,code,'.$subject->id,
            'title' => 'required|string|max:255',
            'syllabus' => 'nullable|mimes:pdf|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('syllabus')) {

            if ($subject->syllabus) {
                Storage::disk('public')->delete($subject->syllabus);
            }

            $data['syllabus'] = $request->file('syllabus')
                ->store('subjects/syllabus', 'public');
        }

        $subject->update($data);

        Alert::success('Success', 'Subject updated successfully');
        return redirect()->route('subjects.index');
    }

    /*
    |--------------------------------------------------------------------------
    | Destroy
    |--------------------------------------------------------------------------
    */
    public function destroy(Subject $subject)
    {
        if ($subject->syllabus) {
            Storage::disk('public')->delete($subject->syllabus);
        }

        $subject->delete();

        Alert::success('Success', 'Subject deleted successfully');
        return redirect()->route('subjects.index');
    }

    /*
    |--------------------------------------------------------------------------
    | Toggle Status (AJAX)
    |--------------------------------------------------------------------------
    */
    public function toggleStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:subjects,id',
            'status' => 'required|boolean',
        ]);

        $subject = Subject::findOrFail($request->id);
        $subject->status = $request->status;
        $subject->save();

        return response()->json(['success' => true]);
    }
}