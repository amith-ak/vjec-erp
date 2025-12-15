<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompletnesStatus;
use App\Models\Degree;
use App\Models\Employee;
use App\Models\EmployeeQualification;
use App\Models\Qualification;

use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert ;

class EmployeeQualificationController extends Controller
{
   public function create($id)
   {
    $startYear = 1960;
    $employee           =   Employee::find($id);
    $qualifications     =   Qualification::where('status',1)->get();
    return view('admin.employee.add-qualification',compact('qualifications','employee','startYear'));
    }
    public function getDegrees($qualification_id)
    {       
        $degrees = Degree::where('qualification_id', $qualification_id)->pluck('title', 'id');
        return response()->json($degrees);
    }
    public function store(Request $request,$id)
    {  
       
       $employee  =  Employee::find($id); 
      
             
        $request->validate([            
            'stream'           =>  'required|string|max:200',  
            'institution'      =>  'required|string|max:200',  
            'degree_id'        =>  'required|numeric', 
            'qualification_id' =>  'required',            
            'university'       =>  'nullable',  
            'regYear'          =>  'required|string|max:200', 
            'passingYear'      =>  'nullable|string|max:200', 
            'priority'         =>  'required|string|max:200',  
            'remarks'          =>  'nullable|string|max:200', 
            'certificate'      =>  'nullable|mimes:doc,pdf,docx,jpeg,png,jpg',                        
             ]); 
                $qualification    =   new EmployeeQualification;
                $qualification->employee_id       =  $employee->id;               
                $qualification->stream            =  $request->stream;
                $qualification->institution       =  $request->institution;
                $qualification->degree_id         =  $request->degree_id;
                $qualification->qualification_id  =  $request->qualification_id; 
                $qualification->university        =  $request->university;    
                $qualification->registrationYear  =  $request->regYear;    
                $qualification->priority          =  $request->priority;
                $qualification->remarks           =  $request->remarks;
                $qualification->grade             =  $request->grade;
                $qualification->percentage        =  $request->percentage;
                $qualification->certificate       =  0;
                $qualification->save();
                if ($request->hasFile('certificate')) 
                    {
                        $image           =    $request->file('certificate');
                        $imagename1      =    'employeeQualification_'.$employee->id.'_image.'.$image->getClientOriginalExtension();
                        $destinationpath =    public_path('/qualifications/');
                        $image->move($destinationpath,$imagename1);
                        $qualification->certificate   =    "/qualifications/".$imagename1;
                        $qualification->save();
                    }
                    if(CompletnesStatus::where('employee_id',$employee->id)->where('title',"qualifications")->exists())
                    {
                       $completnesStatus = CompletnesStatus::where('employee_id',$employee->id)->where('title',"qualifications")->first();
                    }
                    else
                    {
                       $completnesStatus = new CompletnesStatus();
                    }
                    $completnesStatus->employee_id     = $employee->id;
                    $completnesStatus->title   = "qualifications";
                    $completnesStatus->status  = 1;
                    $completnesStatus->save();
                    Alert::success('Success', 'Created Successfully');
                    return redirect('admin/employees/'.$employee->id);  
            

    }
    public function editDegree($id)
    {
        $empQualification   =   EmployeeQualification::find($id);
     
        $employee           =   Employee::find($empQualification->employee_id);
        $qualifications     =   Qualification::where('status',1)->get();
        $degrees            =   Degree::where('qualification_id',$empQualification->qualification_id)->get();
        $startYear = 1960;
        return view('admin.employee.edit-qualification',compact('empQualification','qualifications','employee','startYear','degrees'));
    }
    public function update(Request $request,$id)
    {
      
        $qualification   =   EmployeeQualification::find($id);
        $request->validate([            
            'stream'           =>  'required|string|max:200',  
            'institution'      =>  'required|string|max:200',  
            'degree_id'        =>  'required|numeric', 
            'qualification_id' =>  'required',            
            'university'       =>  'nullable',  
            'regYear'          =>  'required|string|max:200', 
            'passingYear'      =>  'nullable|string|max:200', 
            'priority'         =>  'required|string|max:200',  
            'remarks'          =>  'nullable|string|max:200', 
            'certificate'      =>  'nullable|mimes:doc,pdf,docx,jpeg,png,jpg',                        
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
             $qualification->save();
             if($request->certificate) {

                if (!$qualification->certificate == 0) {
                    $clientimage1 = $_SERVER['DOCUMENT_ROOT'] . $qualification->certificate;
                     if(file_exists(public_path($clientimage1))){
                        unlink($clientimage1);
                        }
                   
                   
                }
                $image = $request->file('certificate');
                $imagename1='employeeQualification_'.$qualification->employee_id.'_image.'.$image->getClientOriginalExtension();
                $destinationpath = public_path('/qualifications/');
                $image->move($destinationpath,$imagename1);
                $qualification->certificate = "/qualifications/".$imagename1;
                $qualification->save();
            }
            if(CompletnesStatus::where('employee_id',$qualification->employee_id)->where('title',"qualifications")->exists())
            {
               $completnesStatus = CompletnesStatus::where('employee_id',$qualification->employee_id)->where('title',"qualifications")->first();
            }
            else
            {
               $completnesStatus = new CompletnesStatus();
            }
            $completnesStatus->employee_id     = $qualification->employee_id;
            $completnesStatus->title   = "qualifications";
            $completnesStatus->status  = 1;
            $completnesStatus->save();
            Alert::success('Success', 'Created Successfully');
            return redirect('admin/employees/'.$qualification->employee_id);  
    }
  
}
