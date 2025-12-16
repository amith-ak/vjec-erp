<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeAttendance extends Model
{
    use HasFactory;
    protected $table = 'employee_attendances';

    protected $fillable = [
        'employee_id',
        'date',
        'in_time',
        'out_time',
        'attendance_mode',
        'late_punchin',
        'early_punchout',
        'break_minutes',
        'total_minutes',
        'expected_minutes',
        'overtime_minutes',
        'undertime_minutes',
        'remarks',
        'status',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
