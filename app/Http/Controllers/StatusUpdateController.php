<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class StatusUpdateController extends Controller
{
    /**
     * Update the status of any model record.
     *
     * @param \Illuminate\Http\Request $request
     * @param string $model The model to update (passed from the route)
     * @param int $id The ID of the record
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $model, $id)
    {
        // Validate the incoming request
        $request->validate([
            'status' => 'required|boolean', // Expecting status to be either 0 or 1
        ]);

        try {
            // Dynamically resolve the model class from the route parameter
            $modelClass = "App\\Models\\" . ucfirst($model);

            // Ensure the model class exists
            if (!class_exists($modelClass)) {
                return response()->json(['error' => 'Invalid model provided.'], 400);
            }

            // Find the record by ID
            $record = $modelClass::findOrFail($id);

            // Update the status
            $record->status = $request->input('status');
            $record->save();

            return response()->json(['message' => 'Status updated successfully.'], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Record not found.'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred while updating status.'], 500);
        }
    }
}
