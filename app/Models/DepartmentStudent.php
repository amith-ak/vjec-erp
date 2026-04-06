<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepartmentStudent extends Model
{
    use HasFactory;
    protected $table = 'department_students';
   protected $fillable = [
    'student_id',
    'department_id',
    'academic_batch_branch_semester_id',
    'course_id',
];


}
