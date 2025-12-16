<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestApproval extends Model {
    protected $fillable = ['approvable_id','approvable_type','approver_id','role','status','remarks'];

    public function approvable() {
        return $this->morphTo();
    }
}
