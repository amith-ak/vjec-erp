<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicBatch;
use App\Models\BatchBranch;
use App\Models\Branch;
use Illuminate\Database\QueryException;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BatchBranchController extends Controller
{
    public function index(Request $request)
    {
        $batchBranches = BatchBranch::with(['academicBatch', 'viewBranch'])->get();

        return view('admin.batchBranches.index', compact('batchBranches'));
    }
    public function create()
    {
        $academicBatches = AcademicBatch::where('status', 1)->get();
        $branches = Branch::where('status', 1)->get();

        return view('admin.batchBranches.create', compact('academicBatches', 'branches'));
    }
    public function store(Request $request)
    {
        
        $request->validate([
            'academic_batch_id' => ['required', 'exists:academic_batches,id'],
            'branch_id' => ['required', 'exists:branches,id'],
            'division' => [
                'required',
                'string',
                'max:255',
                Rule::unique('batch_branches')
                    ->where(function ($query) use ($request) {
                        return $query
                            ->where('academic_batch_id', $request->academic_batch_id)
                            ->where('branch_id', $request->branch_id)
                            ->where('division', $request->division);
                    }),
            ],
            'startYear' => ['required', 'integer'],
            'endYear' => ['required', 'integer', 'gte:startYear'],
            'sanctionedCount' => ['required', 'integer', 'min:1'],
        ], [
            'division.unique' => 'This batch, branch and division already exists.',
        ]);

        BatchBranch::create([
            'academic_batch_id' => $request->academic_batch_id,
            'branch_id' => $request->branch_id,
            'division' => $request->division,
            'startYear' => $request->startYear,
            'endYear' => $request->endYear,
            'sanctionedCount' => $request->sanctionedCount,
            'status' => 1,
        ]);

        Alert::success('Success', 'Batch Branch created successfully');
        return redirect('admin/batch-branches');
    }
    public function toggleStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:batch_branches,id',
            'status' => 'required|boolean',
        ]);

        $branch = BatchBranch::findOrFail($request->id);
        $branch->status = $request->status;
        $branch->save();

        return response()->json(['success' => true]);
    }
    public function edit($id)
    {
        $batchBranch = BatchBranch::findOrFail($id);
        $academicBatches = AcademicBatch::where('status', 1)->get();
        $branches = Branch::where('status', 1)->get();

        return view('admin.batchBranches.edit', compact('batchBranch', 'academicBatches', 'branches'));
    }
    public function update(Request $request, $id)
    {
        try {

            $request->validate([
                'academic_batch_id' => ['required', 'exists:academic_batches,id'],
                'branch_id' => ['required', 'exists:branches,id'],
                'division' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('batch_branches')
                        ->where(function ($query) use ($request) {
                            return $query
                                ->where('academic_batch_id', $request->academic_batch_id)
                                ->where('branch_id', $request->branch_id)
                                ->where('division', $request->division);
                        })
                        ->ignore($id), // 👈 IGNORE CURRENT ROW
                ],
                'startYear' => ['required', 'integer'],
                'endYear' => ['required', 'integer', 'gte:startYear'],
                'sanctionedCount' => ['required', 'integer', 'min:1'],
            ], [
                'division.unique' => 'This batch, branch and division already exists.',
            ]);

            $batchBranch = BatchBranch::findOrFail($id);

            $batchBranch->update([
                'academic_batch_id' => $request->academic_batch_id,
                'branch_id' => $request->branch_id,
                'division' => $request->division,
                'startYear' => $request->startYear,
                'endYear' => $request->endYear,
                'sanctionedCount' => $request->sanctionedCount,
            ]);

            Alert::success('Success', 'Batch Branch updated successfully');
            return redirect()->route('batch-branches.index');
        } catch (QueryException $e) {

            // MySQL duplicate entry error
            if ($e->errorInfo[1] == 1062) {
                Alert::error('Duplicate Entry', 'This batch, branch and division already exists.');
                return back()->withInput();
            }

            Alert::error('Error', 'Something went wrong. Please try again.');
            return back()->withInput();
        }
    }
    public function destroy($id)
    {
        BatchBranch::findOrFail($id)->delete();

        Alert::success('Success', 'Batch Branch deleted successfully');
        return redirect('admin/batch-branches');
    }
}