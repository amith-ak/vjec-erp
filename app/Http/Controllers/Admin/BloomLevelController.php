<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BloomLevel;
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
        $request->validate([
            'id'     => 'required|exists:bloom_levels,id',
            'status' => 'required|boolean',
            'force'  => 'nullable|boolean',
        ]);

        $isUsed = SubjectSubModule::where('bloom_level_id', $request->id)->exists();

        //  If used and NOT forced → ask confirmation
        if ($isUsed && !$request->force) {
            return response()->json([
                'used' => true,
                'message' => 'This Bloom Level is already used. Do you want to continue?'
            ]);
        }

        //  Proceed update (normal or forced)
        $bloom = BloomLevel::findOrFail($request->id);
        $bloom->status = $request->status;
        $bloom->save();

        return response()->json(['success' => true]);
    }
    public function edit(BloomLevel $bloom_level)
    {
        return response()->json($bloom_level);
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'code'  => 'required|in:KL1,KL2,KL3,KL4,KL5,KL6|unique:bloom_levels,code,' . $id,
        ]);

        $bloom = BloomLevel::findOrFail($id);

        $bloom->update([
            'title' => $request->title,
            'code'  => $request->code,
        ]);

        return redirect()->back()->with('success', 'Updated successfully');
    }
    public function destroy(BloomLevel $bloom)
    {
        $isUsed = SubjectSubModule::where('bloom_level_id', $bloom->id)
            ->where('status', 1) // optional if you track active usage
            ->exists();

        if ($isUsed) {
            Alert::warning(
                'Action Blocked',
                'Cannot delete this Bloom Level. It is already used in modules.'
            );
            return back();
        }

        $bloom->delete();

        Alert::success('Success', 'Bloom Level deleted successfully');
        return back();
    }
}
