<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;
    protected $fillable = [
        'id', 'firstName', 'middleName','lastName','phone','email','status','designation_id','department_id','alliedBranchId','dob','gender','religion','caste','parish','nationality','addressline1','addressline2','city','state','zipcode','employeeType_id','empStatus_id'
    ];
    
    public function viewemployeeType()
    {
        return $this->belongsTo('App\Models\EmployeeType','employeeType_id','id');
    }
    public function viewDepartment()
    {
        return $this->belongsTo('App\Models\Department','department_id','id');
    }
    public function viewDesignation()
    {
        return $this->belongsTo('App\Models\Designation','designation_id','id');
    }
    public function viewEmploymentStatus()
    {
        return $this->belongsTo('App\Models\EmploymentStatus','emplymentStatus_id','id');
    }
    public function viewPayscale()
    {
        return $this->belongsTo('App\Models\Payscale','payscale_id','id');
    }
    public function viewState()
    {
        return $this->belongsTo('App\Models\State','state','id');
    }
   
    public function viewQualifications()
    {
        return $this->hasMany('App\Models\EmployeeQualification','employee_id','id');
    }
    public function viewRoles()
    {
        return $this->hasMany('App\Models\EmployeeRole','employee_id','id');
    }
    public function viewGroupTitle()
    {
        return $this->hasOne('App\Models\EmployeeLeaveSet','employee_id','id');
    }
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'employee_roles', 'employee_id', 'role_id');
    }
    public function LeaveApprover()
    {
        return $this->hasOne('App\Models\EmployeeLeaveApprover','employee_id','id');
    }
    public function allAppointments()
    {
        return $this->hasMany('App\Models\Appointment','employee_id','id');
    }
     public function workSessions()
    {
        return $this->belongsToMany(WorkSession::class, 'employee_work_session');
    }
    public function fingerprints()
    {
        return $this->hasMany(Fingerprint::class);
    }
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    
}
