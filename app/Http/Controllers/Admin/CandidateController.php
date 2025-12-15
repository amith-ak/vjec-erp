<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CandidateController extends Controller
{
   
    public function Index(Request $request)
{
    if ($request->ajax()) {
        // Eager load relationships to avoid N+1 queries
        $candidates = Candidate::with('viewEducations', 'viewExperience', 'viewPublications', 'viewDepartment', 'viewDesignation')->get();

        return DataTables::of($candidates)
            ->addIndexColumn()

            // Concatenate name fields
            ->addColumn('name', function ($candidate) {
                return $candidate->firstName . ' ' . ($candidate->middleName ? $candidate->middleName . ' ' : '') . $candidate->lastName;
            })

            // Department column
            ->addColumn('department', function ($candidate) {
                return $candidate->viewDepartment->title ?? 'N/A'; // Safe null check for department title
            })

            // Designation column
            ->addColumn('designation', function ($candidate) {
                return $candidate->viewDesignation->title ?? 'N/A'; // Safe null check for designation title
            })

            // Education column - handling multiple education records
            ->addColumn('Education', function ($candidate) {
                if ($candidate->viewEducations->isNotEmpty()) {
                    return $candidate->viewEducations->map(function($education) {
                        return $education->degree . ' from ' . $education->institution;
                    })->implode('<br>'); // Join education records with line breaks
                } else {
                    return 'No education records';
                }
            })

           
            ->addColumn('created_at', function ($candidate) {               
                return $candidate->created_at;
            })

            // Contact Details column - Email and Phone concatenated
            ->addColumn('Contact Details', function ($candidate) {
                return $candidate->email . ' | ' . $candidate->phoneNumber;
            })

           

            // Address column - concatenating address fields
            ->addColumn('Address', function ($candidate) {
                return implode(' | ', array_filter([
                    $candidate->addressLine1,
                    $candidate->addressLine2,
                    $candidate->addressLine3, // Ensure the correct address fields are used
                    $candidate->city,                   
                    $candidate->viewState->title ?? 'N/A',
                    $candidate->zipcode
                ]));
            })

            // Status column with action links
            ->addColumn('status', function($candidate) {
                if ($candidate->status == 1) {
                    return '<a href=""><span class="badge bg-success">Active</span></a>';
                } else {
                    return '<a href=""><span class="badge bg-danger">Inactive</span></a>';
                }
            })

            // Action buttons column
            ->addColumn('action', function ($candidate) {
                return '<a href="'.route('candidates.edit', $candidate->id).'" class="editBranch btn btn-primary btn-sm">Edit</a>';
            })

            // Mark columns that should render raw HTML
            ->rawColumns(['status', 'action', 'Education'])

            ->make(true);
    }

    return view('admin.candidate.index');
}

}
