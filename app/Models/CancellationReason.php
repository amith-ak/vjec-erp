<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CancellationReason extends Model
{
    use HasFactory;
    protected $fillable = [
        'enquiry_id',
        'reason',
        'custom_reason',
        'cancelled_by',
    ];

    public function enquiry()
    {
        return $this->belongsTo(AdmissionEnquiry::class, 'enquiry_id');
    }

    public function cancelledBy()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }
}
