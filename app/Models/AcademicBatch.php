<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicBatch extends Model
{
    use HasFactory;

    protected $table = 'academic_batches';

    protected $fillable = [
        'scheme_id',
        'title',
        'startDate',
        'endDate',
        'status',
    ];

    /**
     * Cast attributes
     */
    protected $casts = [
        'startDate' => 'date',
        'endDate'   => 'date',
        'status'    => 'integer',
    ];

    /**
     * Relationships
     */
    public function scheme()
    {
        return $this->belongsTo(Scheme::class, 'scheme_id');
    }
     public function batchBranches()
    {
        return $this->hasMany(BatchBranch::class, 'academic_batch_id');
    }
    public function degree()
    {
        return $this->belongsTo(Degree::class);
    }
}