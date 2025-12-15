<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;
    protected $fillable = [
        'designation_id',
       'description',
       'payscale',
       'vacancy_count',
       'school',
       'email',
       'status',
       'department_id',
       'qualifications_id',
       'employment_status_id'
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // A Job belongs to an EmploymentStatus
    public function employmentStatus()
    {
        return $this->belongsTo(EmploymentStatus::class, 'employment_status_id');
    }

    public function qualifications()
    {
        return $this->belongsTo(Qualification::class,'qualifications_id');
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }

}
