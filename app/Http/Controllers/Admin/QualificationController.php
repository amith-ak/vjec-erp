<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Degree;
use App\Models\Qualification;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class QualificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function Index(Request $request)
    {
        $qualifications = Qualification::all();

        return view('admin.qualifications.index', compact('qualifications'));
    }
    public function toggleStatus(Request $request)
    {
        $request->validate([
            'id'     => 'required|exists:qualifications,id',
            'status' => 'required|boolean'
        ]);

        // If trying to INACTIVATE (status = 0)
        if ($request->status == 0) {

            $hasActiveDegree = Degree::where('qualification_id', $request->id)
                ->where('status', 1)
                ->exists();

            if ($hasActiveDegree) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot inactivate qualification. Active degrees are linked to this qualification.'
                ], 422);
            }
        }

        Qualification::where('id', $request->id)
            ->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully'
        ]);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.qualifications.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validateWithBag('createQualification', [
            'title' => 'required|string|max:200|regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s().&-]+$/'
        ], [
            'title.regex' => 'The title must contain at least one letter.'
        ]);
        $requests = [
            'title'            =>  $request->title,
            'status'           =>  1,
        ];
        Qualification::create($requests);
        Alert::success('Success', 'Qualification Added Successfully');
        return redirect()->route('qualifications.index');
    }

    public function update(Request $request, Qualification $qualification)
    {
        $request->validate([
            'title' => 'required|string|max:200|unique:branches|regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s()]+$/'
        ], [
            'title.regex' => 'The title must contain at least one letter.'
        ]);

        $qualification->update([
            'title' => $request->title,
        ]);

        Alert::success('Success', 'Qualification updated successfully');

        return back()->with('editQualificationId', $qualification->id);
    }
    public function destroy(Qualification $qualification)
    {
        $isUsed = Degree::where('qualification_id', $qualification->id)
            ->where('status', 1)
            ->exists();

        if ($isUsed) {
            Alert::warning(
                'Action Blocked',
                'Cannot delete this qualification. Active degrees are linked.'
            );
            return back();
        }

        $qualification->delete();

        Alert::success('Success', 'Qualification deleted successfully');
        return back();
    }
}
