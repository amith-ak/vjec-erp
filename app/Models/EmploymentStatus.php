<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmploymentStatus extends Model
{
    protected $table = 'employment_status';
    protected $fillable = [
        'id', 'title', 'status'
    ];
    use HasFactory;

    public function jobs()
{
    return $this->hasMany(Job::class);
}

}
