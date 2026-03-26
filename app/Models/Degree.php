<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Degree extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'qualification_id',
        'duration',
        'status', 
        'degree_type_flag',
    ];
    public function viewQualification()
    {
        return $this->belongsTo('App\Models\Qualification','qualification_id','id');
    }
      public function branches()
    {
        return $this->hasMany(Branch::class, 'degree_id');
    }
    public function schemes()
    {
        return $this->hasMany(Scheme::class, 'degree_id');
    }
    public function qualification()
    {
        return $this->belongsTo(Qualification::class, 'qualification_id', 'id');
    }
    public function phdSpecializations()
    {
        return $this->hasMany(PhdSpecialization::class);
    }
        public function programOutcomes()
    {
        return $this->hasMany(ProgramOutcome::class);
    }
    
}