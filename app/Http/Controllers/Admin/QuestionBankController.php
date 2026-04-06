<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuestionBank;
use App\Models\SubjectSubModule;
use App\Models\CourseOutcome;
use App\Models\BloomLevel;
use App\Models\Subject;
use App\Models\QuestionBankDiagram;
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

            // $query = QuestionBank::with(['subModule', 'courseOutcome', 'bloomLevel'])
            //     ->where('subject_id', $subject_id);
            $query = QuestionBank::with(['subModule.module', 'courseOutcome', 'bloomLevel'])
                ->where('subject_id', $subject_id);

            return DataTables::of($query)
                ->addIndexColumn()

                ->addColumn('question_short', function ($row) {
                    return Str::limit(strip_tags($row->question), 60);
                })

                ->addColumn('module_no', function ($row) {
                    return $row->subModule && $row->subModule->module
                        ? 'M' . $row->subModule->module->module_no
                        : '-';
                })

                ->addColumn('question_full', function ($row) {
                    return strip_tags($row->question);
                })

                ->addColumn('sub_module', function ($row) {
                    return $row->subModule
                        ? $row->subModule->sub_module_no . ' - ' . $row->subModule->title
                        : '-';
                })

                ->addColumn('co', function ($row) {
                    return $row->courseOutcome
                        ? $row->courseOutcome->co_number
                        : '-';
                })

                ->addColumn('bloom', function ($row) {
                    return $row->bloomLevel
                        ? $row->bloomLevel->code
                        : '-';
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
                            class="btn btn-sm btn-primary me-1"
                            style="min-width: 69px; text-align:center;">Edit</a>

                        <button class="btn btn-sm btn-danger btn-delete-question"
                            data-id="' . $row->id . '">Delete</button>
                    ';
                })

                ->rawColumns(['type_badge', 'question_full', 'difficulty_badge', 'status_badge', 'action'])
                ->make(true);
        }

        abort(404);
    }

    public function create($subject_id)
    {
        $parentQuestions = QuestionBank::where('subject_id', $subject_id)
            // ->whereNull('parent_id')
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
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'subject_id' => 'required|exists:subjects,id',
    //         'question' => 'required|string',
    //         'type' => 'nullable|integer',
    //         'difficulty_level' => 'nullable|integer',
    //         'mark' => 'nullable|integer|min:1|max:100',
    //     ]);

    //     QuestionBank::create($request->all());

    //     if ($request->input('action') === 'add_next') {
    //         return redirect()
    //             ->route('question-banks.create', $request->subject_id)
    //             ->with('success', 'Question added successfully. Add another question.');
    //     }
    //     // ✅ GET SUBJECT USING subject_id
    //     $subject = Subject::findOrFail($request->subject_id);
    //     // Default behavior for "Completed" button
    //     return redirect()
    //         ->route('subject.byCode', $subject->code)
    //         ->with('success', 'Question added successfully');
    // }
    public function store(Request $request)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'question' => 'required|string',
            'type' => 'nullable|integer',
            'difficulty_level' => 'nullable|integer',
            'mark' => 'nullable|integer|min:1|max:100',
            'diagrams.*' => 'image|mimes:jpg,jpeg,png|max:1024',
        ]);

        // ✅ Create question ONLY ONCE
        $question = QuestionBank::create($request->except('diagrams'));

        // ✅ Store multiple diagrams
        if ($request->hasFile('diagrams')) {
            foreach ($request->file('diagrams') as $file) {

                $path = $file->store('question-diagrams', 'public');

                QuestionBankDiagram::create([
                    'question_bank_id' => $question->id,
                    'diagram' => $path,
                    'status' => 1
                ]);
            }
        }

        // redirect logic same
        if ($request->input('action') === 'add_next') {
            return redirect()
                ->route('question-banks.create', $request->subject_id)
                ->with('success', 'Question added successfully. Add another question.');
        }

        $subject = Subject::findOrFail($request->subject_id);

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
        $question = QuestionBank::with('diagrams')->findOrFail($id);

        $subject_id = $question->subject_id;

        $parentQuestions = QuestionBank::where('subject_id', $subject_id)
            // ->whereNull('parent_id')
            ->where('id', '!=', $id) // avoid self reference
            ->get();

        $subModules = SubjectSubModule::whereHas('module', function ($q) use ($subject_id) {
            $q->where('subject_id', $subject_id);
        })->get();

        $courseOutcomes = CourseOutcome::where('subject_id', $subject_id)->get();

        $bloomLevels = BloomLevel::all();

        return view('admin.subjects.question-bank.edit', compact(
            'question',
            'subject_id',
            'parentQuestions',
            'subModules',
            'courseOutcomes',
            'bloomLevels'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Update
    |--------------------------------------------------------------------------
    */
    // public function update(Request $request, $id)
    // {
    //     $question = QuestionBank::findOrFail($id);

    //     $request->validate([
    //         'question' => 'required|string',
    //     ]);

    //     $question->update($request->all());
    //     // ✅ GET SUBJECT FROM QUESTION
    //     $subject = Subject::findOrFail($question->subject_id);

    //     return redirect()
    //         ->route('subject.byCode', $subject->code)
    //         ->with('success', 'Updated successfully');
    // }

    public function update(Request $request, $id)
    {
        $question = QuestionBank::findOrFail($id);

        $request->validate([
            'question' => 'required|string',
            'diagrams.*' => 'image|mimes:jpg,jpeg,png|max:1024',
        ]);

        // ✅ Update question
        $question->update($request->except('diagrams'));

        // ✅ Add new diagrams (DO NOT delete old unless user removes manually)
        if ($request->hasFile('diagrams')) {
            foreach ($request->file('diagrams') as $file) {

                $path = $file->store('question-diagrams', 'public');

                QuestionBankDiagram::create([
                    'question_bank_id' => $question->id,
                    'diagram' => $path,
                    'status' => 1
                ]);
            }
        }

        // ✅ Delete selected diagrams
        if ($request->deleted_diagrams) {
            foreach ($request->deleted_diagrams as $diagramId) {
                $diagram = QuestionBankDiagram::find($diagramId);
                if ($diagram) {
                    \Storage::disk('public')->delete($diagram->diagram);
                    $diagram->delete();
                }
            }
        }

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
