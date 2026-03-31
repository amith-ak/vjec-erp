<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    protected $fillable = [
        'applicant_id',
        'admission_no',
        'university_registration_no',
        'admission_date',
        'roll_number',
        'first_name',
        'last_name',
        'gender',
        'date_of_birth',
        'email',
        'phone',
        'image',
        'aadhar_no',
        'passport_no',
        'religion',
        'caste',
        'caste_category',
        'economic_backward',
        'annual_income',
        'admission_type',
        'admission_category',
        'status',
    ];


    public function viewDepartment()
    {
        return $this->belongsTo('App\Models\Department', 'department_id', 'id');
    }

    public function viewBranch()
    {
        return $this->belongsTo('App\Models\Branch', 'branch_id', 'id');
    }

    public function viewBatch()
    {
        return $this->belongsTo('App\Models\Batch', 'batch_id', 'id');
    }
}
