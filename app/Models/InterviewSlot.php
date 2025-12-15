<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterviewSlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'schedule_id',
        'interview_date',
        'from_time',
        'to_time',
    ];

    public function schedule()
    {
        return $this->belongsTo(InterviewSchedule::class, 'schedule_id');
    }
}
