<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;



class BloomLevel extends Model
{
    protected $fillable = [
        'title',
        'code',
        'status'
    ];
    public function bloomLevel()
    {
        return $this->belongsTo(BloomLevel::class);
    }
}
