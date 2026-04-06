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
        'degree_id',
    ];

    public function academicBatches()
    {
        return $this->hasMany(AcademicBatch::class);
    }
    public function degree()
    {
        return $this->belongsTo(Degree::class);
    }
    public function batches()
    {
        return $this->hasMany(AcademicBatch::class, 'scheme_id');
    }
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
