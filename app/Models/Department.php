<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'branch_id',
        'establishedDate',
        'code',
        'status',
        'location'
    ];

    // Branch relation
    public function viewBranch()
    {
        return $this->belongsTo(Branch::class,'branch_id','id');
    }

    // All department heads
    public function departmentHeads()
    {
        return $this->hasMany(DepartmentHead::class,'department_id','id');
    }

    // Current active head
    public function currentHead()
    {
        return $this->hasOne(DepartmentHead::class,'department_id','id')
                    ->where('status','ongoing')
                    ->latest();
    }

    // Department details
    public function viewDetails()
    {
        return $this->hasOne(DepartmentDetail::class,'department_id','id');
    }

    // Employees in department
    public function viewEmployees()
    {
        return $this->hasMany(Employee::class,'department_id','id');
    }
}