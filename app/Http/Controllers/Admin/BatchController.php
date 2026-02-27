<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicBatch;
use App\Models\BatchBranch;
use App\Models\BatchBranchSemester;
use App\Models\Branch;
use App\Models\Degree;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Scheme;
use App\Models\Semester;
use App\Models\Tutor;
use Illuminate\Http\Request;
use Laravel\Ui\Presets\React;
use RealRashid\SweetAlert\Facades\Alert;
use Carbon\Carbon;

class BatchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $batches = AcademicBatch::with('scheme')->get();
        $degrees = Degree::where('status', 1)->get();
        // $schemes = Scheme::where('status', 1)->get();
        return view('admin.batch.all', compact('batches', 'degrees'));
    }
    public function getSchemesByDegree($degreeId)
    {
        $schemes = Scheme::where('degree_id', $degreeId)
                        ->where('status', 1)
                        ->get(['id', 'title']);

        return response()->json($schemes);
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

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $schemes = Scheme::where('status', 1)->get();
        return view('admin.batch.create', compact('schemes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'scheme_id' => 'required',
            'title' => 'required|string|max:200',
            'startDate' => 'required|date',
            'endDate'   => 'required|date',
        ]);
        $requests = [
            'scheme_id'      =>  $request->scheme_id,
            'title'          =>  $request->title,
            'startDate'      =>  $request->startDate,
            'endDate'        =>  $request->endDate,
            'status'         =>  1,
        ];
        AcademicBatch::create($requests);
        Alert::success('Success', 'Batch Created Successfully');
        return redirect('admin/batches');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $batch            =  AcademicBatch::findorfail($id);
        $branches         =  Branch::all();
        $batch_branches   =  BatchBranch::where('academic_batch_id', $id)->orderBy('created_at', 'asc')->get();

        return view('admin.batch.single-batch', compact('batch', 'batch_branches', 'branches'));
    }

    public function edit($id)
    {
        $batch = AcademicBatch::with('scheme.degree')->findOrFail($id);
        $degrees = Degree::where('status', 1)->get();

        return view('admin.batch.edit', compact('batch', 'degrees'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AcademicBatch $batch)
    {
        $request->validate([
            'degree_id' => 'required|exists:degrees,id',
            'scheme_id' => 'required|exists:schemes,id',
            'title'     => 'required|string|max:255',
            'startDate' => 'required|date',
            'endDate'   => 'required|date|after:startDate',
        ]);

        $batch->update([
            'scheme_id' => $request->scheme_id,
            'title'     => $request->title,
            'startDate' => $request->startDate,
            'endDate'   => $request->endDate,
        ]);

        Alert::success('Success', 'Batch updated successfully');
        return redirect()->route('batches.index');
    }

    public function storeassignedBranch(Request $request, $id)
    {
        $batch = AcademicBatch::findOrFail($id);
        $request->validate([
            'branchId' => 'required|array',
            'branchId.*' => 'exists:branches,id',
            'division' => 'required|alpha|max:255',
            'sanctionedCount' => 'required|integer|min:1',
        ]);

        foreach ($request->branchId as $branchId) {

            //  CHECK: same batch + branch + division
            $exists = BatchBranch::where('academic_batch_id', $batch->id)
                ->where('branch_id', $branchId)
                ->where('division', $request->division)
                ->exists();

            if ($exists) {
                Alert::error(
                    'Duplicate Entry',
                    'Division "' . $request->division . '" already exists for this branch in this batch.'
                );
                return back()->withInput();
            }

            // Create new record
            BatchBranch::create([
                'academic_batch_id' => $batch->id,
                'branch_id' => $branchId,
                'division' => $request->division,
                'sanctionedCount' => $request->sanctionedCount,
                'startYear' => Carbon::parse($batch->startDate)->year,
                'endYear'   => Carbon::parse($batch->endDate)->year,
                'status'    => 1,
            ]);
        }

        Alert::success('Success', 'Batch Assigned Successfully');
        return redirect('admin/batches/' . $batch->id);
    }
    public function updateBranch(Request $request, $id)
    {
        $request->validate([
            'division' => 'required|string|max:255',
            'sanctionedCount' => 'required|integer|min:1',
        ]);

        $batchBranch = BatchBranch::findOrFail($id);

        $batchBranch->update([
            'division' => $request->division,
            'sanctionedCount' => $request->sanctionedCount,
        ]);

        Alert::success('Success', 'Branch updated successfully');

        return back();
    }
    public function deleteAssignedBranch($id)
    {
        $batchBranch  =   BatchBranch::find($id);
        $batchBranch->delete();
        Alert::success('Success', 'Branch Deleted Successfully');
        return redirect('admin/batches/' . $batchBranch->academic_batch_id);
    }
    public function createSemester($batchBranchId, $semesterId = null)
    {
        $batchBranch = BatchBranch::with('viewBranch')->findOrFail($batchBranchId);

        $allSemesters = Semester::all();

        $batchSemesters = BatchBranchSemester::with('semester')
            ->where('batch_branch_id', $batchBranchId)
            ->get();

        //  This decides create OR edit
        $semester = null;
        if ($semesterId) {
            $semester = BatchBranchSemester::findOrFail($semesterId);
        }

        return view(
            'admin.batch.add-semester',
            compact('batchBranch', 'allSemesters', 'batchSemesters', 'semester')
        );
    }

    public function storeSemester(Request $request, $batchBranchId)
    {
        $request->validate([
            'semester_id' => 'required|exists:semesters,id',
            'fromDate'    => 'required|date',
            'toDate'      => 'required|date|after_or_equal:fromDate',
        ]);

        // Prevent duplicate semester for same batch + branch
        if (
            BatchBranchSemester::where('batch_branch_id', $batchBranchId)
            ->where('semester_id', $request->semester_id)
            ->exists()
        ) {
            Alert::warning('Warning', 'Semester already exists for this batch & branch');
            return back()->withInput();
        }

        BatchBranchSemester::create([
            'batch_branch_id' => $batchBranchId,
            'semester_id'     => $request->semester_id,
            'fromDate'        => $request->fromDate,
            'toDate'          => $request->toDate,
            'status'          => 1,
        ]);

        Alert::success('Success', 'Semester added successfully');
        return back();
    }
    public function deleteSemester($id)
    {
        $semester = BatchBranchSemester::findOrFail($id);
        $semester->delete();

        Alert::success('Success', 'Semester deleted successfully');
        return back();
    }
    public function updateSemester(Request $request, $id)
    {
        $semester = BatchBranchSemester::findOrFail($id);

        $request->validate([
            'semester_id' => 'required|exists:semesters,id',
            'fromDate'    => 'required|date',
            'toDate'      => 'required|date|after_or_equal:fromDate',
        ]);

        // Prevent duplicate semester for same batch + branch
        if (
            BatchBranchSemester::where('batch_branch_id', $semester->batch_branch_id)
            ->where('semester_id', $request->semester_id)
            ->where('id', '!=', $id) // Exclude current record
            ->exists()
        ) {
            Alert::warning('Warning', 'Semester already exists for this batch & branch');
            return back()->withInput();
        }

        $semester->update([
            'semester_id'     => $request->semester_id,
            'fromDate'        => $request->fromDate,
            'toDate'          => $request->toDate,
        ]);

        Alert::success('Success', 'Semester updated successfully');
        return redirect()->route('batch.semester.create', ['batchBranch' => $semester->batch_branch_id]);
    }
    public function viewTutors($id)
    {
        $batch       =  AcademicBatch::find($id);
        $employees   =  Employee::all();
        $branches    =  Branch::all();
        $departments =  Department::all();
        $tutors      =  Tutor::where('batchId', $batch->id)->where('status', "ongoing")->get();
        $prev_tutors =  Tutor::where('batchId', $batch->id)->where('status', "completed")->get();
        return view('admin.batch.view-batch-tutors', compact('batch', 'tutors', 'branches', 'employees', 'departments', 'prev_tutors'));
    }
    public function storeAssignedTutor(Request $request, $id)
    {
        $batch      =  AcademicBatch::find($id);
        $request->validate([
            'course'        =>  'required|string|max:200',
            'employee_id'   =>  'required|numeric',
            'branch_id'     =>  'required|numeric',
            'semester'      =>  'required|numeric',
        ]);

        $tutor  =  new Tutor;
        $tutor->batchId        =  $batch->id;
        $tutor->course         =  $request->course;
        $tutor->employee_id    =  $request->employee_id;
        $tutor->department_id  =  $request->department_id;
        $tutor->branch_id      =  $request->branch_id;
        $tutor->semester       =  $request->semester;
        $tutor->fromDate       =  $request->startDate;
        $tutor->toDate         =  $request->endDate;
        $tutor->status         =  $request->status;
        $tutor->save();

        Alert::success('Success', 'Updated Successfully');
        return back();
    }
    public function editTutors($id)
    {
        $tutor  =  Tutor::find($id);
        $batch  =  AcademicBatch::find($tutor->batchId);
        $employees   =  Employee::all();
        $branches    =  Branch::all();
        $departments = Department::all();
        return view('admin.batch.edit-batch-tutor', compact('batch', 'tutor', 'branches', 'employees', 'departments'));
    }
    public function deleteTutor($id)
    {
        $tutor = Tutor::findOrFail($id);

        $tutor->delete();

        Alert::success('Success', 'Tutor deleted successfully');

        return back();
    }
    public function updateTutors(Request $request, $id)
    {
        $tutor  =  Tutor::find($id);
        $batch  =  AcademicBatch::find($tutor->batchId);
        $request->validate([
            'course'        =>  'required|string|max:200',
            'employee_id'   =>  'required|numeric',
            'branch_id'     =>  'required|numeric',
            'semester'      =>  'required|numeric',
        ]);
        $tutor->batchId        =  $batch->id;
        $tutor->course         =  $request->course;
        $tutor->employee_id    =  $request->employee_id;
        $tutor->department_id  =  $request->department_id;
        $tutor->branch_id      =  $request->branch_id;
        $tutor->semester       =  $request->semester;
        $tutor->fromDate       =  $request->startDate;
        $tutor->toDate         =  $request->endDate;
        $tutor->status         =  $request->status;
        $tutor->save();

        Alert::success('Success', 'Updated Successfully');
        return redirect('admin/batch/tutors/assign/' . $tutor->batchId);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $batch = AcademicBatch::find($id);
        $batch->delete();
        Alert::success('Success', 'Batch deleted successfully');
        return back();
    }
}
