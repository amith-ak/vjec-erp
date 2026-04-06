<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;
    protected $fillable = [
        'id', 'title', 'establishedDate','code','status','degree_id'
    ];
        public function degree()
    {
        return $this->belongsTo(Degree::class, 'degree_id');
    }
        public function branchOutcomes()
    {
        return $this->hasMany(BranchOutcome::class);
    }
}