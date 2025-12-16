<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemAssignment extends Model
{
    protected $fillable = ['purchase_id', 'category_id', 'department_id', 'location_id', 'quantity'];


    public function purchase() {
        return $this->belongsTo(Purchase::class);
    }

    public function department() {
        return $this->belongsTo(Department::class);
    }

    public function location() {
        return $this->belongsTo(Location::class);
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }
}

