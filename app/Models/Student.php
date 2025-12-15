<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    public function viewDepartment()
    {
        return $this->belongsTo('App\Models\Department','department_id','id');
    }
    public function viewBranch()
    {
        return $this->belongsTo('App\Models\Branch','branch_id','id');
    }
    public function viewBatch()
    {
        return $this->belongsTo('App\Models\Batch','batch_id','id');
    }
}
