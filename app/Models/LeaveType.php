<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveType extends Model
{
    protected $fillable = [
        'title',
        'status', 
        'allowed_days',
        'isPaid',
        'code',
        'employeeCategory',
        'haveSubCategory',
        'sub_category_1',
        'sub_category_2',
        'employee_type_id', // Foreign key to reference EmployeeType
    ];

    public function employeeType()
    {
        return $this->belongsTo(EmployeeType::class, 'employee_type_id');
    }

    public function assignedLeaves()
    {
        return $this->hasMany(AssignedLeave::class, 'leave_type_id');
    }
    
    use HasFactory;
}
