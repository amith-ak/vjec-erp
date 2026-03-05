<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_type_id',
        'category_id',
        'sub_category_id',
        'item_name',
        'item_code',
        'description',
        'measurement_id',
        'tax_id',
        'supplier_id',
        'minimum_level',
        'current_stock_count',
        'status',
        'rack_id',
        'model_no',
    ];

   
    public function assetType()
    {
        return $this->belongsTo(AssetType::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class);
    }

    public function measurement()
    {
        return $this->belongsTo(Measurement::class);
    }

    public function tax()
    {
        return $this->belongsTo(TaxTitle::class, 'tax_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function rack()
    {
        return $this->belongsTo(Rack::class);
    }

    public function purchases()
    {
        return $this->belongsToMany(Purchase::class, 'purchase_items')
                    ->withPivot('quantity', 'rate', 'amount')
                    ->withTimestamps();
    }

     public function bin()
    {
        return $this->belongsTo(Bin::class, 'bin_id');
    }
}
