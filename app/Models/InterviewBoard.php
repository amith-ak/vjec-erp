<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterviewBoard extends Model
{
    use HasFactory;

    protected $table = 'interview_boards';

    // Fillable fields for mass assignment
    protected $fillable = [
        'job_id',
        'email',
        'employee_name',
        'employee_designation',
        'employee_type',
        'department',
    ];
}
