<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentEducation extends Model
{
    use HasFactory;
    protected $table = 'student_educations';
    protected $fillable = [
    'student_id',
    'admission_category_id',
    'admission_type',
    'qualification',
    'institution',
    'university',
    'registrationNo',
    'passYear',
    'totalMarks',
    'acheivedMarks',
    'phyMarks',
    'phyMax',
    'phyPerc',
    'chemMarks',
    'chemMax',
    'chemPerc',
    'mathsMarks',
    'mathMax',
    'mathPerc',
    'pcm',
    'pcmPerc',
    'percentage',
    'grade',
    'attend_entrance',
    'exam1',
    'exam2'
];

}
