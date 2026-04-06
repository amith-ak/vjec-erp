<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionBankDiagram extends Model
{
    protected $fillable = [
        'question_bank_id',
        'diagram',
        'status',
    ];

    /**
     * Relationship: Diagram belongs to a Question Bank
     */
    public function questionBank()
    {
        return $this->belongsTo(QuestionBank::class);
    }
}