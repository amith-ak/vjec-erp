<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentAddress extends Model
{
    use HasFactory;
    protected $table = 'student_addresses';
   protected $fillable = [
    'student_id',
    'type',
    'address_line1',
    'address_line2',
    'city',
    'district',
    'state',
    'pincode',
];




}
