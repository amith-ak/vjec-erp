<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publication extends Model
{
    protected $fillable = [
        'employee_id',
        'title',
        'type',
        'indexing',
        'scopus_link',
        'scholar_link',
        'year'
    ];
    use HasFactory;
      public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
