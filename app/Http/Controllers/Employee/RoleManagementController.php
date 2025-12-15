<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Role as ModelsRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class RoleManagementController extends Controller
{
    public function viewRoleMenu($id)
    {
        $employee     =  Employee::where('user_id',Auth::user()->id)->first(); 
        $role         =  ModelsRole::find($id);
       return view('employee.roles.view-role-dashboard',compact('employee','role'));
    }
}
