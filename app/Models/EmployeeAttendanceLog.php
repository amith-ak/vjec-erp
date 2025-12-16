<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeAttendanceLog extends Model
{
    protected $fillable = ['employee_id', 'date', 'timestamp', 'type'];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
