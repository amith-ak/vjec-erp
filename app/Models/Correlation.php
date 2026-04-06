<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Correlation extends Model
{
    use HasFactory;

    protected $fillable = [
        'value',
        'correlation',
    ];
    public function coPos()
{
    return $this->hasMany(COPO::class, 'correlation_id');
}
}