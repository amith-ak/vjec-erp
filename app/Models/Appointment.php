<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;
    protected $fillable = [
        'id', 'designation_id','department_id', 'employee_id','fromDate','status','toDate'
    ];
    public function viewDepartment()
    {
        return $this->belongsTo('App\Models\Department','department_id','id');
    }
    public function viewDesignation()
    {
        return $this->belongsTo('App\Models\Designation','designation_id','id');
    }
    public function viewEmployee()
    {
        return $this->belongsTo('App\Models\Employee','employee_id','id');
    }
}
