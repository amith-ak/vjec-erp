<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicBatch;
use App\Models\Degree;
use App\Models\Scheme;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class SchemeController extends Controller
{

    public function index()
    {
        $schemes = Scheme::with('academicBatches')->get();
        $degrees = Degree::where('status', 1)->get();
        return view('admin.schemes.index', compact('schemes', 'degrees'));
    }


    public function create()
    {
        return view('admin.schemes.create');
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'degree_id' => 'required|exists:degrees,id',
                'title' => ['required', 'string', 'max:255', 'regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s\-]+$/', Rule::unique('schemes')->where(function ($query) use ($request) {
                    return $query->where('degree_id', $request->degree_id);
                }),],
                'effectiveYear' => 'required|digits:4|integer|min:1901|max:2155',
            ],
            [
                'degree_id.required' => 'The degree field is required.',
                'degree_id.exists' => 'The selected degree is invalid.',
                'effectiveYear.digits' => 'Effective year must be a 4-digit year (e.g., 2024).',
                'effectiveYear.min'    => 'Effective year must be between 1901 and 2155.',
                'effectiveYear.max'    => 'Effective year must be between 1901 and 2155.',
            ]
        );

        $scheme  =  new Scheme();
        $scheme->degree_id = $request->degree_id;
        $scheme->title = $request->title;
        $scheme->effectiveYear = $request->effectiveYear;
        $scheme->status = 1;
        $scheme->save();
        Alert::success('Success', 'Scheme created successfully');
        return redirect('admin/scheme');
    }
    public function toggleStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:schemes,id',
            'status' => 'required|boolean'
        ]);

        $scheme = Scheme::findOrFail($request->id);

        //  If trying to INACTIVATE
        if ($request->status == 0) {

            $hasOngoingBatch = AcademicBatch::where('scheme_id', $scheme->id)
                ->where('status', 1) // 1 = Active / Ongoing batch
                ->exists();

            if ($hasOngoingBatch) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot inactivate this scheme because it is associated with an ongoing batch.'
                ], 422);
            }
        }

        //  Update status
        $scheme->update([
            'status' => $request->status
        ]);

        return response()->json([
            'success' => true,
            'message' => $request->status
                ? 'Scheme activated successfully.'
                : 'Scheme inactivated successfully.'
        ]);
    }
    public function edit(Scheme $scheme)
    {
        $degrees = Degree::all();
        return view('admin.schemes.edit', compact('scheme', 'degrees'));
    }

    public function update(Request $request, Scheme $scheme)
    {
      $request->validate(
            [
                'degree_id' => 'required|exists:degrees,id',
                'title' => ['required', 'string', 'max:255', 'regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s\-]+$/', Rule::unique('schemes')->where(function ($query) use ($request) {
                    return $query->where('degree_id', $request->degree_id);
                }),],
                'effectiveYear' => 'required|digits:4|integer|min:1901|max:2155',
            ],
            [
                'degree_id.required' => 'The degree field is required.',
                'degree_id.exists' => 'The selected degree is invalid.',
                'effectiveYear.digits' => 'Effective year must be a 4-digit year (e.g., 2024).',
                'effectiveYear.min'    => 'Effective year must be between 1901 and 2155.',
                'effectiveYear.max'    => 'Effective year must be between 1901 and 2155.',
            ]
        );
        $scheme->update($request->only(['degree_id', 'title', 'effectiveYear']));

        Alert::success('Success', 'Scheme updated successfully');
        return redirect('admin/scheme');
    }


    public function destroy(Scheme $scheme)
    {
        $scheme->batches()->delete(); // delete batches first
        $scheme->delete();            // then scheme

        Alert::success(
            'Success',
            'Scheme and its associated batches deleted successfully'
        );

        return redirect('admin/scheme');
    }
}
