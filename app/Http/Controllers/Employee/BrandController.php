<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;

class BrandController extends Controller
{
    //

        public function index()
        {
            $brands = Brand::all();
            return view('employee.stock.brands.index', compact('brands'));
        }

        public function create()
        {
            return view('employee.stock.brands.create');
        }

        public function store(Request $request)
        {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'status' => 'required|in:active,inactive',
            ]);

            $brand = new Brand();
            $brand->name = $request->name;
            $brand->description = $request->description;
            $brand->status = $request->status;
            $brand->save();

          return redirect('/employee/brands')->with('success', 'Brand created successfully.');
        }

        public function edit($id)
        {
            $brand = Brand::findOrFail($id);

            return view('employee.stock.brands.edit', compact('brand'));
        }

        public function update(Request $request, $id)
        {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'status' => 'required|in:active,inactive',
            ]);
            $brand = Brand::findOrFail($id);
            $brand->name = $request->name;
            $brand->description = $request->description;
            $brand->status = $request->status;
            $brand->save();

           return redirect('/employee/brands')->with('success', 'Brand updated successfully.');
        }

        public function destroy($id)
        {
            $brand = Brand::findOrFail($id);

            if ($brand->items()->count() > 0) {
                return redirect('/employee/brands')->with('error', 'Cannot delete brand with associated items.');
            }

            $brand->delete();

            return redirect('/employee/brands')->with('success', 'Brand deleted successfully.');
        }


}
