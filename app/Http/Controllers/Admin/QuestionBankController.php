<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuestionBank;
use App\Models\SubjectSubModule;
use App\Models\CourseOutcome;
use App\Models\BloomLevel;
use App\Models\Subject;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class QuestionBankController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Index (DataTable)
    |--------------------------------------------------------------------------
    */
    public function index(Request $request, $subject_id)
    {
        if ($request->ajax()) {

            $query = QuestionBank::where('subject_id', $subject_id);

            return DataTables::of($query)
                ->addIndexColumn()

                ->addColumn('question_short', function ($row) {
                    return Str::limit(strip_tags($row->question), 60);
                })

                ->addColumn('type_badge', function ($row) {
                    return match ($row->type) {
                        1 => '<span class="badge bg-primary">Descriptive</span>',
                        2 => '<span class="badge bg-success">MCQ</span>',
                        3 => '<span class="badge bg-warning">Numerical</span>',
                        4 => '<span class="badge bg-info">Diagram</span>',
                        default => '-',
                    };
                })

                ->addColumn('difficulty_badge', function ($row) {
                    return match ($row->difficulty_level) {
                        1 => '<span class="badge bg-success">Easy</span>',
                        2 => '<span class="badge bg-warning">Medium</span>',
                        3 => '<span class="badge bg-danger">Hard</span>',
                        default => '-',
                    };
                })

                ->addColumn('status_badge', function ($row) {
                    return $row->status
                        ? '<span class="badge bg-label-success">Active</span>'
                        : '<span class="badge bg-label-warning">Inactive</span>';
                })

                ->addColumn('action', function ($row) {
                    return '
                        <a href="' . route('question-banks.edit', $row->id) . '"
                            class="btn btn-sm btn-primary me-1">Edit</a>

                        <button class="btn btn-sm btn-danger btn-delete-question"
                            data-id="' . $row->id . '">Delete</button>
                    ';
                })

                ->rawColumns(['type_badge', 'difficulty_badge', 'status_badge', 'action'])
                ->make(true);
        }

        abort(404);
    }

    public function create($subject_id)
    {
        $parentQuestions = QuestionBank::where('subject_id', $subject_id)
            ->whereNull('parent_id')
            ->get();

        $subModules = SubjectSubModule::whereHas('module', function ($q) use ($subject_id) {
            $q->where('subject_id', $subject_id);
        })->get();

        $courseOutcomes = CourseOutcome::where('subject_id', $subject_id)->get();

        $bloomLevels = BloomLevel::all();

        return view('admin.subjects.question-bank.create', compact(
            'subject_id',
            'parentQuestions',
            'subModules',
            'courseOutcomes',
            'bloomLevels'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Store
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'question' => 'required|string',
            'type' => 'nullable|integer',
            'difficulty_level' => 'nullable|integer',
            'mark' => 'nullable|integer|min:1|max:100',
        ]);

        QuestionBank::create($request->all());

        if ($request->input('action') === 'add_next') {
            return redirect()
                ->route('question-banks.create', $request->subject_id)
                ->with('success', 'Question added successfully. Add another question.');
        }
        // ✅ GET SUBJECT USING subject_id
        $subject = Subject::findOrFail($request->subject_id);
        // Default behavior for "Completed" button
        return redirect()
            ->route('subject.byCode', $subject->code)
            ->with('success', 'Question added successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | Edit
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $question = QuestionBank::findOrFail($id);

        return view('admin.question-banks.edit', compact('question'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $question = QuestionBank::findOrFail($id);

        $request->validate([
            'question' => 'required|string',
        ]);

        $question->update($request->all());
        // ✅ GET SUBJECT FROM QUESTION
        $subject = Subject::findOrFail($question->subject_id);

        return redirect()
            ->route('subject.byCode', $subject->code)
            ->with('success', 'Updated successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | Destroy
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $q = QuestionBank::findOrFail($id);
        $q->delete();

        return response()->json([
            'success' => true,
            'message' => 'Deleted successfully'
        ]);
    }
}
