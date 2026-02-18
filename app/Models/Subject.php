<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $table = 'subjects';

    protected $fillable = [
        'title',
        'code',
        'subjectType',
        'credit',
        'status',
    ];

    protected $casts = [
        'credit' => 'decimal:1',
        'status' => 'integer',
    ];

}
