<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseOutcome extends Model
{
    use HasFactory;

    protected $table = 'course_outcomes';

    protected $fillable = [
        'subject_id',
        'co_number',
        'title',
        'status',
        'bloom_level_id',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Belongs to Branch Subject
    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }
    public function bloomLevel()
    {
        return $this->belongsTo(BloomLevel::class, 'bloom_level_id');
    }
}
