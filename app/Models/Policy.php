<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Policy extends Model
{
    protected $fillable = ['policy_type_id', 'policy', 'status'];

public function policyType()
{
    return $this->belongsTo(PolicyType::class);
}

    use HasFactory;
}
