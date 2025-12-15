<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Principal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class SettingsController extends Controller
{
   public function viewSettings()
   {
    $principal = Principal::where('status', 'ongoing')->first();
  
  
    return view('admin.settings.view-settings',compact('principal'));
   
   }
   public function assignPrincipal()
   {
    $principals =  DB::table('employees')
                        ->join('employee_roles', 'employees.id', '=', 'employee_roles.employee_id')
                        ->join('roles', 'employee_roles.role_id', '=', 'roles.id')
                        ->where('roles.slug', 'principal')
                        ->select('employees.*', 'roles.title as role_name', 'roles.slug as role_slug')
                        ->get(); 
     return view('admin.settings.assign-principal',compact('principals'));
  
   }
   public function storePrincipal(Request $request)
   {
    
    $employee   = Employee::findOrFail($request->principal);
    $existingHead = Principal::where('employee_id', $request->principal)
        ->where('status', 'ongoing')
        ->first();

    if ($existingHead) {
        Alert::error('Error', 'This employee is already assigned ');
        return redirect()->back();
    }

    DB::beginTransaction();
    try {
        $head = new Principal();
      
        $head->employee_id   = $request->principal;
        $head->user_id       = $employee->user_id;
        $head->fromDate      = $request->fromDate ? Carbon::parse($request->fromDate)->toDateString() : now()->toDateString();
        $head->toDate        = $request->toDate ? Carbon::parse($request->toDate)->toDateString() : null;
        $head->status        = 'ongoing';
        $head->save();

        DB::commit();
        Alert::success('Success', 'Assigned Successfully');
        return redirect('admin/global-settings');
    } catch (\Exception $e) {
        DB::rollBack();
        Alert::error('Error', 'Something went wrong: ' . $e->getMessage());
        return redirect()->back();
    }
  
   }
   public function viewDevice()
   {
    
   }
}
