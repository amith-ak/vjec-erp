<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scheme extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'effectiveYear',
        'status',
    ];

    // 👇 THIS PART
    public function academicBatches()
    {
        return $this->hasMany(AcademicBatch::class);
    }
}
