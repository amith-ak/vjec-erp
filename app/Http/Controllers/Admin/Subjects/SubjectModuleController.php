<?php

namespace App\Http\Controllers\Admin\Subjects;

use App\Http\Controllers\Controller;
// use App\Models\BloomLevel;
use App\Models\Subject;
use App\Models\SubjectModule;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Validation\Rule;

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

            $modules = $subject->modules()
                ->with('subModules')
                ->orderBy('module_no', 'asc');

            return DataTables::of($modules)
                ->addIndexColumn()

                ->addColumn('status_badge', function ($row) {
                    return $row->status
                        ? '<span class="badge bg-label-success">Active</span>'
                        : '<span class="badge bg-label-warning">Inactive</span>';
                })

                ->addColumn('submodules', function ($row) {

                    if ($row->subModules->isEmpty()) {
                        return '<div class="text-muted p-2">No Sub Modules</div>';
                    }

                    $html = '<div class="p-3">
                <table class="table table-sm table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="180">Sub Module</th>
                            <th>Title</th>
                        </tr>
                    </thead>
                    <tbody>';

                    foreach ($row->subModules as $sub) {
                        $html .= '<tr>
                    <td>' . $sub->sub_module_no . '</td>
                    <td>' . $sub->title . '</td>
                </tr>';
                    }

                    $html .= '</tbody></table></div>';

                    return $html;
                })

                ->addColumn('action', function ($row) use ($subject) {
                    return '
                        <a href="' . route('subject-modules.edit', [$subject->id, $row->id]) . '"
                            class="btn btn-sm btn-warning me-1"
                            style="min-width: 69px; text-align:center;">
                            Edit
                        </a>
                        <button class="btn btn-sm btn-primary assign-co-btn" 
                                    data-module-id="' . $row->id .'" 
                                    data-module-title="'. $row->title .'">
                                Assign CO
                        </button>
                        <form action="' . route('subject-modules.destroy', [$subject->id, $row->id]) . '"
                            method="POST"
                            class="delete-form"
                            style="display:inline;">
                            ' . csrf_field() . '
                            ' . method_field('DELETE') . '
                            <button type="button"
                                class="btn btn-sm btn-danger btn-delete delete-module"
                                data-id="' . $row->id . '">
                                Delete
                            </button>
                        </form>';
                })

                ->rawColumns(['status_badge', 'action', 'submodules'])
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
        // $bloom_levels  = BloomLevel::all();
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
            'module_no' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('subject_modules')
                    ->where(fn($q) => $q->where('subject_id', $subject->id))
            ],
            'title'     => 'required|string|max:255',
            'content'         => 'required|string',
            'resource'        => 'nullable|string',
            // 'bloom_level_id'  => 'required|exists:bloom_levels,id',
            'hours'           => 'required|numeric|min:1|max:100',
        ], [
            'module_no.unique' => 'This module number already exists for this subject.'
        ]);

        $module = $subject->modules()->create([
            'module_no' => $request->module_no,
            'title'     => $request->title,
            'status'    => 1,
            'content'   => $request->content,
            'resource'  => $request->resource,
            // 'bloom_level_id' => $request->bloom_level_id,
            'hours'     => $request->hours

        ]);

        if ($request->sub_module_no) {

            foreach ($request->sub_module_no as $index => $subModuleNo) {

                if (!$subModuleNo) continue;

                $module->subModules()->create([
                    'sub_module_no' => $subModuleNo,
                    'title' => $request->sub_module_title[$index],
                    'status' => 1,
                    'content'   => $request->content,
                    'resource'  => $request->resource,
                    // 'bloom_level_id' => $request->bloom_level_id,
                    'hours'     => $request->hours
                ]);
            }
        }

        return redirect()
            ->route('subject.byCode', $subject->code)
            ->with('success', 'Module created successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Edit
    |--------------------------------------------------------------------------
    */
    public function edit(Subject $subject, SubjectModule $module)
    {
        $module->load('subModules');
        // $bloom_levels  = BloomLevel::all();
        return view(
            'admin.subjects.modules.edit',
            compact('subject', 'module')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, Subject $subject, SubjectModule $module)
    {
        $request->validate([
            'module_no' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('subject_modules')
                    ->where(fn ($q) => $q->where('subject_id', $subject->id))
                    ->ignore($module->id)
            ], 
            'title'     => 'required|string|max:255',
            'content'         => 'required|string',
            'resource'        => 'nullable|string',
            // 'bloom_level_id'  => 'required|exists:bloom_levels,id',
            'hours'           => 'required|numeric|min:1|max:100',
        ], [
            'module_no.unique' => 'This module number already exists for this subject.'
        ]);

        $module->update($request->only('module_no', 'title', 'status', 'content', 'resource', 'hours'));
        $existingIds = [];

        if ($request->sub_module_no) {

            foreach ($request->sub_module_no as $index => $no) {

                if (!$no) continue;

                $id = $request->sub_module_id[$index] ?? null;

                if ($id) {

                    $sub = $module->subModules()->find($id);

                    if ($sub) {
                        $sub->update([
                            'sub_module_no' => $no,
                            'title' => $request->sub_module_title[$index],
                        ]);

                        $existingIds[] = $sub->id;
                    }
                } else {

                    $sub = $module->subModules()->create([
                        'sub_module_no' => $no,
                        'title' => $request->sub_module_title[$index],
                        'status' => 1
                    ]);

                    $existingIds[] = $sub->id;
                }
            }
        }

        $module->subModules()
            ->whereNotIn('id', $existingIds)
            ->delete();

        return redirect()
            ->route('subject.byCode', $subject->code)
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
            ->route('subject.byCode', $subject->code)
            ->with('success', 'Module deleted successfully.');
    }
}
