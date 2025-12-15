<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterviewSchedule extends Model
{

    use HasFactory;
    protected $fillable = [
        'job_id',
        'interview_mode',
        'link',
        'location',
        'duration',
        'break_after_candidates',
        'break_duration',
        'status',
    ];

    public function slots()
    {
        return $this->hasMany(InterviewSlot::class, 'schedule_id');
    }
    
}
