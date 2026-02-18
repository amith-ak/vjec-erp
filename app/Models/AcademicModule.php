<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicModule extends Model
{
    use HasFactory;

    protected $table = 'academic_modules';

    protected $fillable = [
        'branch_subject_id',
        'moduleName',
        'title',
        'cos',
        'status',
    ];

    protected $casts = [
        'status' => 'integer',
    ]; 


    public function branchSubject()
    {
        return $this->belongsTo(BranchSubject::class);
    }

 
}
