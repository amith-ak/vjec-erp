<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestType extends Model {
    protected $fillable = ['name','has_service_head'];

    public function materialRequests() {
        return $this->hasMany(MaterialRequest::class);
    }
}
