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

    protected $casts = [
        'startYear' => 'integer',
        'endYear' => 'integer',
        'sanctionedCount' => 'integer',
        'status' => 'integer',
    ];

    /* ========================
     | Relationships
     ======================== */


    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
    public function viewBranch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }
     public function academicBatch()
    {
        return $this->belongsTo(AcademicBatch::class, 'academic_batch_id');
    }
    public function ongoingSemesters()
    {
        return $this->hasMany(BatchBranchSemester::class, 'batch_branch_id')
            ->where('status', 1);
    }
}