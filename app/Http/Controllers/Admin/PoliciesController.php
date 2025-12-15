<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Policy;
use App\Models\PolicyType;
use Yajra\DataTables\Facades\DataTables;
use RealRashid\SweetAlert\Facades\Alert;

class PoliciesController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $policies = Policy::with('policyType')->get();
    
            return DataTables::of($policies)
                ->addIndexColumn()
                ->addColumn('policy_type', function ($policy) {
                    return $policy->policyType->title;
                })
                ->addColumn('policy', function ($policy) {
                    return $policy->policy;
                })
                ->addColumn('status', function ($policy) {
                    $toggleRoute = route('policies.toggle', $policy->id);
                    $badgeClass = $policy->status == 'active' ? 'bg-success' : 'bg-danger';
                    $statusText = $policy->status == 'active' ? 'Active' : 'Inactive';
    
                    return "<a href='{$toggleRoute}'><span class='badge {$badgeClass}'>{$statusText}</span></a>";
                })
                ->addColumn('action', function ($policy) {
                    $editRoute = route('policies.edit', $policy->id);
                    $deleteRoute = route('policies.destroy', $policy->id);
                    $uploadRoute = route('policies.upload', $policy->id);
                    $viewDocumentRoute = $policy->document_path ? asset($policy->document_path) : '#';
    
                    $viewButtonDisabled = $policy->document_path ? '' : 'disabled';
    
                    return "
                        <div class='d-flex flex-wrap gap-2'>
                            <a href='{$editRoute}' class='btn btn-primary btn-sm' title='Edit Policy'>
                                <i class='fas fa-edit'></i>
                            </a>
                            <form action='{$deleteRoute}' method='POST' style='display:inline-block;' onsubmit='return confirm(\"Are you sure you want to delete this policy?\");'>
                                " . csrf_field() . "
                                " . method_field('DELETE') . "
                                <button type='submit' class='btn btn-danger btn-sm' title='Delete Policy'>
                                    <i class='fas fa-trash'></i>
                                </button>
                            </form>
                            <a href='{$uploadRoute}' class='btn btn-warning btn-sm' title='Upload Document'>
                                <i class='fas fa-upload'></i>
                            </a>
                            <a href='{$viewDocumentRoute}' target='_blank' class='btn btn-info btn-sm {$viewButtonDisabled}' title='View Document'>
                                <i class='fas fa-eye'></i>
                            </a>
                        </div>
                    ";
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }
    
        return view('admin.policies.index');
    }
    
    

    public function create()
    {
        $policyTypes = PolicyType::all();
        return view('admin.policies.create', compact('policyTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'policy_type_id' => 'required|exists:policy_types,id',
            'policy' => 'required|string|min:3|unique:policies',
        ]);

        Policy::create([
            'policy_type_id' => $request->policy_type_id,
            'policy' => $request->policy,
            'status' => 'active',
        ]);

        Alert::success('Success', 'Policy created successfully');
        return redirect()->route('policies.index');
    }

    public function edit($id)
    {
        $policy = Policy::findOrFail($id);
        $policyTypes = PolicyType::all();
        return view('admin.policies.edit', compact('policy', 'policyTypes'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'policy_type_id' => 'required|exists:policy_types,id',
            'policy' => 'required|string|max:200|unique:policies,policy,' . $id,
        ]);

        $policy = Policy::findOrFail($id);
        $policy->update([
            'policy_type_id' => $request->policy_type_id,
            'policy' => $request->policy,
            'status' => $request->status ?? $policy->status,
        ]);

        Alert::success('Success', 'Policy updated successfully');
        return redirect()->route('policies.index');
    }

    public function toggle($id)
    {
        $policy = Policy::findOrFail($id);
        $policy->status = $policy->status == 'active' ? 'inactive' : 'active';
        $policy->save();

        Alert::success('Success', 'Status updated successfully');
        return redirect()->route('policies.index');
    }

    public function destroy($id)
    {
        $policy = Policy::findOrFail($id);
        $policy->delete();

        Alert::success('Success', 'Policy deleted successfully');
        return redirect()->route('policies.index');
    }

    public function upload($id)
    {
    $policy = Policy::findOrFail($id);
    return view('admin.policies.upload', compact('policy'));
    }

    public function storeUpload(Request $request, $id)
    {
        // Debug to confirm request data
        // dd($request->all(), $request->file('document'), $request->hasFile('document'));

        // Validate the uploaded file
        $request->validate([
            'document' => 'required|mimes:pdf,doc,docx,jpeg,png,webp,svg|max:2048',
        ]);

        // Find the policy by ID
        $policy = Policy::findOrFail($id);

        // Retrieve the uploaded file
        $file = $request->file('document');

        // Generate a custom file name using the ID and the original file name
        $originalName = $file->getClientOriginalName(); // Original name of the file
        $fileExtension = $file->getClientOriginalExtension(); // Extract the file extension
        $customFileName = $id . '_uploaded_' . pathinfo($originalName, PATHINFO_FILENAME) . '.' . $fileExtension;

        // Define the custom storage path
        $destinationPath = public_path('polices'); // Path to 'public/polices'

        // Ensure the directory exists
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true); // Create the directory if it doesn't exist
        }

        // Move the uploaded file to the custom path
        $file->move($destinationPath, $customFileName);

        // Save the file path in the database
        $filePath = 'polices/' . $customFileName; // Relative path to the file
        $policy->document_path = $filePath;
        $policy->save();

        // Redirect back with a success message
        return redirect()->route('policies.index')->with('success', 'Document uploaded successfully.');
    }
    
    

}
