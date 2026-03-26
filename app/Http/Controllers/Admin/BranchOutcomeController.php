<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BranchOutcome;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BranchOutcomeController extends Controller
{
    /**
     * Get all outcomes for a branch
     */
    public function getOutcomes($branchId)
    {
        $outcomes = BranchOutcome::where('branch_id', $branchId)->get();

        return response()->json([
            'outcomes' => $outcomes
        ]);
    }

    /**
     * Store or update multiple outcomes
     */
    public function store(Request $request)
    {
        // Basic validation
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'forms' => 'required|array',
            'forms.*.code' => 'required|string|max:50',
            'forms.*.title' => 'required|string|max:255',
            'forms.*.type' => ['required', Rule::in(['PSO', 'PEO'])],
        ], [
            'forms.*.code.required' => 'Code is required',
            'forms.*.title.required' => 'Title is required',
            'forms.*.type.required' => 'Type is required',
        ]);

        // Check duplicates inside request
        $codes = array_column($request->forms, 'code');
        if (count($codes) !== count(array_unique($codes))) {
            return response()->json([
                'errors' => [
                    'code' => ['Code is already taken']
                ]
            ], 422);
        }

        // Check duplicates in DB
        foreach ($request->forms as $form) {
            $query = BranchOutcome::where('branch_id', $request->branch_id)
                ->where('code', $form['code']);
            if (!empty($form['id'])) {
                $query->where('id', '!=', $form['id']);
            }
            if ($query->exists()) {
                return response()->json([
                    'errors' => [
                        'code' => ['Code is already taken']
                    ]
                ], 422);
            }
        }

        // Save data
        $existingIds = [];
        foreach ($request->forms as $form) {
            if (!empty($form['id'])) {
                // Update
                $outcome = BranchOutcome::find($form['id']);
                if ($outcome) {
                    $outcome->update([
                        'code' => $form['code'],
                        'title' => $form['title'],
                        'type' => $form['type'],
                        'description' => $form['description'] ?? null,
                    ]);
                    $existingIds[] = $outcome->id;
                }
            } else {
                // Create
                $outcome = BranchOutcome::create([
                    'branch_id' => $request->branch_id,
                    'code' => $form['code'],
                    'title' => $form['title'],
                    'type' => $form['type'],
                    'description' => $form['description'] ?? null,
                ]);
                $existingIds[] = $outcome->id;
            }
        }

        // Delete removed outcomes
        BranchOutcome::where('branch_id', $request->branch_id)
            ->whereNotIn('id', $existingIds)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Branch Outcomes saved successfully'
        ]);
    }

    /**
     * Delete a single outcome
     */
    public function destroy($id)
    {
        BranchOutcome::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Deleted successfully'
        ]);
    }
}