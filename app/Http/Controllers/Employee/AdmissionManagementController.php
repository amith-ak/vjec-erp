<?php

namespace App\Http\Controllers\Employee;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AdmissionCategory;
use App\Models\AdmissionEnquiry;
use App\Models\Branch;
use App\Models\ApplicantCertificate;
use App\Models\Admission;
use App\Models\CancellationReason;
class AdmissionManagementController extends Controller
{
    public function index(Request $request)
    {
        
        $query = AdmissionEnquiry::query();
        $query->with(['admission']);

        $query->with('applicantEducation'); 
        $query->with(['applicantEducation', 'entranceDetail']);

        if ($request->filled('course')) {
            $query->where('admissionFor', $request->course);
        }

        if ($request->filled('admission_category')) {
            $query->where('admission_category_id', $request->admission_category);
        }

        if ($request->filled('application_status')) {
            $query->where('applicationStatus', $request->application_status);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        if ($request->filled('applicant_id')) {
            $query->where('applicantId', 'like', '%' . $request->applicant_id . '%');
        }

        if ($request->filled('religion')) {
            $query->where('religion', 'like', '%' . $request->religion . '%');
        }

        if ($request->filled('caste')) {
            $query->where('caste', 'like', '%' . $request->caste . '%');
        }

        if ($request->filled('caste_category')) {
            $query->where('casteCategory', $request->caste_category);
        }

        if ($request->filled('parish')) {
            $query->where('parish', 'like', '%' . $request->parish . '%');
        }

        if ($request->filled('diosis')) {
            $query->where('diosis', 'like', '%' . $request->diosis . '%');
        }

        if ($request->filled('branchId')) {
            $query->where('branchId', $request->branchId);
        }
                // Gender
            if ($request->filled('gender')) {
                $query->where('gender', $request->gender);
            }

            // Admission Status
            if ($request->filled('admissionStatus')) {
                $query->where('admissionStatus', $request->admissionStatus);
            }

            // PCM Marks Range (from applicant_educations table)
            if ($request->filled('pcm_min') || $request->filled('pcm_max')) {
                $query->whereHas('applicantEducation', function ($q) use ($request) {
                    if ($request->filled('pcm_min')) {
                        $q->where('pcm', '>=', $request->pcm_min);
                    }
                    if ($request->filled('pcm_max')) {
                        $q->where('pcm', '<=', $request->pcm_max);
                    }
                });
            }

            // Exam Board / University (from applicant_educations table)
            if ($request->filled('university')) {
                $query->whereHas('applicantEducation', function ($q) use ($request) {
                    $q->where('university', 'like', '%' . $request->university . '%');
                });
            }

            if ($request->filled('entrance_type') && $request->filled('entrance_mark_min')) {
            $query->whereHas('entranceDetail', function ($q) use ($request) {
                if ($request->entrance_type == 'KEAM') {
                    $q->where('examType', 'KEAM')
                    ->where('keam_percentile', '>=', $request->entrance_mark_min);
                } elseif ($request->entrance_type == 'JEE') {
                    $q->where('examType', 'JEE')
                    ->where('nta_score', '>=', $request->entrance_mark_min);
                }
            });
        }



        
        if ($request->filled('marks_min') || $request->filled('marks_max')) {
            $query->whereHas('applicantEducation', function ($q) use ($request) {
                if ($request->filled('marks_min')) {
                    $q->where('marks', '>=', $request->marks_min);
                }
                if ($request->filled('marks_max')) {
                    $q->where('marks', '<=', $request->marks_max);
                }
            });
        }

        // Final data
        $admissions = $query->get();
        $admission_categories = AdmissionCategory::where('status', 1)->get();
        $branches = Branch::where('status', 1)->get();

        $cancellationReasons = CancellationReason::all();

        return view('employee.admission-management.index', compact('admissions', 'admission_categories', 'branches','cancellationReasons'));
    }
    public function show($id)
    {
        $applicant = AdmissionEnquiry::with([
            'viewFamily',
            'viewEducation',
            'viewAdmissionCategory',
            'viewPreference.viewOption1',
            'viewPreference.viewOption2',
            'viewPreference.viewOption3',
            'viewPreference.viewOption4',
            'viewPreference.viewOption5',
            'viewPreference.viewOption6',
            'viewPreference.viewOption7',
            'viewPreference.viewOption8',
            'viewPreference.viewOption9',
            'viewPreference.viewOption10',
            'viewEntrance',
            'viewCertificates',
            
            
        ])->findOrFail($id);
       


        return view('employee.admission-management.show', compact('applicant'));
    }
    public function print($id)
    {
        $applicant = AdmissionEnquiry::with([
            'viewAdmissionCategory',
            'viewState',
            'viewUser',
            'viewFamily',
            'viewEducation',
            'viewEntrance',
            'viewPreference.viewOption1',
            'viewPreference.viewOption2',
            'viewPreference.viewOption3',
            'viewPreference.viewOption4',
            'viewPreference.viewOption5',
            'viewPreference.viewOption6',
            'viewPreference.viewOption7',
            'viewPreference.viewOption8',
            'viewPreference.viewOption9',
            'viewPreference.viewOption10',
            'viewCertificates'
        ])->findOrFail($id);

        return view('employee.admission-management.print', compact('applicant'));
    }
    public function admit($id)
{
    $enquiree = AdmissionEnquiry::findOrFail($id);

    $certificateList = ApplicantCertificate::select('title')->distinct()->pluck('title')->toArray();

    
    $submittedCerts = ApplicantCertificate::where('admission_enquiry_id', $id)
                        ->pluck('certificate', 'title') 
                        ->toArray();

    return view('employee.admission-management.admit', compact('enquiree', 'certificateList', 'submittedCerts'));
}


    public function storeAdmission(Request $request, $id)
    {
        $request->validate([
            'admission_category' => 'required|string',
            'branch'             => 'required|string',
            'admission_number'   => 'required|string|unique:admissions,admission_number',
        ]);
         $enquiry = AdmissionEnquiry::findOrFail($id);
       

        DB::transaction(function () use ($request, $enquiry) {
            Admission::create([
                'admission_enquiry_id' =>    $enquiry->id,
                'admission_number'     =>    $request->admission_number,
                'admission_category'   =>    $request->admission_category,
                'branch'               =>    $request->branch,
                'admitted_by'          =>    auth()->id(),
            ]);

            // Update admission status
            $student = AdmissionEnquiry::findOrFail($enquiry->id);
            $student->admissionStatus = 'admitted';
            $student->save();

            // Save certificate updates
            if ($request->has('certificate_original')) {
                foreach ($request->certificate_original as $certTitle=> $value) {
                    $existing = ApplicantCertificate::firstOrNew([
                        'admission_enquiry_id' => $enquiry->id,
                        'title' => $certTitle
                    ]);

                    $existing->is_original = $value ? 1 : 0;
                    $existing->is_copy = isset($request->certificate_copy[$certTitle]) ? 1 : 0;

                    if ($request->hasFile("certificate_file.$certTitle")) {
                        $file = $request->file("certificate_file.$certTitle");
                        $path = $file->store('certificates', 'public');
                        $existing->certificate = $path;
                    }

                    $existing->save();
                }
            }
        });

        return redirect()->route('admission-management.admit', $id)->with('success', 'Student successfully admitted.');
    }
    public function showChangeQuotaForm($id)
    {
        
        $enquiry = AdmissionEnquiry::with('admission')->findOrFail($id);

    
        $admission = $enquiry->admission;

        if (!$admission) {
            return redirect()->back()->with('error', 'Admission record not found.');
        }

        $categories = AdmissionCategory::all();

        return view('employee.admission-management.change-quota', compact('enquiry', 'admission', 'categories'));
    }


    public function updateQuota(Request $request, $enquiryId)
    {
        $request->validate([
            'admission_category' => 'required|string'
        ]);

        $admission                      = Admission::where('admission_enquiry_id', $enquiryId)->firstOrFail();
        $admission->admission_category  = $request->admission_category;
        $admission->save();

        return redirect()->route('employee.admission-management.index')
            ->with('success', 'Quota updated successfully.');
    }
    public function cancel(Request $request, $id)
    {
        $request->validate([
            'reason_id' => 'required',
            'custom_reason' => 'nullable|string',
        ]);

        $enquiry = AdmissionEnquiry::findOrFail($id);

        // Only allow cancellation if currently admitted
        if ($enquiry->admissionStatus !== 'admitted') {
            return redirect()->back()->with('error', 'Only admitted students can be cancelled.');
        }
        $reasonId = $request->reason_id === 'other' ? null : $request->reason_id;
        $customReason = $request->reason_id === 'other' ? $request->custom_reason : null;

        $request->validate([
        'reason_id' => 'required',
        'custom_reason' => $request->reason_id === 'other' ? 'required|string' : 'nullable',
    ]);

    


        // Update admission status
        $enquiry->admissionStatus = 'cancelled';
        $enquiry->cancellation_reason_id =is_numeric($request->reason_id) ? $request->reason_id : null;
        $enquiry->custom_reason = $request->reason_id === 'other' ? $request->custom_reason : null;
        $enquiry->save();

        return redirect()->route('employee.admission-management.index')->with('success', 'Admission cancelled successfully.');
    }




}

