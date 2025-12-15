<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignedLeave extends Model
{
    use HasFactory;

    // Define the table associated with the model (optional if the table name matches the plural form of the model)
    protected $table = 'assigned_leaves';

    // Define the fillable attributes for mass assignment
    protected $fillable = [
        'leave_type_id',
        'employee_type_id',
        'department_id',
        'employment_status_id',
        'number_of_days',
        'period_start',
        'period_end',
        'status',
    ];

    // Define relationships with other models (foreign keys)

    /**
     * Get the leave type associated with the assigned leave.
     */
    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id');
    }

    /**
     * Get the employment status associated with the assigned leave.
     */
    public function employmentStatus()
    {
        return $this->belongsTo(EmploymentStatus::class, 'employment_status_id');
    }

    /**
     * Get the employee type associated with the assigned leave.
     */
    public function employeeType()
    {
        return $this->belongsTo(EmployeeType::class, 'employee_type_id');
    }

    /**
     * Get the department associated with the assigned leave.
     */
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

}
