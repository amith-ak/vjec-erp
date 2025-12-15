<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LongLeave extends Model
{
    use HasFactory;
    public function employee() {
        return $this->belongsTo(Employee::class);
    }
}
