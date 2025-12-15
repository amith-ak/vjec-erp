<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = [
        'id', 'grade_name','code','salary_min','salary_max','bonusEligibility','benefits', 'status'
    ];
    use HasFactory;
    public function viewEmployeeType()
    {
        return $this->belongsTo('App\Models\EmployeeType','employeeType_id','id');
    }
    

}
