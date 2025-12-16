<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\RequestApproval;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApprovalController extends Controller
{
    public function index()
    {
        // fetch approvals assigned to this logged-in user
        $approvals = RequestApproval::where('approver_id', Auth::id())->where('status','pending')->get();
        return view('employee.approvals.index', compact('approvals'));
    }

    public function approve($id)
    {
        $approval = RequestApproval::findOrFail($id);
        $approval->update(['status'=>'approved']);
        return back()->with('success','Request approved');
    }

    public function reject(Request $request, $id)
    {
        $approval = RequestApproval::findOrFail($id);
        $approval->update([
            'status'=>'rejected',
            'remarks'=>$request->remarks,
        ]);
        return back()->with('error','Request rejected');
    }
}
