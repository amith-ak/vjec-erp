<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModuleCO extends Model
{
    use HasFactory;

    protected $table = 'module_cos';

    protected $fillable = [
        'module_id',
        'course_outcome_id',
        'weightage',
        'status',
    ];

    /**
     * The Subject Module this mapping belongs to
     */
    public function module()
    {
        return $this->belongsTo(SubjectModule::class, 'module_id');
    }

    /**
     * The Course Outcome this mapping belongs to
     */
    public function courseOutcome()
    {
        return $this->belongsTo(CourseOutcome::class, 'course_outcome_id');
    }
}