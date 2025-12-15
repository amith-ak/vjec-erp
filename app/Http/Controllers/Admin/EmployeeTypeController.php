<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmployeeType;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class EmployeeTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {       
        if ($request->ajax()) {
            $types = EmployeeType::latest()->get();
       
            return DataTables::of($types)
                    ->addIndexColumn()
                    ->addColumn('status', function($row) {
                        // Add conditional classes based on the status value
                        if ($row->status == 1) {
                            return '<span class="badge bg-success">Active</span>'; // Green for active
                        } else {
                            return '<span class="badge bg-danger">Inactive</span>'; // Red for inactive
                        }
                        if ($row->category == "academic") {
                            return '<span class="badge bg-label-primary">Academic</span>'; // Green for active
                        } else {
                            return '<span class="badge bg-label-info">Non Academic</span>'; // Red for inactive
                        }
                    })
                    ->addColumn('action', function($row){   
                           $btn = '<a href="javascript:void(0)" data-toggle="tooltip"  data-id="'.$row->id.'" data-original-title="Edit" class="edit btn btn-primary btn-sm editType">Edit</a>';   
                             return $btn;
                    })
                    
                   
                    ->rawColumns(['status','action'])
                    ->make(true);
                }
                else
                {
                    $types = EmployeeType::all();
                }
       
        return view('admin.empType.all',compact('types'));
    }
   
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.empType.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       
        $request->validate([
            'title'    => 'required|string|max:200',           
            'category' => 'nullable|string|max:200',          
            'title' => 'required|string|max:200',           
            'code'  => 'nullable|string|max:200',          
   
        ]); 
        if(EmployeeType::where('title',$request->title)->exists())
        {
            $employeeType = EmployeeType::where('title',$request->title)->first();
       
            if ($employeeType) {
                return redirect()->back()->withErrors(['error' => 'Title already exists.'])->withInput();
            }
        }
        else{
            $requests = [
                'title'         =>  $request->title,
                'category'      =>  $request->description, 
                'code'          =>  $request->code, 
                'status'        =>  1,           
            ];
            EmployeeType::create($requests);
            Alert::success('Success', 'Updated Successfully');
            return redirect('admin/employeeTypes');
        }
    }
    public function storeOld(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:200',           
            'category' => 'nullable|string|max:200',          
   
        ]);
        if(EmployeeType::where('title',$request->title)->exists())
        {
            $employeeType = EmployeeType::where('title',$request->title)->first();
       
            if ($employeeType) {
                return redirect()->back()->withErrors(['error' => 'Title already exists.'])->withInput();
            }
        }
       
     if($request->id)  
     {
        $employeeType = EmployeeType::updateOrCreate(
            ['id' => $request->id],
           
            ['title' => $request->title,'category' => $request->category, 'status' => "1"]
        );
     }
     else
     {
        $employeeType = EmployeeType::updateOrCreate(
            ['id' => $request->id],
            ['title' => $request->title],
            ['title' => $request->title,'category' => $request->category, 'status' => "1"]
        );
     }
       
  //return $employeeType;
        EmployeeType::updateOrCreate(['id' => $request->id],
                ['title' => $request->title,'category' => $request->category, 'status' => "1"]);  

 
        return response()->json(['success'=>'Employee type saved successfully.']);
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
    public function edit($id)
    {
        $type = EmployeeType::find($id);
        return view('admin.empType.edit',compact('type'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $type = EmployeeType::find($id);
        $request->validate([
            'title'    => 'required|string|max:200',           
            'category' => 'nullable|string|max:200',          
            'code'     => 'nullable|string|max:200',          
   
        ]);
        $type->update(
          ['title' => $request->title,'category' => $request->category, 'status' => "1"]);  
       
        Alert::success('Success', 'Updated Successfully');
        return redirect('admin/employeeTypes');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       dd($id);
    }
}
