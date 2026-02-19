<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\AcademicBatch;
use App\Models\BatchBranch;
use App\Models\Branch;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Http\Request;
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
            'academic_batch_id' => 'required|exists:academic_batches,id',
            'branch_id' => 'required|exists:branches,id',
            'division' => 'required|string|max:255',
            'startYear' => 'required|integer',
            'endYear' => 'required|integer|gte:startYear',
            'sanctionedCount' => 'required|integer|min:1',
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
        $request->validate([
            'academic_batch_id' => 'required|exists:academic_batches,id',
            'branch_id' => 'required|exists:branches,id',
            'division' => 'required|string|max:255',
            'startYear' => 'required|integer',
            'endYear' => 'required|integer|gte:startYear',
            'sanctionedCount' => 'required|integer|min:1',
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
        return redirect('admin/batch-branches');
    }
    public function destroy($id)
    {
        BatchBranch::findOrFail($id)->delete();

        Alert::success('Success', 'Batch Branch deleted successfully');
        return redirect('admin/batch-branches');
    }
    

}
