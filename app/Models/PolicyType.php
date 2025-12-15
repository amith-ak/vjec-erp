<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PolicyType extends Model
{
    protected $fillable = [
        'title',
        'status', // Add any other fields you need to allow mass assignment
    ];
    use HasFactory;

    public function policies()
    {
        return $this->hasMany(Policy::class);
    }
}
