<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeRole extends Model
{
    use HasFactory;
    protected $fillable = [
        'id', 'employee_id', 'role_id','status'
    ];
    public function viewRole()
    {
        return $this->belongsTo('App\Models\Role','role_id','id');
    }
   
    public function viewEmployee()
    {
        return $this->belongsTo('App\Models\Employee','employee_id','id');
    }
}
