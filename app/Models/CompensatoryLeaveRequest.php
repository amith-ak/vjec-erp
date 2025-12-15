<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompensatoryLeaveRequest extends Model
{
    use HasFactory;
    public function assignedPerson()
    {
        return $this->belongsTo('App\Models\Employee','assigned_Person','id');
    }
    public function viewEmployee()
    {
        return $this->belongsTo('App\Models\Employee','employee_id','id');
    }
}
