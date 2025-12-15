<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    use HasFactory;
    public function viewEducations()
    {
        return $this->hasMany('App\Models\CandidateEducation','candidate_id','id');
    }
    public function viewExperience()
    {
        return $this->hasMany('App\Models\CandidateEducation','candidate_id','id');
    }
    public function viewPublications()
    {
        return $this->hasMany('App\Models\Publication','candidate_id','id');
    }
    public function viewDepartment()
    {
        return $this->belongsTo('App\Models\Department','department_id','id');
    }
    public function viewDesignation()
    {
        return $this->belongsTo('App\Models\Designation','designation_id','id');
    }


}
