<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicBatch;
use App\Models\BatchBranch;
use App\Models\BatchBranchSemester;
use App\Models\Branch;
use App\Models\Degree;
use App\Models\DegreeSemester;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Scheme;
use App\Models\Semester;
use App\Models\Student;
use App\Models\Tutor;
use Illuminate\Http\Request;
use Laravel\Ui\Presets\React;
use RealRashid\SweetAlert\Facades\Alert;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class BatchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $batches = AcademicBatch::with('scheme')->get();
        $degrees = Degree::where('status', 1)->get();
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
    public function batchToggleStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:academic_batches,id',
            'status' => 'required|boolean',
        ]);

        $batch = AcademicBatch::findOrFail($request->id);

        //  If trying to INACTIVATE, check active students
        if ($request->status == 0) {
            $hasActiveStudents = Student::where('batchId', $batch->id)
                ->where('status', 'active')
                ->exists();
            if ($hasActiveStudents) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot inactivate this batch. Active students exist.'
                ], 422);
            }
        }

        $batch->status = $request->status;
        $batch->save();

        return response()->json([
            'success' => true,
            'message' => 'Batch status updated successfully'
        ]);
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
        //  Basic validation
        $request->validate([
            'scheme_id' => 'required|exists:schemes,id',
            'title'     => [
                'required',
                'string',
                'max:200',
                // allows 2012-2013 or 2012 - 2013
                'regex:/^\d{4}\s*-\s*\d{4}$/'
            ],
            'startDate' => 'required|date',
            'endDate'   => 'required|date|after:startDate',
        ]);

        // Get degree duration via scheme
        $scheme = Scheme::with('degree')->findOrFail($request->scheme_id);

        if (!$scheme->degree) {
            return back()->withErrors([
                'scheme_id' => 'Selected scheme has no degree assigned.'
            ])->withInput();
        }

        $degreeDuration = (int) $scheme->degree->duration; // years

        //  Extract years from title
        preg_match('/(\d{4})\s*-\s*(\d{4})/', $request->title, $matches);
        $startYear = (int) $matches[1];
        $endYear   = (int) $matches[2];

        // Title year difference check
        if (($endYear - $startYear) !== $degreeDuration) {
            return back()->withErrors([
                'title' => "Title years must match degree duration of {$degreeDuration} years."
            ])->withInput();
        }

        //  Date parsing
        $startDate = Carbon::parse($request->startDate);
        $endDate   = Carbon::parse($request->endDate);

        // Validate title years match start/end dates
        if ($startYear !== (int) $startDate->year) {
            return back()->withErrors([
                'title' => 'Title start year must match start date year.'
            ])->withInput();
        }

        if ($endYear !== (int) $endDate->year) {
            return back()->withErrors([
                'title' => 'Title end year must match end date year.'
            ])->withInput();
        }

        //  Validate DATE difference matches degree duration
        $yearDiff = $startDate->diffInYears($endDate);

        if ($yearDiff !== $degreeDuration) {
            return back()->withErrors([
                'endDate' => "Date range must be exactly {$degreeDuration} years as per degree duration."
            ])->withInput();
        }

        //  Create batch
        AcademicBatch::create([
            'scheme_id' => $request->scheme_id,
            'title'     => $request->title,
            'startDate' => $request->startDate,
            'endDate'   => $request->endDate,
            'status'    => 1,
        ]);

        Alert::success('Success', 'Batch Created Successfully');
        return redirect('admin/batches');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $batch = AcademicBatch::with('scheme')->findOrFail($id);

        //  get degree id from batch scheme
        $degreeId = $batch->scheme->degree_id;
        $degree = $batch->scheme->degree;
        //  only branches of this degree
        $branches = Branch::where('degree_id', $degreeId)
            ->where('status', 1)
            ->get();

        $batch_branches = BatchBranch::where('academic_batch_id', $id)
            ->orderBy('created_at', 'asc')
            ->get();

        $degrees = Degree::all();

        return view(
            'admin.batch.single-batch',
            compact('batch', 'batch_branches', 'branches', 'degrees', 'degree')
        );
    }
    public function addAll(AcademicBatch $batch)
    {
        //  Validate batch → scheme → degree
        if (!$batch->scheme || !$batch->scheme->degree_id) {
            return back()->with(
                'error',
                'Batch has no valid scheme or degree assigned'
            );
        }

        $degreeId = $batch->scheme->degree_id;

        //  Check branches
        $batchBranches = BatchBranch::where(
            'academic_batch_id',
            $batch->id
        )->get();

        if ($batchBranches->isEmpty()) {
            return back()->with(
                'error',
                'No branches assigned to this batch'
            );
        }

        //  Degree → semester mapping must exist
        $degreeSemesterQuery = DegreeSemester::where('degree_id', $degreeId)
            ->where('status', 1);

        if (!$degreeSemesterQuery->exists()) {
            return redirect('admin/degree-semesters')
                ->with(
                    'error',
                    'No semesters assigned for this degree. Please map semesters first.'
                );
        }

        $semesterIds   = $degreeSemesterQuery->pluck('semester_id');
        $totalSemesters = $semesterIds->count();

        //  CHECK: are semesters already added for ALL branches?
        $allAlreadyAdded = true;

        foreach ($batchBranches as $branch) {
            $assignedCount = BatchBranchSemester::where(
                'batch_branch_id',
                $branch->id
            )
                ->whereIn('semester_id', $semesterIds)
                ->count();

            if ($assignedCount < $totalSemesters) {
                $allAlreadyAdded = false;
                break;
            }
        }

        if ($allAlreadyAdded) {
            return back()->with(
                'info',
                'Semesters are already added for all branches'
            );
        }

        //  Assign missing semesters only
        foreach ($batchBranches as $branch) {
            foreach ($semesterIds as $semesterId) {
                BatchBranchSemester::updateOrCreate(
                    [
                        'batch_branch_id' => $branch->id,
                        'semester_id'     => $semesterId,
                    ],
                    [
                        'status' => 1,
                    ]
                );
            }
        }

        return back()->with(
            'success',
            'All semesters added to all branches successfully'
        );
    }
    public function edit($id)
    {
        $batch = AcademicBatch::with('scheme.degree')->findOrFail($id);
        $degrees = Degree::where('status', 1)->get();
        return view('admin.batch.edit', compact('batch', 'degrees'));
    }

    public function update(Request $request, AcademicBatch $batch)
    {
        //  Basic validation
        $request->validate([
            'degree_id' => 'required|exists:degrees,id',
            'scheme_id' => [
                'required',
                Rule::exists('schemes', 'id')
                    ->where('degree_id', $request->degree_id),
            ],
            'title' => [
                'required',
                'string',
                'max:255',
                // allows 2012-2013 OR 2012 - 2013
                'regex:/^\d{4}\s*-\s*\d{4}$/'
            ],
            'startDate' => 'required|date',
            'endDate'   => 'required|date|after:startDate',
        ]);

        //  Get degree duration via scheme
        $scheme = Scheme::with('degree')->findOrFail($request->scheme_id);

        if (!$scheme->degree) {
            return back()->withErrors([
                'scheme_id' => 'Selected scheme has no degree assigned.'
            ])->withInput();
        }

        $degreeDuration = (int) $scheme->degree->duration; // years

        // Extract years from title
        preg_match('/(\d{4})\s*-\s*(\d{4})/', $request->title, $matches);
        $startYear = (int) $matches[1];
        $endYear   = (int) $matches[2];

        // Title year difference validation
        if (($endYear - $startYear) !== $degreeDuration) {
            return back()->withErrors([
                'title' => "Title years must match degree duration of {$degreeDuration} years."
            ])->withInput();
        }

        // Date parsing
        $startDate = Carbon::parse($request->startDate);
        $endDate   = Carbon::parse($request->endDate);

        // Title year must match start & end dates
        if ($startYear !== (int) $startDate->year) {
            return back()->withErrors([
                'title' => 'Title start year must match start date year.'
            ])->withInput();
        }

        if ($endYear !== (int) $endDate->year) {
            return back()->withErrors([
                'title' => 'Title end year must match end date year.'
            ])->withInput();
        }

        // Date difference must match degree duration
        $yearDiff = $startDate->diffInYears($endDate);

        if ($yearDiff !== $degreeDuration) {
            return back()->withErrors([
                'endDate' => "Date range must be exactly {$degreeDuration} years as per degree duration."
            ])->withInput();
        }

        //  Update batch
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
            'division' => 'required|array',
            'division.*' => ['required', 'regex:/^[A-Z]$/'],
            'sanctionedCount' => 'required|array',
            'sanctionedCount.*' => 'required|integer|min:10',
        ]);

        foreach ($request->branchId as $key => $branchId) {

            $division = $request->division[$key];
            $count = $request->sanctionedCount[$key];

            // Check duplicate for batch + branch + division
            $exists = BatchBranch::where('academic_batch_id', $batch->id)
                ->where('branch_id', $branchId)
                ->where('division', $division)
                ->exists();

            if ($exists) {
                Alert::error(
                    'Duplicate Entry',
                    'Division "' . $division . '" already exists for this branch in this batch.'
                );
                return back()->withInput();
            }

            BatchBranch::create([
                'academic_batch_id' => $batch->id,
                'branch_id' => $branchId,
                'division' => $division,
                'sanctionedCount' => $count,
                'startYear' => Carbon::parse($batch->startDate)->year,
                'endYear'   => Carbon::parse($batch->endDate)->year,
                'status'    => 1,
            ]);
        }

        Alert::success('Success', 'Branches Assigned Successfully');
        return redirect('admin/batches/' . $batch->id);
    }
    public function updateBranch(Request $request, $id)
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'division' => ['required', 'regex:/^[A-Z]$/'],
            'sanctionedCount' => 'required|integer|min:10',
        ], [
            'division.regex' => 'Division must be a single capital letter like A, B, or C.',
            'sanctionedCount.min' => 'Sanctioned count must be at least 10 .'
        ]);

        $batchBranch = BatchBranch::findOrFail($id);

        $batchBranch->update([
            'branch_id' => $request->branch_id,
            'division' => $request->division,
            'sanctionedCount' => $request->sanctionedCount,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Branch updated successfully'
        ]);
    }
    public function deleteAssignedBranch($id)
    {
        $batchBranch = BatchBranch::findOrFail($id);

        // Check if any active students exist in this branch
        $activeStudents = Student::where('branch_id', $batchBranch->id)
            ->where('status', 'active')
            ->exists();
        if ($activeStudents > 0) {
            // Show error alert and do NOT delete
            Alert::error('Error', 'Cannot delete this branch. Active students exist.');
            return redirect('admin/batches/' . $batchBranch->academic_batch_id);
        }

        // Safe to delete
        $batchBranch->delete();

        Alert::success('Success', 'Branch deleted successfully');
        return redirect('admin/batches/' . $batchBranch->academic_batch_id);
    }
    public function showBranchDetails($batchBranchId, $semesterId = null)
    {
        $batchBranch = BatchBranch::with(['viewBranch', 'academicBatch.scheme.degree'])->findOrFail($batchBranchId);
        $allSemesters = Semester::all();
        // $batchSemesters = BatchBranchSemester::with('semester')
        //     ->where('batch_branch_id', $batchBranchId)
        //     ->orderBy('semester.title', 'asc')
        //     ->get();
        $batchSemesters = BatchBranchSemester::select('batch_branch_semesters.*')
            ->join('semesters', 'semesters.id', '=', 'batch_branch_semesters.semester_id')
            ->where('batch_branch_id', $batchBranchId)
            ->orderBy('semesters.title', 'asc')
            ->with('semester')
            ->get();
        //  This decides create OR edit
        $semester = null;
        if ($semesterId) {
            $semester = BatchBranchSemester::findOrFail($semesterId);
        }

        return view(
            'admin.batch.branch-details',
            compact('batchBranch', 'allSemesters', 'batchSemesters', 'semester')
        );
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
        $batchBranchSemester = BatchBranchSemester::findOrFail($id);

        $request->validate([
            'fromDate' => 'required|date',
            'toDate'   => 'required|date|after_or_equal:fromDate',
        ]);

         $from = Carbon::parse($request->fromDate);
         $to   = Carbon::parse($request->toDate);

        // Check 7 months duration
        if (!$from->copy()->addMonths(7)->equalTo($to)) {
            return back()->withErrors([
                'toDate' => 'The semester duration must be exactly 7 months.'
            ])->withInput();
        }

    $batchBranchSemester->update([
        'fromDate' => $request->fromDate,
        'toDate'   => $request->toDate,
    ]);


        Alert::success('Success', 'Semester updated successfully');

        return redirect()->route(
            'batch.brnachDetails',
            ['id' => $batchBranchSemester->batch_branch_id]
        );
    }
    public function viewTutors($id)
    {
        $batch       =  AcademicBatch::find($id);
           //  get degree id from batch scheme
        $degreeId = $batch->scheme->degree_id;
        $degree = $batch->scheme->degree;
        //  only branches of this degree
        $branches = Branch::where('degree_id', $degreeId)
            ->where('status', 1)
            ->get();
        $employees   =  Employee::all();
        $tutors      =  Tutor::where('batchId', $batch->id)->where('status', "ongoing")->get();
        $prev_tutors =  Tutor::where('batchId', $batch->id)->where('status', "completed")->get();
        return view('admin.batch.view-batch-tutors', compact('batch', 'tutors', 'branches', 'employees', 'prev_tutors'));
    }
    public function getDepartments($branch_id)
    {
        $departments = Department::where('branch_id', $branch_id)
            ->where('status', 1)
            ->get();

        return response()->json($departments);
    }
    public function getSemesters($batch_id, $branch_id)
    {
        $semesters = BatchBranchSemester::join('batch_branches', 'batch_branches.id', '=', 'batch_branch_semesters.batch_branch_id')
            ->join('semesters', 'semesters.id', '=', 'batch_branch_semesters.semester_id')
            ->where('batch_branches.academic_batch_id', $batch_id)
            ->where('batch_branches.branch_id', $branch_id)
            ->select('semesters.id', 'semesters.title')
            ->orderBy('semesters.id')
            ->distinct()
            ->get();

        return response()->json($semesters);
    }
    public function storeAssignedTutor(Request $request, $id)
    {
        $batch      =  AcademicBatch::find($id);
        $request->validate([
            'employee_id'   =>  'required|numeric',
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
        $tutor->tutor_type     =  $request->tutor_type;
        $tutor->save();

        Alert::success('Success', ' Successfully assigned tutor to the branch ' . $tutor->viewBranch->title);
        return back();
    }
    public function editTutors($id)
    {
        $tutor  =  Tutor::find($id);
        $batch  =  AcademicBatch::find($tutor->batchId);
        
        //  get degree id from batch scheme
        $degreeId = $batch->scheme->degree_id;
        $degree = $batch->scheme->degree;
        //  only branches of this degree
        $branches = Branch::where('degree_id', $degreeId)
            ->where('status', 1)
            ->get();
        $employees   =  Employee::all();
        return view('admin.batch.edit-batch-tutor', compact('batch', 'tutor', 'branches', 'employees'));
    }
    public function updateTutors(Request $request, $id)
    {
        $tutor  =  Tutor::find($id);
        $batch  =  AcademicBatch::find($tutor->batchId);
        $request->validate([
            'employee_id'   =>  'required|numeric',
            'branch_id'     =>  'required|numeric',
            'semester_id'      =>  'required|numeric',
        ]);
        $tutor->batchId        =  $batch->id;
        $tutor->employee_id    =  $request->employee_id;
        $tutor->department_id  =  $request->department_id;
        $tutor->branch_id      =  $request->branch_id;
        $tutor->semester_id    =  $request->semester_id;
        $tutor->fromDate       =  $request->startDate;
        $tutor->toDate         =  $request->endDate;
        $tutor->status         =  $request->status;
        $tutor->save();

        Alert::success('Success', 'Updated Successfully');
        return redirect('admin/batch/tutors/assign/' . $tutor->batchId);
    }

    public function deleteTutor($id)
    {
        $tutor = Tutor::findOrFail($id);

        // $tutor->delete();

        Alert::success('Success', 'Tutor deleted successfully');

        return back();
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $batch = AcademicBatch::findOrFail($id);

        // Check active students
        $hasActiveStudents = Student::where('batchId', $batch->id)
            ->where('status', 'active')
            ->exists();

        // Check active branches
        $hasActiveBranches = BatchBranch::where('academic_batch_id', $batch->id)
            ->where('status', '1')
            ->exists();

        // Check tutors with ongoing or completed status
        $hasTutors = Tutor::where('batchId', $batch->id)
            ->whereIn('status', ['ongoing', 'completed'])
            ->exists();

        if ($hasActiveStudents || $hasActiveBranches || $hasTutors) {
            Alert::warning(
                'Cannot Delete',
                'This batch has active students, active branches, or assigned tutors.'
            );
            return back();
        }

        $batch->delete();

        Alert::success('Success', 'Batch deleted successfully');
        return back();
    }
}