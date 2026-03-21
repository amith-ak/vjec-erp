<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseOutcome extends Model
{
    use HasFactory;

    protected $table = 'course_outcomes';

    protected $fillable = [
        'branch_semester_subject_id',
        'co_number',
        'title',
        'status',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Belongs to Branch Subject
    public function branchSubject()
    {
        return $this->belongsTo(BranchSemesterSubject::class, 'branch_semester_subject_id');
    }
}
