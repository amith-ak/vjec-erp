<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicBatch;
use App\Models\BatchBranch;
use App\Models\BatchBranchSemester;
use App\Models\Branch;
use App\Models\Semester;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class BatchBranchSemesterController extends Controller
{
   public function index()
    {
        $batchBranchSemesters = BatchBranchSemester::with(['batchBranch.academicBatch','batchBranch.branch','semester' ])->get();

        return view('admin.batchBranchSemesters.index', compact('batchBranchSemesters'));
    }


    public function create()
    {
        $academicBatches = AcademicBatch::whereHas('batchBranches', function ($q) {
                $q->where('status', 1);
            })
            ->orderBy('title')
            ->get();

        $semesters = Semester::all();

        return view(
            'admin.batchBranchSemesters.create',
            compact('academicBatches', 'semesters')
        );
    }
    public function getBranchesByBatch($academicBatchId)
    {
        $branches = BatchBranch::with('viewBranch')
            ->where('academic_batch_id', $academicBatchId)
            ->where('status', 1)
            ->get()
            ->map(function ($bb) {
                return [
                    'id'    => $bb->viewBranch->id,
                    'title' => $bb->viewBranch->title,
                ];
            })
            ->unique('id')
            ->values();

        return response()->json($branches);
    }

    public function store(Request $request)
    {
        $request->validate([
            'academic_batch_id' => 'required|exists:academic_batches,id',
            'branch_id'         => 'required|exists:branches,id',
            'semester_id'       => 'required|exists:semesters,id',
            'from_date'         => 'required|date',
            'to_date'           => 'required|date|after_or_equal:from_date',
        ]);

        $batchBranches = BatchBranch::where('academic_batch_id', $request->academic_batch_id)
            ->where('branch_id', $request->branch_id)
            ->where('status', 1)
            ->get();

        if ($batchBranches->isEmpty()) {
            return back()
                ->withErrors(['branch_id' => 'No divisions found for this batch and branch'])
                ->withInput();
        }

        foreach ($batchBranches as $batchBranch) {

            BatchBranchSemester::updateOrCreate(
                [
                    'batch_branch_id' => $batchBranch->id,
                    'semester_id'     => $request->semester_id,
                ],
                [
                    'fromDate' => $request->from_date,
                    'toDate'   => $request->to_date,
                    'status'   => 1,
                ]
            );
        }

        Alert::success('Success','Semester applied to all divisions successfully');

        return redirect()->route('batch-branch-semesters.index');
    }
    public function toggleStatus(Request $request)
        {
            $request->validate([
                'id' => 'required|exists:batch_branch_semesters,id',
                'status' => 'required|boolean',
            ]);

            $branch = BatchBranchSemester::findOrFail($request->id);
            $branch->status = $request->status;
            $branch->save();

            return response()->json(['success' => true]);
        }
  

    public function edit($id)
    {
        return view('admin.batchBranchSemesters.edit');
    }

    public function update(Request $request, $id)
    {
        // Validation and updating logic here
        Alert::success('Success', 'Batch Branch Semester updated successfully');
        return redirect('admin/batch-branch-semesters');
    }

}