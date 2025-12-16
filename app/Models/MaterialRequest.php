<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaterialRequest extends Model {
    protected $fillable = [
        'request_type_id','category_id','sub_category_id',
        'item_id','employee_id','quantity','status'
    ];

    public function requestType() { return $this->belongsTo(RequestType::class); }
    public function approvals() { return $this->morphMany(RequestApproval::class, 'approvable'); }
}
