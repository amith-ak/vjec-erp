<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HolidaySet extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'group_title_id',
        'holiday_id',
         'status'
    ];
     public function viewGroupTitle()
    {
        return $this->belongsTo('App\Models\LeaveSetTitle','group_title_id','id');
    }
    public function viewHoliday()
    {
        return $this->belongsTo('App\Models\Holiday','holiday_id','id');
    }
}
