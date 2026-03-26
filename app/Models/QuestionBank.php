<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionBank extends Model
{
    protected $fillable = [
        'parent_id',
        'subject_id',
        'subject_sub_modules_id',
        'co_id',
        'bloom_level_id',
        'question',
        'mark',
        'difficulty_level',
        'type',
        'have_diagram',
        'usage_count',
        'last_used_at',
        'status',
    ];

    protected $casts = [
        'last_used_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Self reference (parent question)
    public function parent()
    {
        return $this->belongsTo(QuestionBank::class, 'parent_id');
    }

    // Variations / similar questions
    public function children()
    {
        return $this->hasMany(QuestionBank::class, 'parent_id');
    }

    // Subject
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    // Sub Module
    public function subModule()
    {
        return $this->belongsTo(SubjectSubModule::class, 'subject_sub_modules_id');
    }

    // Course Outcome
    public function courseOutcome()
    {
        return $this->belongsTo(CourseOutcome::class, 'co_id');
    }

    // Bloom Level
    public function bloomLevel()
    {
        return $this->belongsTo(BloomLevel::class);
    }

    public function diagrams()
    {
        return $this->hasMany(QuestionBankDiagram::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes (very useful later)
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeMainQuestions($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeVariations($query)
    {
        return $query->whereNotNull('parent_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Constants (avoid magic numbers 🔥)
    |--------------------------------------------------------------------------
    */

    const TYPE_DESCRIPTIVE = 1;
    const TYPE_MCQ         = 2;
    const TYPE_NUMERICAL   = 3;
    const TYPE_DIAGRAM     = 4;

    const STATUS_ACTIVE   = 1;
    const STATUS_INACTIVE = 0;
}