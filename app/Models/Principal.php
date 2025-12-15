<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Principal extends Model
{
    use HasFactory;
   
    public function viewEmployee()
    {
        return $this->belongsTo('App\Models\Employee','employee_id','id');
    }
}
