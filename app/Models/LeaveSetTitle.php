<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveSetTitle extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'status', // Add any other fields you need to allow mass assignment
    ];
}
