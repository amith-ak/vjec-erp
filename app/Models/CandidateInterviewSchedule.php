<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateInterviewSchedule extends Model
{
    use HasFactory;
    protected $table = 'candidate_interview_schedules';

    protected $fillable = [
        'schedule_id',
        'job_id',
        'candidate_name',
        'candidate_id',
        'interview_date',
        'interview_time',
        'duration',
        'status',
        'link',
        'mode',
        'location',
        'remarks',
    ];

    // Define the relationship with InterviewSchedule
    public function schedule()
    {
        return $this->belongsTo(InterviewSchedule::class, 'schedule_id');
    }
}
