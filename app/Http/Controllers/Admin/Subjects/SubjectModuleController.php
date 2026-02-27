<?php

namespace App\Http\Controllers\Admin\Subjects;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\SubjectModule;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SubjectModuleController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Index
    |--------------------------------------------------------------------------
    */
    public function index(Request $request, Subject $subject)
    {
        if ($request->ajax()) {

            $modules = $subject->modules()->orderBy('module_no', 'asc');

            return DataTables::of($modules)
                ->addIndexColumn()

                ->addColumn('status_badge', function ($row) {
                    return $row->status
                        ? '<span class="badge bg-label-success">Active</span>'
                        : '<span class="badge bg-label-warning">Inactive</span>';
                })

                ->addColumn('action', function ($row) use ($subject) {
                    return '
                        <a href="'.route('subject-modules.edit', [$subject->id, $row->id]).'"
                            class="btn btn-sm btn-primary me-1">
                            Edit
                        </a>

                        <form action="'.route('subject-modules.destroy', [$subject->id, $row->id]).'"
                            method="POST"
                            class="delete-form"
                            style="display:inline;">
                            '.csrf_field().'
                            '.method_field('DELETE').'
                            <button type="button"
                                class="btn btn-sm btn-danger btn-delete"
                                data-id="'.$row->id.'">
                                Delete
                            </button>
                        </form>';
                })

                ->rawColumns(['status_badge','action'])
                ->make(true);
        }

        return view('admin.subjects.modules.index', compact('subject'));
    }

    /*
    |--------------------------------------------------------------------------
    | Create
    |--------------------------------------------------------------------------
    */
    public function create(Subject $subject)
    {
        return view('admin.subjects.modules.create', compact('subject'));
    }

    /*
    |--------------------------------------------------------------------------
    | Store
    |--------------------------------------------------------------------------
    */
    public function store(Request $request, Subject $subject)
    {
        $request->validate([
            'module_no' => 'required|integer|min:1',
            'title'     => 'required|string|max:255',
        ]);

        $subject->modules()->create([
            'module_no' => $request->module_no,
            'title'     => $request->title,
            'status'    => 1,
        ]);

        return redirect()
            ->route('subject-modules.index', $subject->id)
            ->with('success', 'Module created successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Edit
    |--------------------------------------------------------------------------
    */
    public function edit(Subject $subject, SubjectModule $module)
    {
        return view('admin.subjects.modules.edit',
            compact('subject','module'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update
    |--------------------------------------------------------------------------
    */
    public function update(Request $request,
        Subject $subject,
        SubjectModule $module)
    {
        $request->validate([
            'module_no' => 'required|integer|min:1',
            'title'     => 'required|string|max:255',
        ]);

        $module->update($request->only('module_no','title','status'));

        return redirect()
            ->route('subject-modules.index', $subject->id)
            ->with('success', 'Module updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Destroy
    |--------------------------------------------------------------------------
    */
    public function destroy(Subject $subject, SubjectModule $module)
    {
        $module->delete();

        return redirect()
            ->route('subject-modules.index', $subject->id)
            ->with('success', 'Module deleted successfully.');
    }
}