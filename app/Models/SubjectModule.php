<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubjectModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'subject_id',
        'module_no',
        'title',
        'status',
        'content',
        'resource',
        'bloom_level_id',
        'hours',
    ];


    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function subModules()
    {
        return $this->hasMany(SubjectSubModule::class);
    }
}
