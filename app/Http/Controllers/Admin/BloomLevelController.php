<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BloomLevel;
use App\Models\CourseOutcome;
use App\Models\SubjectModule;
use App\Models\SubjectSubModule;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use RealRashid\SweetAlert\SweetAlertServiceProvider;


class BloomLevelController extends Controller
{
    public function index()
    {
        $bloom_levels = BloomLevel::all();
        return view("admin.bloomLevels.index", compact('bloom_levels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'code'  => 'required|string|max:10|unique:bloom_levels,code',
        ]);

        BloomLevel::create([
            'title' => $validated['title'],
            'code'  => strtoupper($validated['code']),
            'status' => 1,
        ]);

        return redirect()->back()->with('success', 'Bloom Level created successfully.');
    }

    public function ToggleStatus(Request $request)
    {
        $id = $request->input('id');
        $status = $request->input('status');
        $force = $request->input('force', 0);

        $request->validate([
            'id'     => 'required|exists:bloom_levels,id',
            'status' => 'required|in:0,1',
            'force'  => 'nullable|in:0,1',
        ]);

        $isUsed = SubjectModule::where('bloom_level_id', $id)->exists();

        if ($isUsed && !$force) {
            return response()->json([
                'used' => true,
                'message' => 'This Bloom Level is already used. Do you want to continue?'
            ]);
        }

        $bloom = BloomLevel::findOrFail($id);
        $bloom->status = $status == 1 ? 1 : 0;
        $bloom->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully'
        ]);
    }
    public function edit(BloomLevel $bloom_level)
    {
        return response()->json($bloom_level);
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:200'
        ]);

        $bloom = BloomLevel::findOrFail($id);

        $bloom->update([
            'title' => $request->title,
            'code'  => $request->code,
        ]);

        return redirect()->back()->with('success', 'Updated successfully');
    }
    public function destroy(Request $request, $id)
    {
        $force = $request->input('force', 0);

        $bloom = BloomLevel::findOrFail($id);

        $isUsed = CourseOutcome::where('bloom_level_id', $id)->exists();

        // 🚫 If used and NOT forced
        if ($isUsed && !$force) {
            return response()->json([
                'used' => true,
                'message' => 'This Bloom Level is already used. Do you want to delete anyway?'
            ]);
        }

        // ✅ Force delete (or normal delete)
        $bloom->delete();

        return response()->json([
            'success' => true,
            'message' => 'Deleted successfully'
        ]);
    }
}
