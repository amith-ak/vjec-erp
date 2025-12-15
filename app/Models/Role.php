<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'slug',
        'status', // Add any other fields you need to allow mass assignment
    ];
    public function rolePermissions()
    {
        return $this->hasMany(RolePermission::class);
    }
    public function employeeRole()
    {
        return $this->hasMany(EmployeeRole::class);
    }
    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'employee_roles', 'role_id', 'employee_id');
    }

}
