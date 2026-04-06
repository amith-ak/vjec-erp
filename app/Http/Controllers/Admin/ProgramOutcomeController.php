<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramOutcome;
use App\Models\Degree;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProgramOutcomeController extends Controller
{
    public function getPOs($degreeId)
    {
        return ProgramOutcome::where('degree_id', $degreeId)->get();
    }

    public function store(Request $request)
    {
        //  Basic validation only
        $request->validate([
            'degree_id' => 'required|exists:degrees,id',
            'forms' => 'required|array',
            'forms.*.code' => 'required|string|max:50',
            'forms.*.title' => 'required|string|max:255',
        ], [
            'forms.*.code.required' => 'Code is required',
        ]);

        //  CHECK duplicate inside request (ONE TIME)
        $codes = array_column($request->forms, 'code');

        if (count($codes) !== count(array_unique($codes))) {
            return response()->json([
                'errors' => [
                    'code' => ['Code is already taken']
                ]
            ], 422);
        }

        //  CHECK duplicate in DB (ONE TIME)
        foreach ($request->forms as $form) {

            $query = ProgramOutcome::where('degree_id', $request->degree_id)
                ->where('code', $form['code']);

            // ignore current record (update case)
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

        // SAVE DATA
        $existingIds = [];

        foreach ($request->forms as $form) {

            if (!empty($form['id'])) {

                $po = ProgramOutcome::find($form['id']);

                if ($po) {
                    $po->update([
                        'code' => $form['code'],
                        'title' => $form['title'],
                        'description' => $form['description'] ?? null,
                    ]);

                    $existingIds[] = $po->id;
                }
            } else {

                $po = ProgramOutcome::create([
                    'degree_id' => $request->degree_id,
                    'code' => $form['code'],
                    'title' => $form['title'],
                    'description' => $form['description'] ?? null,
                ]);

                $existingIds[] = $po->id;
            }
        }

        // DELETE removed
        ProgramOutcome::where('degree_id', $request->degree_id)
            ->whereNotIn('id', $existingIds)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Program Outcomes saved successfully'
        ]);
    }
    public function destroy($id)
    {
        ProgramOutcome::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Deleted successfully'
        ]);
    }
}
