<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhdSpecialization extends Model
{
    use HasFactory;
     protected $fillable = ['degree_id','title','status'];

    public function degree()
    {
        return $this->belongsTo(Degree::class);
    }
}