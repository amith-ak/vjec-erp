<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubjectLtp extends Model
{
    use HasFactory;

    protected $table = 'subject_ltps';

    protected $fillable = [
        'subject_id',
        'lecturing',
        'tutorials',
        'practical',
    ];

    protected $casts = [
        'lecturing' => 'integer',
        'tutorials' => 'integer',
        'practical' => 'integer',
    ];

    /* ========================
     | Relationships
     ======================== */

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

 
}
