<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeBank;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class EmployeeBankController extends Controller
{
   public function getBankDetails($id)
   {
    $employee  =  Employee::find($id);
    return view('admin.employee.add-bank-details',compact('employee'));
   }
   public function storeBankDetails(Request $request,$id)
   {
   
    $employee  =  Employee::find($id);
    $bank      =  new EmployeeBank;
    $bank->employee_id  =   $employee->id;
    $bank->bankName     =   $request->bankName;
    $bank->branch       =   $request->branch;
    $bank->ifscCode     =   $request->ifscCode;
    $bank->accountNo    =   $request->accountNo;    
    $bank->panNo        =   $request->panNo;
    $bank->aadharNo     =   $request->panNo;
    $bank->panCard      =   0;
    $bank->aadharCard   =   0;
    $bank->save();
    if ($request->hasFile('panCard')) 
    {
        $image           =    $request->file('panCard');
        $imagename1      =    'pancard'.$bank->id.'_image.'.$image->getClientOriginalExtension();
        $destinationpath =    public_path('/panCard/');
        $image->move($destinationpath,$imagename1);
        $bank->panCard   =    "/panCard/".$imagename1;
        $bank->save();
    }
    if ($request->hasFile('aadharCard')) 
    {
        $image           =    $request->file('aadharCard');
        $imagename1      =    'aadharcard'.$bank->id.'_image.'.$image->getClientOriginalExtension();
        $destinationpath =    public_path('/aadharCard/');
        $image->move($destinationpath,$imagename1);
        $bank->aadharCard   =    "/aadharCard/".$imagename1;
        $bank->save();
    }
    Alert::success('Success', 'Updated Successfully');
    return redirect('admin/employee/settings/'.$employee->id);


   }
}
