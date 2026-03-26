<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BranchOutcome extends Model
{
    protected $fillable = [
        'branch_id',
        'code',
        'title',
        'description',
        'type',
    ];


    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}