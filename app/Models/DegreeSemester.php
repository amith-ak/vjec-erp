<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DegreeSemester extends Model
{
    use HasFactory;

    protected $table = 'degree_semesters';

    protected $fillable = [
        'degree_id',
        'semester_id',
        'status',
    ];

    public function degree()
    {
        return $this->belongsTo(Degree::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }
}
