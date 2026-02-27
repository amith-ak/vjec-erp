<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Qualification extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'status', // Add any other fields you need to allow mass assignment
    ];

    public function jobs()
    {
        return $this->hasMany(Job::class, 'qualifications_id', 'id');
    }
    public function degrees()
    {
        return $this->hasMany(Degree::class, 'qualification_id', 'id');
    }

}
