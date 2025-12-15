<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeExperience extends Model
{
    use HasFactory;
    protected $fillable = [
        'id', 'employee_id', 'organizationName','designation','employmentNature','dutyNature','fromDate','toDate','certificate','status','employmentPayNature','priority'
    ];
}
