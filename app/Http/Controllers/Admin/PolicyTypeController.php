<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PolicyType;
use Yajra\DataTables\Facades\DataTables;
use RealRashid\SweetAlert\Facades\Alert;
class PolicyTypeController extends Controller
{
    //
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $policyTypes = PolicyType::all();
    
            return DataTables::of($policyTypes)
                ->addIndexColumn()
                ->addColumn('title', function ($policyType) {
                    return $policyType->title; // Display title
                })
                ->addColumn('status', function($policyType) {
                    // Toggle status link with conditional class for active/inactive
                    $toggleRoute = route('policy-types.toggle', $policyType->id); // Adjust to 'policy-types.toggle' for the toggle route
                    $badgeClass = $policyType->status == 'active' ? 'bg-success' : 'bg-danger';
                    $statusText = $policyType->status == 'active' ? 'Active' : 'Inactive';
                
                    return "<a href='{$toggleRoute}'><span class='badge {$badgeClass}'>{$statusText}</span></a>";
                })                
                ->addColumn('action', function ($policyType) {
                    $editRoute = route('policy-types.edit', $policyType->id); // Adjust to 'policy-type' if that's your resource name
                    return "<a href='{$editRoute}' class='editBranch btn btn-primary btn-sm'>Edit</a>";
                })
                ->rawColumns(['status', 'action']) // Allow HTML for status and action columns
                ->make(true);
        }
    
        return view('admin.PolicyTypes.index');
    }
    
    
public function create()
{
    // Show the form to create a new policy
    return view('admin.PolicyTypes.create');
}
public function store(Request $request)
{
    $request->validate([
        'title'             => 'required|string|max:200|unique:branches',
                
    ]);
    $requests = [
        'title'            =>  $request->title,           
        'status'           =>  'active',   
    ];
    PolicyType::create($requests);
    Alert::success('Success', 'Updated Successfully');
    return redirect()->route('policy-types.index');
}
public function show($id)
{
    // Show details for a single policy
}
public function edit($id)
{
   
    $policyType = PolicyType::findOrFail($id);
   
    return view('admin.PolicyTypes.edit', compact('policyType'));
}
public function update(Request $request, $id)
{
   
    $request->validate([
        'title' => 'required|string|max:200|unique:policy_types,title,' . $id, // Ensure unique title, excluding current policy type
    ]);
  
    $policyType = PolicyType::findOrFail($id);  
    $policyType->update([
        'title' => $request->title,
        'status' => $request->status ?? $policyType->status, // Keep current status if not provided
    ]);
  
    Alert::success('Success', 'Policy Type updated successfully');
  
    return redirect()->route('policy-types.index');
}
public function destroy($id)
{
    // Handle the deletion of a policy
}
public function toggle($id)
{
    
    $policyType         = PolicyType::findOrFail($id);    
    $policyType->status = $policyType->status == 'active' ? 'inactive' : 'active';    
    $policyType->save();   
    Alert::success('Success', 'Status updated successfully');   
    return redirect()->route('policy-types.index');
}
}