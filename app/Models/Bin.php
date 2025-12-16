<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;



class Bin extends Model
{
    protected $fillable = [
        'rack_id', 'title', 'status'
    ];

    public function rack()
    {
        return $this->belongsTo(Rack::class);
    }
}

