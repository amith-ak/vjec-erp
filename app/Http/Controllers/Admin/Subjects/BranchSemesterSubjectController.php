<?php

namespace App\Http\Controllers\Admin\Subjects;

use App\Http\Controllers\Controller;
use App\Models\BatchBranch;
use App\Models\Scheme;
use App\Models\AcademicBatch;
use App\Models\BatchBranchSemester;
use App\Models\BranchSemesterSubject;
use App\Models\Subject;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BranchSemesterSubjectController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {

            // $batchBranches = BatchBranch::with([
            //     'academicBatch.scheme',
            //     'branch'
            // ])->where('status', 1);

            $batchBranches = BatchBranch::query()
                ->select('batch_branches.*')
                ->leftJoin('academic_batches', 'batch_branches.academic_batch_id', '=', 'academic_batches.id')
                ->leftJoin('branches', 'batch_branches.branch_id', '=', 'branches.id')
                ->with([
                    'academicBatch.scheme',
                    'branch'
                ])
                ->where('batch_branches.status', 1)
                ->orderBy('academic_batches.title', 'desc')
                ->orderBy('branches.code', 'asc')
                ->orderBy('batch_branches.division', 'asc');

            // 🔎 Scheme Filter
            if ($request->filled('scheme_id')) {
                $batchBranches->whereHas('academicBatch', function ($q) use ($request) {
                    $q->where('scheme_id', $request->scheme_id);
                });
            }

            // 🔎 Academic Batch Filter
            if ($request->filled('academic_batch_id')) {
                $batchBranches->where('academic_batch_id', $request->academic_batch_id);
            }

            return DataTables::of($batchBranches)

                ->addIndexColumn()

                ->addColumn(
                    'scheme',
                    fn($row) =>
                    $row->academicBatch->scheme->title ?? 'N/A'
                )

                ->addColumn(
                    'academic_batch',
                    fn($row) =>
                    $row->academicBatch->title ?? 'N/A'
                )

                ->addColumn('branch', function ($row) {
                    if ($row->branch) {
                        return $row->branch->code . ' - ' . $row->division;
                    }
                    return 'N/A';
                })


                ->addColumn('action', function ($row) {
                    return '
                        <a href="#"
                        class="btn btn-sm btn-primary expand-row"
                        data-id="' . $row->id . '">
                        <i class="icon-base ti tabler-chevron-down me-1"></i>
                        Manage
                        </a>
                    ';
                })

                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.subjects.branch-semester-subjects.index', [
            'schemes' => Scheme::where('status', 1)->get(),
            'batches' => AcademicBatch::where('status', 1)->get(),
        ]);
    }
    public function getSemesters($batchBranchId)
    {
        $semesters = BatchBranchSemester::with('semester')
            ->where('batch_branch_id', $batchBranchId)
            ->where('status', 1)
            ->get();

        return response()->json($semesters);
    }

    public function subjectsIndex(Request $request, $branchSemester)
    {
        $branchSemester = BatchBranchSemester::with([
            'batchBranch.branch',
            'batchBranch.academicBatch.scheme',
            'semester'
        ])->findOrFail($branchSemester);

        if ($request->ajax()) {

            $query = BranchSemesterSubject::with('subject')
                ->where('branch_semester_id', $branchSemester->id);

            return DataTables::of($query)
                ->addIndexColumn()

                ->addColumn('subject_code', function ($row) {
                    return optional($row->subject)->code ?? '-';
                })

                ->addColumn('subject_title', function ($row) {
                    return optional($row->subject)->title ?? '-';
                })

                ->addColumn(
                    'consecutive_hours',
                    fn($row) =>
                    $row->consecutive_hours
                )

                ->addColumn('action', function ($row) {
                    return '
                <button class="btn btn-sm btn-warning btn-edit action-btn"
                        data-id="' . $row->id . '"
                        data-subject="' . $row->subject_id . '"
                        data-hours="' . $row->consecutive_hours . '">
                    Edit
                </button>


                <button class="btn btn-sm btn-danger btn-delete action-btn"
                        data-id="' . $row->id . '">
                    Delete
                </button>
                ';
                })

                ->rawColumns(['action'])
                ->make(true);
        }

        //Remove below lines if bug occured while fetching subjects
        $schemeId = $branchSemester->batchBranch->academicBatch->scheme_id;
        $subjects = Subject::where('status', 1)
            ->where('scheme_id', $schemeId)
            ->get();
        return view(
            'admin.subjects.branch-semester-subjects.assign.index',
            [
                'branchSemester' => $branchSemester,

                // 'subjects' => Subject::where('status', 1)->get()
                'subjects' => $subjects
            ]
        );
    }

    public function storeSubject(Request $request, $branchSemester)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'consecutive_hours' => 'nullable|integer|min:1|max:8'
        ]);

        BranchSemesterSubject::create([
            'branch_semester_id' => $branchSemester,
            'subject_id' => $request->subject_id,
            'consecutive_hours' => $request->consecutive_hours ?? 1,
            'status' => 1
        ]);

        return back()->with('success', 'Subject added successfully.');
    }
    public function updateSubject(Request $request, $branchSemester, $id)
    {
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'consecutive_hours' => 'nullable|integer|min:1|max:8'
        ]);

        $record = BranchSemesterSubject::where('branch_semester_id', $branchSemester)
            ->findOrFail($id);

        $record->update([
            'subject_id' => $request->subject_id,
            'consecutive_hours' => $request->consecutive_hours ?? 1,
        ]);

        return response()->json(['success' => true]);
    }
    public function deleteSubject($branchSemester, $id)
    {
        $record = BranchSemesterSubject::where('branch_semester_id', $branchSemester)
            ->findOrFail($id);

        $record->delete();

        return response()->json(['success' => true]);
    }
    public function getBatchesByScheme($schemeId)
    {
        $query = AcademicBatch::where('status', 1);

        if ($schemeId != 0) {
            $query->where('scheme_id', $schemeId);
        }

        return response()->json(
            $query->get(['id', 'title'])
        );
    }
}
