<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlliedBranch extends Model
{
    use HasFactory;
    protected $fillable = [
        'id', 'title','branch_id', 'establishedDate','code','status'
    ];
    public function viewBranch()
    {
        return $this->belongsTo('App\Models\Branch','branch_id','id');
    }
}
