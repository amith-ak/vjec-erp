<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    use HasFactory;
    protected $fillable = [
        'id', 'title','employeeType_id','grade_id','experience_required','description', 'status'
    ];
    public function viewEmployeeType()
    {
        return $this->belongsTo('App\Models\EmployeeType','employeeType_id','id');
    }
    public function viewGrade()
    {
        return $this->belongsTo('App\Models\Grade','grade_id','id');
    }

    public function jobs()
    {
        return $this->hasMany(Job::class);
    }

}
