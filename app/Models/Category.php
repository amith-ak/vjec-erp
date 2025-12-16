<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'asset_type_id', 'name', 'description', 'status'
    ];

    public function assetType()
    {
        return $this->belongsTo(AssetType::class);
    }
}
