<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveApprover extends Model
{
    use HasFactory;
    public function viewEmployee()
    {
        return $this->belongsTo('App\Models\Employee','employee_id','id');
    }
    public function viewDepartment()
    {
        return $this->belongsTo('App\Models\Department','department_id','id');
    }
    public function viewDesignation()
    {
        return $this->belongsTo('App\Models\Designation','designation_id','id');
    }
    public function viewUser()
    {
        return $this->belongsTo('App\Models\User','user_id','id');
    }
}
