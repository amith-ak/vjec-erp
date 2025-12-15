<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeePersonalDetail extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'id', 'employee_id', 'maritalSTATUS','dependentName','phone','email','relation','age','profession','organization','dob','course','institution','blood_group','place','status'
    ];
}
