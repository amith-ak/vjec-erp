<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BranchSemesterSubject extends Model
{
    use HasFactory;

    protected $table = 'branch_semester_subjects';

    protected $fillable = [
        'branch_semester_id',
        'subject_id',
        'consecutive_hours',
        'status',
    ];

    protected $casts = [
        'consecutive_hours' => 'integer',
        'status' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function branchSemester()
    {
        return $this->belongsTo(BatchBranchSemester::class, 'branch_semester_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }
    public function employeeSubjects()
    {
        return $this->hasMany(EmployeeSubject::class, 'branch_semester_subject_id');
    }
    public function courseOutcomes()
    {
        return $this->hasMany(CourseOutcome::class);
    }
}
