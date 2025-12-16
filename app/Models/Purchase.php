<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = [
        'supplier_id', 'invoice_no', 'purchase_date', 'total_amount', 'invoice_file'
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function items()
    {
        return $this->belongsToMany(Item::class, 'purchase_items')
                    ->withPivot('quantity', 'rate', 'amount')
                    ->withTimestamps();
    }
    public function purchaseItems()
    {
        return $this->hasMany(PurchaseItem::class);
    }
}


