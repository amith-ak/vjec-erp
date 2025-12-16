<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseRequest extends Model {
    protected $fillable = [
        'request_type_id','category_id','sub_category_id','employee_id',
        'item_name','quantity','price_per_unit','total_amount',
        'budget_copy','justification_note','status'
    ];

    public function requestType() { return $this->belongsTo(RequestType::class); }
    public function approvals() { return $this->morphMany(RequestApproval::class, 'approvable'); }
}
