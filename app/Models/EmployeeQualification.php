<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeQualification extends Model
{
    use HasFactory;
    public function viewQualification()
    {
        return $this->belongsTo('App\Models\Qualification','qualification_id','id');
    }
    public function viewDegree()
    {
        return $this->belongsTo('App\Models\Degree','degree_id','id');
    }
}
