<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    use HasFactory;
    protected $fillable = [
        'id', 'batchName','startDate', 'endDate','status'
    ];
     public function batchBranches()
    {
        return $this->hasMany(BatchBranch::class, 'branch_id');
    }
}
