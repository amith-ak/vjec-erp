<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeLeaveApprover extends Model
{
    use HasFactory;
    public function LeaveApproverOne()
    {
        return $this->belongsTo('App\Models\LeaveApprover','leaveApprover1','id');
    }
    public function LeaveApproverTwo()
    {
        return $this->belongsTo('App\Models\LeaveApprover','leaveApprover2','id');
    }
    public function LeaveApproverThree()
    {
        return $this->belongsTo('App\Models\LeaveApprover','leaveApprover3','id');
    }


}
