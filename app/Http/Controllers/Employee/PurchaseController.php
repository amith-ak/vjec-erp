<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\Item;
use App\Models\Supplier;
use App\Models\AssetType;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Measurement;
use App\Models\TaxTitle;
use App\Models\Rack;
use App\Models\PurchaseItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with('items')->latest()->get();
        return view('employee.stock.purchases.index', compact('purchases'));
    }

    public function create()
    {
        $items = Item::all();
        $suppliers = \App\Models\Supplier::all();
        return view('employee.stock.purchases.create', compact('items', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_no' => 'required|string|max:255',
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_date' => 'required|date',
            'total_amount' => 'required|numeric',
            'invoice_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.rate' => 'required|numeric|min:0',
        ]);

        // Upload file if available
        $filePath = null;
        if ($request->hasFile('invoice_file')) {
            $filePath = $request->file('invoice_file')->store('invoices', 'public');
        }

        // Save purchase
        $purchase = Purchase::create([
            'invoice_no' => $validated['invoice_no'],
            'supplier_id' => $validated['supplier_id'],
            'purchase_date' => $validated['purchase_date'],
            'total_amount' => $validated['total_amount'],
            'invoice_file' => $filePath,
        ]);

        // Save purchase items
        foreach ($validated['items'] as $item) {
            PurchaseItem::create([
                'purchase_id' => $purchase->id,
                'item_id' => $item['item_id'],
                'quantity' => $item['quantity'],
                'rate' => $item['rate'],
                'amount' => $item['quantity'] * $item['rate'],
            ]);
        }

        return redirect()->route('purchases.index')->with('success', 'Purchase saved.');
    }


    public function show($id)
        {
            $purchase = Purchase::with('items')->findOrFail($id);

           
            $assignedItemIds = $purchase->items->pluck('id')->toArray();

            
            $availableItems = Item::whereNotIn('id', $assignedItemIds)->get();

            $suppliers = Supplier::all();
            $assetTypes = AssetType::all();
            $categories = Category::all();
            $subcategories = SubCategory::all();
            $measurements = Measurement::all();
            $taxes = TaxTitle::all();
            $racks = Rack::all();

            return view('employee.stock.purchases.show', compact(
                'purchase',
                'availableItems',
                'suppliers',
                'assetTypes',
                'categories',
                'subcategories',
                'measurements',
                'taxes',
                'racks'
            ));
        }


    public function edit(Purchase $purchase)
    {
        $purchase->load('purchaseItems.item');
         $items = \App\Models\Item::all();
        $suppliers = \App\Models\Supplier::all();
        $purchase->load('items');
        return view('employee.stock.purchases.edit', compact('purchase','suppliers', 'items'));
    }

    public function update(Request $request, Purchase $purchase)
    {
        $validated = $request->validate([
            'invoice_no' => 'required|string|max:255',
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_date' => 'required|date',
            'total_amount' => 'required|numeric',
            'invoice_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.rate' => 'required|numeric|min:0',
        ]);

        // Handle new invoice file
        if ($request->hasFile('invoice_file')) {
            if ($purchase->invoice_file) {
                Storage::disk('public')->delete($purchase->invoice_file);
            }
            $purchase->invoice_file = $request->file('invoice_file')->store('invoices', 'public');
        }

        $purchase->update([
            'invoice_no' => $validated['invoice_no'],
            'supplier_id' => $validated['supplier_id'],
            'purchase_date' => $validated['purchase_date'],
            'total_amount' => $validated['total_amount'],
        ]);

        // Delete and reattach items
        PurchaseItem::where('purchase_id', $purchase->id)->delete();

        foreach ($validated['items'] as $item) {
            PurchaseItem::create([
                'purchase_id' => $purchase->id,
                'item_id' => $item['item_id'],
                'quantity' => $item['quantity'],
                'rate' => $item['rate'],
                'amount' => $item['quantity'] * $item['rate'],
            ]);
        }

        return redirect()->route('purchases.index')->with('success', 'Purchase updated.');
    }

    public function destroy(Purchase $purchase)
    {
        if ($purchase->invoice_file) {
            Storage::disk('public')->delete($purchase->invoice_file);
        }

        $purchase->items()->delete();
        $purchase->delete();

        return redirect()->route('purchases.index')->with('success', 'Purchase deleted.');
    }
    public function storeItemAjax(Request $request)
    {
        $request->validate([
            'item_name' => 'required|string|max:255',
            'item_code' => 'nullable|string|max:255',
            'asset_type_id' => 'required|exists:asset_types,id',
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'required|exists:subcategories,id',
            'measurement_id' => 'required|exists:measurements,id',
            'tax_id' => 'nullable|exists:tax_titles,id',
            'rack_id' => 'nullable|exists:racks,id',
            'model_no' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
            'minimum_level' => 'nullable|numeric',
            'current_stock_count' => 'nullable|numeric',
            'description' => 'nullable|string',
        ]);

        $item = Item::create($request->all());

        return response()->json($item);
    }
    public function assignItem(Request $request, Purchase $purchase)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|numeric|min:1',
            'rate' => 'required|numeric|min:0',
        ]);

        $item = Item::findOrFail($request->item_id);

        $purchase->items()->attach($item->id, [
            'quantity' => $request->quantity,
            'rate' => $request->rate,
            'amount' => $request->quantity * $request->rate,
        ]);
        $item = Item::findOrFail($request->item_id);
        $item->current_stock_count = ($item->current_stock_count ?? 0) + $request->quantity;
        $item->save();

        return redirect()->route('purchases.show', $purchase)->with('success', 'Item assigned to purchase.');
    }
    public function removeItem(Purchase $purchase, Item $item)
    {
        $purchase->items()->detach($item->id);
        return redirect()->route('purchases.show', $purchase)->with('success', 'Item removed from purchase.');
    }

}
