<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DegreeSemester;
use App\Models\Degree;
use App\Models\Semester;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use RealRashid\SweetAlert\Facades\Alert;

class DegreeSemesterController extends Controller
{


public function index(Request $request)
{
    if ($request->ajax()) {

        $degreeSemesters = DegreeSemester::with(['degree', 'semester'])->get();

        return DataTables::of($degreeSemesters)
            ->addIndexColumn()

            ->addColumn('degree', function ($row) {
                return $row->degree->title ?? 'N/A';
            })

            ->addColumn('semester', function ($row) {
                return $row->semester->title ?? 'N/A';
            })

            ->addColumn('status', function ($row) {
                $checked = $row->status == 1 ? 'checked' : '';
                $text    = $row->status == 1 ? 'Active' : 'Inactive';

                return '
                    <label class="switch">
                        <input type="checkbox" 
                            class="switch-input status-toggle" 
                            data-id="'.$row->id.'" '.$checked.'>
                        <span class="switch-toggle-slider"></span>
                        <span class="switch-label">'.$text.'</span>
                    </label>
                ';
            })

            ->addColumn('action', function ($row) {

                $edit = '<a href="'.route('degree-semesters.edit', $row->id).'" 
                            class="btn btn-sm btn-primary me-1">
                            Edit
                        </a>';

                $delete = '
                    <form action="'.route('degree-semesters.destroy', $row->id).'" 
                          method="POST" 
                          style="display:inline-block"
                          onsubmit="return confirm(\'Are you sure?\')">
                        '.csrf_field().'
                        '.method_field('DELETE').'
                        <button class="btn btn-sm btn-danger">
                            Delete
                        </button>
                    </form>
                ';

                return $edit . $delete;
            })

            ->rawColumns(['status', 'action'])
            ->make(true);
    }

    return view('admin.degreeSemesters.index');
}

 
    public function create()
    {
        $degrees   = Degree::where('status', 1)->get();
        $semesters = Semester::all();

        return view('admin.degreeSemesters.create', compact('degrees', 'semesters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'degree_id'   => 'required|exists:degrees,id',
            'semester_id' => 'required|exists:semesters,id',
        ]);

        DegreeSemester::create([
            'degree_id'   => $request->degree_id,
            'semester_id' => $request->semester_id,
            'status'      => 1,
        ]);

    
        Alert::success('Success', 'Degree Semester created successfully');
        return redirect('admin/degree-semesters');
    }

    public function edit($id)
    {
        $degreeSemester = DegreeSemester::findOrFail($id);
        $degrees   = Degree::where('status', 1)->get();
        $semesters = Semester::all();

        return view('admin.degreeSemesters.edit', compact(
            'degreeSemester',
            'degrees',
            'semesters'
        ));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'degree_id'   => 'required|exists:degrees,id',
            'semester_id' => 'required|exists:semesters,id',
        ]);

        $degreeSemester = DegreeSemester::findOrFail($id);

        $degreeSemester->update([
            'degree_id'   => $request->degree_id,
            'semester_id' => $request->semester_id,
        ]);

        Alert::success('Success', 'Degree Semester updated successfully');
        return redirect('admin/degree-semesters');
    }

    /**
     * Remove the specified degree semester
     */
    public function destroy($id)
    {
        DegreeSemester::findOrFail($id)->delete();


        Alert::success('Success', 'Degree Semester deleted successfully');
        return redirect('admin/degree-semesters');
    }

    /**
     * Toggle status (AJAX)
     */
public function toggleStatus(Request $request)
{
    try {
        $degreeSemester = DegreeSemester::findOrFail($request->id);

        $degreeSemester->status = $degreeSemester->status == 1 ? 0 : 1;
        $degreeSemester->save();

        return response()->json([
            'success' => true,
            'status'  => $degreeSemester->status
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Update failed'
        ], 500);
    }
}
}