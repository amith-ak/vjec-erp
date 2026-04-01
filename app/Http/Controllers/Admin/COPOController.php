<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\ProgramOutcome;
use App\Models\BranchOutcome;
use App\Models\COPO;
use App\Models\Correlation;
use App\Models\Subject;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class COPOController extends Controller
{

    public function create($subjectId)
    {
        $subject = Subject::with('scheme.degree')->findOrFail($subjectId);


        $cos = $subject->courseOutcomes;

        // Get degree from scheme
        $degree = optional($subject->scheme)->degree;

        // Get branches under this degree
        $branchIds = Branch::where('degree_id', optional($degree)->id)->pluck('id');

        // PO (by degree)
        $pos = $degree
            ? ProgramOutcome::where('degree_id', $degree->id)->get()
            : collect();

        //  PSO (by branches under this degree)
        $psos = $branchIds->count()
            ? BranchOutcome::whereIn('branch_id', $branchIds)->get()
            : collect();
        return view('admin.copo.create', compact('cos', 'pos', 'psos', 'subject'));
    }

    public function getData($subjectId)
    {
        $data = CoPo::with('correlation')
            ->whereHas('courseOutcome', function ($q) use ($subjectId) {
                $q->where('subject_id', $subjectId);
            })
            ->get();

        return response()->json($data);
    }
    public function store(Request $request)
    {
        try {

            // ==============================
            //  BULK CO-PO MAPPING
            // ==============================
            if ($request->has('mapping')) {

                foreach ($request->mapping as $coId => $targets) {

                    foreach ($targets as $key => $value) {

                        if ($value === null || $value === '') continue;

                        $parts = explode('_', $key);
                        if (count($parts) < 2) continue;

                        $type = $parts[0];
                        $targetId = $parts[1];

                        $correlation = Correlation::where('value', $value)->first();

                        if (!$correlation) {
                            throw new Exception("Correlation value {$value} not found.Please add it first.");
                        }

                        CoPo::updateOrCreate(
                            [
                                'cos_id' => $coId,
                                'pos_id' => $type == 'po' ? $targetId : null,
                                'peo_pso_id' => $type == 'pso' ? $targetId : null,
                            ],
                            [
                                'correlation_id' => $correlation->id,
                                'created_by' => auth()->id() ?? null,
                            ]
                        );
                    }
                }
            }

            // ==============================
            //  JUSTIFICATION UPDATE
            // ==============================
            if ($request->has('justification')) {

                CoPo::updateOrCreate(
                    [
                        'cos_id' => $request->co_id,
                        'pos_id' => $request->po_id,
                    ],
                    [
                        'outcome' => $request->justification,
                        'created_by' => auth()->id() ?? null,
                    ]
                );
            }

            return response()->json([
                'status' => true,
                'message' => 'CO-PO Mapping saved successfully'
            ]);
        } catch (Exception $e) {

            Log::error($e);

            return response()->json([
                'status' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function justification($subjectId)
    {
        $data = CoPo::with(['courseOutcome', 'programOutcome', 'branchOutcome', 'correlation'])
            ->whereHas('courseOutcome', function ($q) use ($subjectId) {
                $q->where('subject_id', $subjectId);
            })
            ->get();

        return response()->json($data);
    }
    public function getOutcome(Request $request)
    {
        $data = CoPo::where('cos_id', $request->co_id)
            ->where('pos_id', $request->po_id)
            ->first();

        return response()->json([
            'outcome' => $data->outcome ?? ''
        ]);
    }
}
