<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SemesterStudent extends Model
{
    use HasFactory;
    protected $table = 'semester_students';
   protected $fillable = [
    'student_id',
    'department_id',
    'course_id',
    'semester_id',
    'academic_year_id',
    'from_date',
    'to_date',
    'status',
];



}
