<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;
    protected $fillable = [
        'id', 'title','branch_id', 'establishedDate','code','status','location'
    ];
    const STATUS_ONGOING = 'ongoing';
    const STATUS_COMPLETED = 'completed';
    public function viewBranch()
    {
        return $this->belongsTo('App\Models\Branch','branch_id','id');
    }
    public function departmentHeads()
    {
        return $this->hasMany(DepartmentHead::class, 'department_id');
    }
    public function viewDetails()
    {
        return $this->hasOne(DepartmentDetail::class, 'department_id');
    }
    public function viewEmployees()
    {
        return $this->hasMany(Employee::class, 'department_id');
    }
}
