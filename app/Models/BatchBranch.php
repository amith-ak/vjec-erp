<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
class BatchBranch extends Model
{
    use HasFactory;

    protected $table = 'batch_branches';

    protected $fillable = [
        'academic_batch_id',
        'branch_id',
        'division',
        'startYear',
        'endYear',
        'sanctionedCount',
        'status',
    ];

    /* ========================
     | Relationships
     ======================== */

    public function viewBranch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function academicBatch()
    {
        return $this->belongsTo(AcademicBatch::class, 'academic_batch_id');
    }

    // ALL semesters of this batch-branch
    public function semesters()
    {
        return $this->hasMany(BatchBranchSemester::class, 'batch_branch_id');
    }

    //  only ongoing semesters
    public function ongoingSemesters()
    {
        return $this->hasMany(BatchBranchSemester::class, 'batch_branch_id')
                    ->where('status', 1);
    }

     public function students()
    {
        return $this->hasMany(BatchBranchSemester::class, 'batch_branch_id');
    }
    //  AUTO CASCADE DELETE
    protected static function booted()
    {
        static::deleting(function ($batchBranch) {
            $batchBranch->semesters()->delete();
        });
    }
}