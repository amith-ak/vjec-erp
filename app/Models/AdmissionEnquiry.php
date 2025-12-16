<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionEnquiry extends Model
{
    use HasFactory;
    protected $table = 'admission_enquirees';
    public function viewState()
    {
        return $this->belongsTo('App\Models\State','state_dominicle','id');
    }
    public function viewUser()
    {
        return $this->belongsTo('App\Models\User','userId','id');
    }
    public function viewFamily()
    {
        return $this->hasOne('App\Models\ApplicantParentDetail','admission_enquiry_id','id');
    }
    public function viewPreference()
    {
        return $this->hasOne('App\Models\ApplicantPreference','admission_enquiry_id','id');
    }
    public function viewCertificates()
    {
        return $this->hasMany('App\Models\ApplicantCertificate','admission_enquiry_id','id');
    }
    public function viewEntrance()
    {
        return $this->hasMany('App\Models\EntranceDetail','admission_enquiry_id','id');
    }
    public function viewAdmissionCategory()
    {
        return $this->belongsTo('App\Models\AdmissionCategory','admission_category_id','id');
    }
    public function viewEducation()
    {
        return $this->hasOne('App\Models\ApplicantEducation','admission_enquiry_id','id');
    }
     public function admission()
    {
        return $this->hasOne(Admission::class, 'admission_enquiry_id');
    }
     public function applicantEducation()
    {
         return $this->hasOne(\App\Models\ApplicantEducation::class, 'admission_enquiry_id', 'id');
    }
     public function entranceDetail()
    {
        return $this->hasOne(\App\Models\EntranceDetail::class, 'admission_enquiry_id', 'id');
    }
   
   
}
 