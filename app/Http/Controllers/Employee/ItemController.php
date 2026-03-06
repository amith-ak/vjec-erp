<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Purchase;
use App\Models\Category;
use App\Models\Department;
use App\Models\Location;
use App\Models\ItemAssignment;
use App\Models\AssetType;
use App\Models\Measurement;
use App\Models\TaxTitle;
use App\Models\Rack;
use App\Models\Bin;
use App\Models\Supplier;
use App\Models\SubCategory;
use App\Models\Brand;

class ItemController extends Controller
{
  public function index(Request $request)
{
    $assetTypes = AssetType::where('status', 'active')->get();
    $SubCategories = SubCategory::where('status', 'active')->get();
    $mesurements = Measurement::where('status', 'active')->get();
    $taxes = TaxTitle::where('status', 'active')->get();
    $racks = Rack::where('status', 'active')->get();
    $bins = Bin::where('status', 'active')->get();
    $suppliers = Supplier::where('status', 'active')->get();
    $brands = Brand::where('status', 'active')->get();


    // Start query with relationships
    $query = Item::with(['assetType', 'category', 'subCategory', 'measurement', 'tax', 'supplier', 'rack', 'bin']);

    // Apply search filter
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('item_name', 'LIKE', "%{$search}%")
              ->orWhere('item_code', 'LIKE', "%{$search}%")
              ->orWhere('model_no', 'LIKE', "%{$search}%")
              ->orWhere('description', 'LIKE', "%{$search}%");
        });
    }

    // Apply asset type filter
    if ($request->filled('asset_type')) {
        $query->where('asset_type_id', $request->asset_type);
    }

    // Apply category filter
    if ($request->filled('category')) {
        $query->where('category_id', $request->category);
    }

    // Apply sub category filter
    if ($request->filled('Subcategory')) {
        $query->where('sub_category_id', $request->Subcategory);
    }

    // Apply status filter
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Apply supplier filter
    if ($request->filled('supplier')) {
        $query->where('supplier_id', $request->supplier);
    }

    // Apply stock range filters
    if ($request->filled('min_stock')) {
        $query->where('current_stock_count', '>=', $request->min_stock);
    }

    if ($request->filled('max_stock')) {
        $query->where('current_stock_count', '<=', $request->max_stock);
    }

    // Apply rack filter
    if ($request->filled('rack')) {
        $query->where('rack_id', $request->rack);
    }

    // Apply bin filter
    if ($request->filled('bin')) {
        $query->where('bin_id', $request->bin);
    }

    // Apply date filters
    if ($request->filled('date_from')) {
        $query->whereDate('created_at', '>=', $request->date_from);
    }

    if ($request->filled('date_to')) {
        $query->whereDate('created_at', '<=', $request->date_to);
    }

    if ($request->filled('brand')) {
        $query->where('brand_id', $request->brand);
    }

    // Get results with pagination
    $items = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

    return view('employee.stock.items.index', compact(
        'items', 
        'assetTypes', 
        'SubCategories', 
        'mesurements', 
        'taxes', 
        'racks', 
        'bins', 
        'suppliers',
        'brands'
    ));
}

    public function create()
    {
        $assetTypes = AssetType::where('status', 'active')->get();
        $SubCategories = SubCategory::where('status', 'active')->get();
        $mesurements = Measurement::where('status', 'active')->get();
        $taxes = TaxTitle::where('status', 'active')->get();
        $raks = Rack::where('status', 'active')->get();
        $bins = Bin::where('status', 'active')->get();
        $suppliers = Supplier::where('status', 'active')->get();
        $brands = Brand::where('status', 'active')->get();

        return view('employee.stock.items.create',compact('assetTypes','SubCategories','mesurements','taxes','raks','bins','suppliers','brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
          "itemName" => "required|string|max:255",
          "itemCode" => "required",
          "model_no" => "required",
          "no_of_items" => "required|integer|min:0",
          "asset_type_id" => "required|exists:asset_types,id",
          "sub_category_id" => "required|exists:categories,id",
          "measurement_id" => "required|exists:measurements,id",
          "supplier_id" => "required|exists:suppliers,id",
          "tax_id" => "required|exists:tax_titles,id",
          "bin_id" => "required|exists:bins,id",
          "status" => "required|string|in:active,inactive",
          "description" => "nullable|string|max:1000",
          "brand_id" => "nullable|exists:brands,id"
        ]);

        $item = new Item();
        $item->item_name = $request->itemName;
        $item->item_code = $request->itemCode;
        $item->model_no = $request->model_no;
        $item->current_stock_count = $request->no_of_items;
        $item->total_stock_count = $request->no_of_items;
        $item->asset_type_id = $request->asset_type_id;
        $item->sub_category_id = $request->sub_category_id;

        $subCategory = SubCategory::find($request->sub_category_id);
      
        $item->category_id =  $subCategory->id;

        $item->measurement_id = $request->measurement_id;
        $item->supplier_id = $request->supplier_id;
        $item->tax_id = $request->tax_id;
        $item->bin_id = $request->bin_id;
        $item->status = $request->status;
        $item->description = $request->description;
        $item->brand_id = $request->brand_id;
        $item->save();


        return redirect()->route('items.index')->with('success', 'Item created successfully.');
    }

    public function edit($id)
{
    $item = Item::findOrFail($id);
    $assetTypes = AssetType::where('status', 'active')->get();
    $SubCategories = SubCategory::where('status', 'active')->get();
    $mesurements = Measurement::where('status', 'active')->get();
    $taxes = TaxTitle::where('status', 'active')->get();
    $raks = Rack::where('status', 'active')->get();
    $bins = Bin::where('status', 'active')->get();
    $suppliers = Supplier::where('status', 'active')->get();
    $brands = Brand::where('status', 'active')->get();

    return view('employee.stock.items.edit', compact('item', 'assetTypes', 'SubCategories', 'mesurements', 'taxes', 'raks', 'bins', 'suppliers', 'brands'));
}

public function update(Request $request, $id)
{
    $request->validate([
        "itemName" => "required|string|max:255",
        "itemCode" => "required",
        "model_no" => "required",
        "no_of_items" => "required|integer|min:0",
        "asset_type_id" => "required|exists:asset_types,id",
        "sub_category_id" => "required|exists:categories,id",
        "measurement_id" => "required|exists:measurements,id",
        "supplier_id" => "required|exists:suppliers,id",
        "tax_id" => "required|exists:tax_titles,id",
        "bin_id" => "required|exists:bins,id",
        "status" => "required|string|in:active,inactive",
        "description" => "nullable|string|max:1000",
        "brand_id" => "nullable|exists:brands,id"
    ]);

    $item = Item::findOrFail($id);
    $item->item_name = $request->itemName;
    $item->item_code = $request->itemCode;
    $item->model_no = $request->model_no;
    $item->current_stock_count = $request->no_of_items;
    $item->total_stock_count = $request->no_of_items;
    $item->asset_type_id = $request->asset_type_id;
    $item->sub_category_id = $request->sub_category_id;
    $subCategory = SubCategory::find($request->sub_category_id);
    $item->category_id = $subCategory->id;
    $item->measurement_id = $request->measurement_id;
    $item->supplier_id = $request->supplier_id;
    $item->tax_id = $request->tax_id;
    $item->bin_id = $request->bin_id;
    $item->status = $request->status;
    $item->description = $request->description;
    $item->brand_id = $request->brand_id;
    $item->save();

    return redirect()->route('items.index')->with('success', 'Item updated successfully.');
}

public function show($id)
{
    $item = Item::with([
        'assetType',
        'category',
        'subCategory',
        'measurement',
        'supplier',
        'tax',
        'rack',
        'bin',
        'brand'
    ])->findOrFail($id);
    
    return view('employee.stock.items.show', compact('item'));
}

// Optional: Add toggle status method
public function toggleStatus($id)
{
    $item = Item::findOrFail($id);
    $item->status = $item->status == 'active' ? 'inactive' : 'active';
    $item->save();
    
    $status = $item->status == 'active' ? 'activated' : 'deactivated';
    return redirect()->back()->with('success', "Item {$status} successfully.");
}

// Make sure you have the destroy method
public function destroy($id)
{
    $item = Item::findOrFail($id);
    
    // Check if item has any dependencies before deleting
    if($item->purchases()->count() > 0 || $item->assignments()->count() > 0) {
        return redirect()->route('items.index')
            ->with('error', 'Cannot delete item because it has related purchases or assignments.');
    }
    
    $item->delete();
    
    return redirect()->route('items.index')
        ->with('success', 'Item deleted successfully.');
}


}
