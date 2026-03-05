<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatchBranchSemester extends Model
{
    use HasFactory;

    protected $table = 'batch_branch_semesters';

    protected $fillable = [
        'batch_branch_id',
        'semester_id',
        'fromDate',
        'toDate',
        'status',
    ];

    protected $casts = [
        'fromDate' => 'date',
        'toDate'   => 'date',
    ];

    /* ========================
     | Relationships
     ======================== */

    public function batchBranch()
    {
        return $this->belongsTo(BatchBranch::class, 'batch_branch_id');
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class, 'semester_id');
    }
}