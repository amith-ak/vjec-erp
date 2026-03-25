<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ModuleCO;
use App\Models\CourseOutcome;
use App\Models\SubjectModule;
use Illuminate\Http\Request;

class ModuleCOController extends Controller
{
    public function getCourseOutcomes(Request $request)
    {
        $subjectId = $request->input('subject_id');

        if (!$subjectId) {
            return response()->json([], 400); // Bad request if no subject ID
        }

        $cos = CourseOutcome::where('status', 1)
            ->where('subject_id', $subjectId) // filter by subject
            ->get();

        return response()->json($cos);
    }
    public function getModuleCOs($moduleId)
    {
        if (!$moduleId) {
            return response()->json([], 400);
        }

        $moduleCOs = ModuleCO::where('module_id', $moduleId)->get();

        return response()->json($moduleCOs);
    }
    public function storeOrUpdate(Request $request)
    {
        $moduleId = $request->module_id;
        $forms = $request->forms;

        //  Get subject_id from subject_modules table
        $module = SubjectModule::find($moduleId);

        if (!$module) {
            return response()->json(['message' => 'Invalid module'], 422);
        }

        $subjectId = $module->subject_id;

        //  Validate CO belongs to this subject
        foreach ($forms as $form) {
            $valid = CourseOutcome::where('id', $form['course_outcome_id'])
                ->where('subject_id', $subjectId)
                ->exists();

            if (!$valid) {
                return response()->json([
                    'message' => 'Selected CO does not belong to this subject'
                ], 422);
            }
        }

        //  Weightage check
        $totalWeightage = array_sum(array_column($forms, 'weightage'));

        if ($totalWeightage > 100) {
            return response()->json([
                'message' => 'Total weightage cannot exceed 100%'
            ], 422);
        }

        $submittedCOs = [];

        foreach ($forms as $form) {
            $submittedCOs[] = $form['course_outcome_id'];

            ModuleCO::updateOrCreate(
                [
                    'module_id' => $moduleId,
                    'course_outcome_id' => $form['course_outcome_id'],
                ],
                [
                    'weightage' => $form['weightage'],
                ]
            );
        }

        //  Delete removed COs
        ModuleCO::where('module_id', $moduleId)
            ->whereNotIn('course_outcome_id', $submittedCOs)
            ->delete();

        return response()->json(['message' => 'CO assignments saved successfully!']);
    }
    public function destroy($id)
    {
        $moduleCO = ModuleCO::findOrFail($id);
        $moduleCO->delete();
        return response()->json(['success' => true, 'message' => 'Deleted successfully']);
    }
}
