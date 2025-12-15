<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateEducation extends Model
{
    use HasFactory;
    protected $table = 'candidate_educations';
    public function viewCandidate()
    {
        return $this->belongsTo('App\Models\Candidate','candidate_id','id');
    }
}
