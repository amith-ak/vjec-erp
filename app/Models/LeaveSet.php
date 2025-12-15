<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveSet extends Model
{
    use HasFactory;
    protected $fillable = [
        'leave_set_title_id',
        'leave_category_id',
        'count','minCount','maxCount','durationCount','period_start','period_end','status'
    ];
     public function viewTitle()
    {
        return $this->belongsTo('App\Models\LeaveSetTitle','leave_set_title_id','id');
    }
    public function viewCategory()
    {
        return $this->belongsTo('App\Models\LeaveType','leave_category_id','id');
    }
    
    
}
