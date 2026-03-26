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
     * List all branch outcomes for a branch
     */
    public function index($branchId)
    {
        $branch = Branch::findOrFail($branchId);
        $outcomes = BranchOutcome::where('branch_id', $branchId)->get();

        return response()->json([
            'branch' => $branch,
            'outcomes' => $outcomes,
        ]);
    }

    /**
     * Store or update branch outcomes
     */
    public function store(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'forms' => 'required|array',
            'forms.*.code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('branch_outcomes', 'code')
                    ->where(function ($query) use ($request) {
                        return $query->where('branch_id', $request->branch_id);
                    }),
            ],
            'forms.*.title' => 'required|string|max:255',
            'forms.*.type' => 'required|in:PSO,PEO',
        ], [
            'forms.*.code.required' => 'Code is required',
            'forms.*.code.unique' => 'Code is already taken for this branch',
            'forms.*.title.required' => 'Title is required',
            'forms.*.type.required' => 'Type is required',
        ]);

        $existingIds = [];

        foreach ($request->forms as $form) {
            if (!empty($form['id'])) {
                // UPDATE
                $outcome = BranchOutcome::find($form['id']);
                if ($outcome) {
                    $outcome->update([
                        'code' => $form['code'],
                        'title' => $form['title'],
                        'description' => $form['description'] ?? null,
                        'type' => $form['type'],
                    ]);
                    $existingIds[] = $outcome->id;
                }
            } else {
                // CREATE
                $outcome = BranchOutcome::create([
                    'branch_id' => $request->branch_id,
                    'code' => $form['code'],
                    'title' => $form['title'],
                    'description' => $form['description'] ?? null,
                    'type' => $form['type'],
                ]);
                $existingIds[] = $outcome->id;
            }
        }

        // DELETE removed outcomes
        BranchOutcome::where('branch_id', $request->branch_id)
            ->whereNotIn('id', $existingIds)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Branch outcomes saved successfully',
        ]);
    }

    /**
     * Delete a branch outcome
     */
    public function destroy($id)
    {
        $outcome = BranchOutcome::findOrFail($id);
        $outcome->delete();

        return response()->json([
            'success' => true,
            'message' => 'Branch outcome deleted successfully',
        ]);
    }
}