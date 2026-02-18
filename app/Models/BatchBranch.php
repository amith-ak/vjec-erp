<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatchBranch extends Model
{
    use HasFactory;
    public function viewBranch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }
    public function viewBatch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }
}
