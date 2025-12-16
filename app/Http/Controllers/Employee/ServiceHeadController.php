<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\MaterialRequest;
use App\Models\PurchaseRequest;
use App\Models\RequestType;
use Illuminate\Http\Request;   

class ServiceHeadController extends Controller
{
    public function index($type)
    {
        // Find the request_type by name (like 'electrical')
        $requestType = RequestType::where('name', $type)->first();

        if (!$requestType) {
            return redirect()->back()->with('error', 'Invalid Service Head type');
        }

        // Get all material requests for this service head
        $materialRequests = MaterialRequest::where('request_type_id', $requestType->id)
            ->where('status', 'pending')
            ->get();

        // Get all purchase requests for this service head
        $purchaseRequests = PurchaseRequest::where('request_type_id', $requestType->id)
            ->where('status', 'pending')
            ->get();

        return view('employee.service_head.index', compact('materialRequests', 'purchaseRequests', 'requestType'));
    }

    public function approve(Request $request, $type, $id)
    {
        if ($type === 'material') {
            $req = MaterialRequest::findOrFail($id);
        } else {
            $req = PurchaseRequest::findOrFail($id);
        }

        $req->status = 'pending_hod'; // forward to HOD
        $req->approved_by = Auth::id();
        $req->approval_comment = $request->comment; // save popup comment
        $req->save();

        return response()->json(['success' => true, 'message' => 'Request approved and forwarded to HOD']);
    }

    public function reject($id, $type)
    {
        if ($type === 'material') {
            $req = MaterialRequest::findOrFail($id);
        } else {
            $req = PurchaseRequest::findOrFail($id);
        }

        $req->status = 'rejected_service_head';
        $req->approved_by = Auth::id();
        $req->save();

        return back()->with('error', 'Request rejected');
    }
}
