<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompletnesStatus extends Model
{
    use HasFactory;
    protected $fillable = [
        'id', 'employee_id','personalStatus', 'qualificationStatus','experienceStatus','publicationStatus','subjectsStatus'
    ];
    protected $table = 'completnes_status';
    
}
