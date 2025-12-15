<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeCompensatoryLeave extends Model
{
    use HasFactory;
    public function viewCompOffReq()
    {
        return $this->belongsTo('App\Models\CompensatoryLeaveRequest','compOff_id','id');
    }
    public function viewEmployee()
    {
        return $this->belongsTo('App\Models\Employee','employee_id','id');
    }
}
