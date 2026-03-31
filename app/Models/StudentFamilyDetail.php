<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentFamilyDetail extends Model
{
    use HasFactory;
    protected $table = 'student_family_details';
    protected $fillable = [
    'student_id',
    'full_name',
    'email',
    'phone',
    'occupation',
    'relation',
];

}
