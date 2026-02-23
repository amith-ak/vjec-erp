<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = [
        'code',
        'title',
        'abbreviation',
        'scheme_id',
        'subject_types_id',
        'subject_category_id',
        'credit',
        'cie',
        'ese',
        'split',
        'hours',
        'syllabus',
        'status',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function scheme()
    {
        return $this->belongsTo(Scheme::class);
    }

    public function subjectType()
    {
        return $this->belongsTo(SubjectType::class, 'subject_types_id');
    }

    public function subjectCategory()
    {
        return $this->belongsTo(SubjectCategory::class, 'subject_category_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}