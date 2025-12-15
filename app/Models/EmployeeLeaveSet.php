<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeLeaveSet extends Model
{
    use HasFactory;
    protected $table = 'emp_leave_sets';
    public function viewTitle()
    {
        return $this->belongsTo('App\Models\LeaveSetTitle','leave_set_title_id','id');
    }
    // public function viewLeaveSets()
    // {
    //     return $this->hasMany('App\Models\LeaveSet','leave_set_title_id','id');
    // }
    
}
