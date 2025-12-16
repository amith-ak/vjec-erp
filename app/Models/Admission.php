<?php



namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\AdmissionEnquiry;
use App\Models\AdmissionCategory;
class Admission extends Model
{
    use HasFactory;

    protected $table = 'admissions';

    protected $fillable = [
        'admission_enquiree_id',
        'admission_number',
        'admission_category',
        'branch',
    ];
    public function admissionEnquiry()
{
    return $this->belongsTo(AdmissionEnquiry::class, 'admission_enquiree_id');
}
public function category()
{
    return $this->belongsTo(AdmissionCategory::class, 'admission_category');
}
public function enquiry()
{
    return $this->belongsTo(\App\Models\AdmissionEnquiry::class, 'admission_enquiree_id');
}


}
