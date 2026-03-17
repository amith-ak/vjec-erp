<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepartmentHead extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_id',
        'employee_id',
        'fromDate',
        'toDate',
        'status',
        'user_id',
    ];

    public function viewEmployee()
    {
        return $this->belongsTo(Employee::class,'employee_id','id');
    }

    public function viewDepartment()
    {
        return $this->belongsTo(Department::class,'department_id','id');
    }
}