<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompletnesStatus;
use App\Models\Degree;
use App\Models\Employee;
use App\Models\EmployeeQualification;
use App\Models\Qualification;

use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Validation\Rule;

class EmployeeQualificationController extends Controller
{

    public function store(Request $request, $id)
    {

        $employee  =  Employee::find($id);
        $request->validate([
            'stream'           =>  'required|string|max:200',
            'institution'      =>  'required|string|max:200',
            'degree_id'        =>  'required|numeric',
            'qualification_id' =>  'required|numeric',
            'university'       =>  'nullable|string|max:200',
            'regYear'          => 'required|digits:4|integer|min:1900|max:' . date('Y'),
            'passingYear'      => 'nullable|digits:4|integer|min:1900|max:' . date('Y') . '|after:regYear',
            'priority' => [
                'nullable',
                'integer',
                'min:1',
                'max:100',
                Rule::unique('employee_qualifications')->where(function ($query) use ($employee) {
                    return $query->where('employee_id', $employee->id);
                }),
            ],
            'remarks'          =>  'nullable|string|max:500',
            'certificate'      =>  'nullable|file|mimes:doc,pdf,docx,jpeg,png,jpg|max:2048',
            'percentage'       => 'nullable|numeric|min:0|max:100',
        ]);
        $qualification                    =  new EmployeeQualification;
        $qualification->employee_id       =  $employee->id;
        $qualification->stream            =  $request->stream;
        $qualification->institution       =  $request->institution;
        $qualification->degree_id         =  $request->degree_id;
        $qualification->qualification_id  =  $request->qualification_id;
        $qualification->university        =  $request->university;
        $qualification->registrationYear  =  $request->regYear;
        $qualification->yearOfPassing     = $request->passingYear;
        $qualification->priority          =  $request->priority;
        $qualification->remarks           =  $request->remarks;
        $qualification->grade             =  $request->grade;
        $qualification->percentage        =  $request->percentage;
        $qualification->certificate       =  0;
        $qualification->save();
        if ($request->hasFile('certificate')) {
            $image           =    $request->file('certificate');
            $imagename1      =    'employeeQualification_' . $employee->id . '_image.' . $image->getClientOriginalExtension();
            $destinationpath =    public_path('/qualifications/');
            $image->move($destinationpath, $imagename1);
            $qualification->certificate   =    "/qualifications/" . $imagename1;
            $qualification->save();
        }
        if (CompletnesStatus::where('employee_id', $employee->id)->where('title', "qualifications")->exists()) {
            $completnesStatus = CompletnesStatus::where('employee_id', $employee->id)->where('title', "qualifications")->first();
        } else {
            $completnesStatus = new CompletnesStatus();
        }
        $completnesStatus->employee_id     = $employee->id;
        $completnesStatus->title   = "qualifications";
        $completnesStatus->status  = 1;
        $completnesStatus->save();
        Alert::success('Success', 'Created Successfully');
        return redirect('admin/employees/' . $employee->id);
    }
    public function editDegree($id)
    {
        $empQualification   =   EmployeeQualification::find($id);

        $employee           =   Employee::find($empQualification->employee_id);
        $qualifications     =   Qualification::where('status', 1)->get();
        $degrees            =   Degree::where('qualification_id', $empQualification->qualification_id)->get();
        $startYear = 1960;
        return view('admin.employee.edit-qualification', compact('empQualification', 'qualifications', 'employee', 'startYear', 'degrees'));
    }
    public function update(Request $request, $id)
    {

        $qualification = EmployeeQualification::findOrFail($id);
        $request->validate([
            'stream'           =>  'required|string|max:200',
            'institution'      =>  'required|string|max:200',
            'degree_id'        =>  'required|numeric',
            'qualification_id' =>  'required|numeric',
            'university'       =>  'nullable|string|max:200',
            'regYear'          =>  'required|digits:4|integer|min:1900|max:' . date('Y'),
            'passingYear'      =>  'nullable|digits:4|integer|min:1900|max:' . date('Y') . '|after:regYear',

            'remarks'          =>  'nullable|string|max:500',
            'certificate'      =>  'nullable|file|mimes:doc,pdf,docx,jpeg,png,jpg|max:2048',
            'percentage'       =>  'nullable|numeric|min:0|max:100',
            'grade'            => ['nullable', 'regex:/^([A-Z]\+?|[0-9]+(\.[0-9]+)?)$/']
        ]);
        $qualification->stream            =  $request->stream;
        $qualification->institution       =  $request->institution;
        $qualification->degree_id         =  $request->degree_id;
        $qualification->qualification_id  =  $request->qualification_id;
        $qualification->university        =  $request->university;
        $qualification->registrationYear  =  $request->regYear;
        $qualification->yearOfPassing     =  $request->passingYear;
        $qualification->priority          =  $request->priority;
        $qualification->remarks           =  $request->remarks;
        $qualification->grade             =  $request->grade;
        $qualification->percentage        =  $request->percentage;
        $qualification->save();
        if ($request->certificate) {
            if ($request->hasFile('certificate')) {

                if ($qualification->certificate) {

                    $oldFile = public_path($qualification->certificate);

                    if (file_exists($oldFile)) {
                        unlink($oldFile);
                    }
                }

                $file = $request->file('certificate');

                $filename = 'employeeQualification_' . $qualification->employee_id . '_' . time() . '.' . $file->getClientOriginalExtension();

                $destination = public_path('qualifications');

                $file->move($destination, $filename);

                $qualification->certificate = 'qualifications/' . $filename;

                $qualification->save();
            }
        }
        if (CompletnesStatus::where('employee_id', $qualification->employee_id)->where('title', "qualifications")->exists()) {
            $completnesStatus = CompletnesStatus::where('employee_id', $qualification->employee_id)->where('title', "qualifications")->first();
        } else {
            $completnesStatus = new CompletnesStatus();
        }
        $completnesStatus->employee_id     = $qualification->employee_id;
        $completnesStatus->title   = "qualifications";
        $completnesStatus->status  = 1;
        $completnesStatus->save();
        Alert::success('Success', 'Updated Successfully');
        return redirect('admin/employees/' . $qualification->employee_id);
    }
    public function deleteQualification($id)
    {
        $qualification = EmployeeQualification::findOrFail($id);

        // Delete certificate file if exists
        if (!empty($qualification->certificate) && $qualification->certificate != '0') {

            $filePath = public_path($qualification->certificate);

            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // Delete record
        $qualification->delete();

        return redirect()->back()->with('success', 'Qualification deleted successfully.');
    }
}
