<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubjectSubModule extends Model
{
    use HasFactory;

    protected $table = 'subject_sub_modules';

    protected $fillable = [
        'subject_module_id',
        'sub_module_no',
        'title',
        'status',
      
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function module()
    {
        return $this->belongsTo(SubjectModule::class, 'subject_module_id');
    }
}