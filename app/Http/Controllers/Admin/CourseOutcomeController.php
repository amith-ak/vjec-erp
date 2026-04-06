<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BloomLevel;
use App\Models\CourseOutcome;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use RealRashid\SweetAlert\SweetAlertServiceProvider;
use Yajra\DataTables\DataTables;

class CourseOutcomeController extends Controller
{
    public function index(Request $request, $subject_id)
    {
        if ($request->ajax()) {

            $course_outcomes = CourseOutcome::with('bloomLevel')
                ->select('id', 'co_number', 'title', 'status', 'bloom_level_id')
                ->where('subject_id', $subject_id)
                ->get();
            return DataTables::of($course_outcomes)
                ->addIndexColumn()

                ->addColumn('co_number', fn($row) => $row->co_number)
                ->addColumn('title', fn($row) => $row->title)
                ->addColumn('bloom_level', function ($row) {
                    return optional($row->bloomLevel)->code;
                })

                ->addColumn('status_badge', function ($row) {
                    return $row->status
                        ? '<span class="badge bg-label-success">Active</span>'
                        : '<span class="badge bg-label-warning">Inactive</span>';
                })

                ->addColumn('action', function ($row) {
                    return '
                        <button class="btn btn-sm btn-warning btn-edit m-1"
                            data-id="' . $row->id . '"
                            data-co="' . $row->co_number . '"
                            data-title="' . $row->title . '"
                            data-bloom="' . $row->bloom_level_id  . '"
                            style="min-width: 69px; text-align:center;">
                            Edit
                        </button>

                        <button class="btn btn-sm btn-danger btn-delete m-1"
                            data-id="' . $row->id . '">
                            Delete
                        </button>
                    ';
                })

                ->rawColumns(['status_badge', 'action'])
                ->make(true);
        }

        abort(404);
    }
    
    public function getBloomLevels()
    {
        return BloomLevel::select('id', 'code')->get();
    }
    public function store(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'forms' => 'required|array',

            'forms.*.co_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('course_outcomes', 'co_number')
                    ->where(function ($query) use ($request) {
                        return $query->where('subject_id', $request->subject_id);
                    }),
            ],

            'forms.*.title' => 'required|string|max:255',
            'forms.*.bloom_level_id' => 'required|exists:bloom_levels,id',
        ], [
            'forms.*.co_number.unique' => 'CO number already exists for this subject',
        ]);

        foreach ($request->forms as $form) {
            CourseOutcome::create([
                'subject_id' => $request->subject_id,
                'co_number' => $form['co_number'],
                'title' => $form['title'],
                'bloom_level_id' => $form['bloom_level_id'],
                'status' => 1
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Course Outcomes added successfully'
        ]);
    }
    public function update(Request $request)
    {
        $co = CourseOutcome::findOrFail($request->id);

        $request->validate([
            'co_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('course_outcomes', 'co_number')
                    ->where(function ($query) use ($co) {
                        return $query->where('subject_id', $co->subject_id);
                    })
                    ->ignore($co->id),
            ],
            'title' => 'required|string|max:255',
            'bloom_level_id' => 'required|exists:bloom_levels,id',
        ], [
            'co_number.unique' => 'CO number already exists for this subject',
        ]);

        $co->update([
            'co_number' => $request->co_number,
            'title' => $request->title,
            'bloom_level_id' => $request->bloom_level_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Updated successfully'
        ]);
    }
    public function destroy($id)
    {
        $co = CourseOutcome::findOrFail($id);
        $co->delete();

        return response()->json([
            'success' => true,
            'message' => 'Course Outcome deleted successfully'
        ]);
    }
}
