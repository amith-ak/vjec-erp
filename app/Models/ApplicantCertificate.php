<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicantCertificate extends Model
{
    use HasFactory;
    protected $fillable = [
        'id','admission_enquiry_id','title','certificate','is_original'
    ];
}
