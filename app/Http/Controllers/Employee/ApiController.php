<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Subcategory;
use App\Models\Item;

class ApiController extends Controller
{
    public function getSubcategories($categoryId)
    {
        
        return response()->json(Subcategory::where('category_id',$categoryId)->get());
    }

    public function getItems($subcategoryId)
    {
        return response()->json(Item::where('sub_category_id',$subcategoryId)->get());
    }
}
