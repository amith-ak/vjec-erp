<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BranchSubject extends Model
{
    use HasFactory;

    protected $table = 'branch_subjects';

    protected $fillable = [
        'subject_id',
        'batch_branch_semester_id',
        'subjectCode',
        'is_elective',
        'tutorialHours',
        'descriptions',
        'split',
        'slot',
        'sessionalmarks',
        'universitymark',
        'hours',
        'credits',
        'syllabus',
        'status',
    ];

    protected $casts = [
        'is_elective'    => 'boolean',
        'split'          => 'boolean',
        'tutorialHours'  => 'integer',
        'hours'          => 'integer',
        'credits'        => 'decimal:1',
        'sessionalmarks' => 'integer',
        'universitymark' => 'integer',
        'status'         => 'integer',
    ];


    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function batchBranchSemester()
    {
        return $this->belongsTo(BatchBranchSemester::class);
    }

}
