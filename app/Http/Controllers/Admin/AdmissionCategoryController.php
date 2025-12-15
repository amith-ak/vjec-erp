<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdmissionCategory;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class AdmissionCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function Index(Request $request)
    {
        $categories = AdmissionCategory::all();     
        return view('admin.admissionCategory.index',compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.admissionCategory.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    
       $request->validate([
        'title'             => 'required|string|max:200|unique:admission_categories',
        'description'       => 'nullable|string|max:5000',
                
          ]);
        $requests = [
            'title'            =>  $request->title,
            'description'      =>  $request->description, 
            'status'           =>  1,           
        ];
        AdmissionCategory::create($requests);
        Alert::success('Success', 'Updated Successfully');
        return redirect('admin/admission-categories');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category  =   AdmissionCategory::find($id);
        return view('admin.admissionCategory.edit',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category  =   AdmissionCategory::find($id);
        $request->validate([
            'title'             => 'required|string|max:200',
            'description'       => 'nullable|string|max:5000',
                    
              ]);
              $requests = [
                'title'            =>  $request->title,
                'description'      =>  $request->description, 
                'status'           =>  1,           
            ];
        $category->fill($requests)->save();
        Alert::success('Success', 'Updated Successfully');    
        return redirect('admin/admission-categories');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
