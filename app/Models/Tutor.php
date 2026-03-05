<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tutor extends Model
{
    use HasFactory;
        protected $fillable = [
        'batchId',
        'employee_id',
        'fromDate',
        'toDate',
        'status',
        'tutor_type',
        'branch_id'
    ];
    public function viewBranch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }
    public function viewDepartment()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
    public function viewEmployee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
