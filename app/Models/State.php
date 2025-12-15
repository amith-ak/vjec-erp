<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use HasFactory;
    protected $fillable = [
        'id', 'title','country_id', 'code','status'
    ];
    public function viewCountry()
    {
        return $this->belongsTo('App\Models\Country','country_id','id');
    }
}
