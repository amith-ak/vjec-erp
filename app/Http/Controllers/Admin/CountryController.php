<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {           
        if ($request->ajax()) {
            $countries = Country::all();
       
            return DataTables::of($countries)
                    ->addIndexColumn()
                    ->addColumn('status', function($row) {
                        // Add conditional classes based on the status value
                        if ($row->status == 1) {
                            return '<a href="'.route('country.toggle', $row->id).'"><span class="badge bg-success">Active</span></a>'; // Green for active
                        } else {
                            return '<a href="'.route('country.toggle', $row->id).'"><span class="badge bg-danger">Inactive</span></a>'; // Red for inactive
                        }
                    })
                    ->addColumn('action', function($row){                       
                           
                        return  '<a href="'.route('country.edit', $row->id).'"  data-id="' . $row->id . '" data-original-title="Edit" class="btn btn-primary btn-sm">Edit</a>';
                              
                    })
                   
                    ->rawColumns(['status','action'])
                    ->make(true);
                }
                else
                {
                    $countries = Country::all();
                }
        return view('admin.country.index',compact('countries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('admin.country.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|string|max:200|unique:allied_branches',
                 
        ]);
        $requests = [
            'title'            =>  $request->title,           
            'status'           =>  1,           
        ];
        Country::create($requests);
        Alert::success('Success', 'Created Successfully');
        return redirect('admin/country');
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
       $country  =  Country::find($id);
       return view('admin.country.edit',compact('country'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $country     =   Country::find($id);
        $request->validate([
            'title'             => 'required|string|max:200',           
                     
        ]);
        $requests = [
            'title'            =>  $request->title,          
        ];
        $country->fill($requests)->save();
        Alert::success('Success', 'Updated Successfully');    
        return redirect('admin/country');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
