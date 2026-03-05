<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeSubject extends Model
{
    protected $fillable = [
        'branch_semester_subject_id',
        'employee_id',
        'academic_batch_id',
        'status'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function branchSemesterSubject()
    {
        return $this->belongsTo(BranchSemesterSubject::class);
    }

    public function academicBatch()
    {
        return $this->belongsTo(AcademicBatch::class);
    }
}
