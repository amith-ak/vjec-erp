<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Payscale;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class PayscaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $payscales =  Payscale::all(); // Or paginate if needed
            return DataTables::of($payscales)
                ->addIndexColumn()
                ->addColumn('action', function($row) {
                    return '<a href="'.route('payscales.edit', $row->id).'" class="btn btn-primary btn-sm">Edit</a>';
                })
                ->addColumn('title', function($row) {
                    return $row->title; 
                })
               
                ->addColumn('grade', function ($row) {
                    return $row->viewGrade->grade_name ?? 'N/A'; // Safe null check for department title
                })
                ->addColumn('payFrequency', function($row) {
                     return $row->payFrequency;
                })
                ->addColumn('incrementPeriod', function($row) {
                   
                    return $row->incrementPeriod; 
                })
                ->addColumn('incrementAmount', function($row) {
                   
                    return $row->incrementAmount; 
                })
               
            
                ->addColumn('status', function($row) {
                    
                    if ($row->status == 1) {
                        return '<a href="'.route('payscales.toggle', $row->id).'"><span class="badge bg-success">Active</span></a>'; // Green for active
                    } else {
                        return '<a href="'.route('payscales.toggle', $row->id).'"><span class="badge bg-danger">Inactive</span></a>'; // Red for inactive
                    }
                })
                ->addColumn('action', function ($row) {
                    return '<a href="'.route('payscales.edit', $row->id).'" class="editBranch btn btn-primary btn-sm">Edit</a>';
                })
                ->rawColumns(['status','action'])
                ->make(true);
        }
        return view('admin.payscale.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
      $grades  =  Grade::where('status',1)->get();
      return view('admin.payscale.create',compact('grades'))  ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|string|max:200|unique:payscales',
            'payFrequency'      => 'nullable|string|max:200',
            'gradeId'           => 'nullable|numeric', 
            'incrementAmount'   => 'nullable',
            'incrementPeriod'   => 'nullable',                  
        ]);
        $requests = [
            'title'              =>  $request->title,
            'payFrequency'       =>  $request->payFrequency,    
            'gradeId'            =>  $request->gradeId, 
            'incrementAmount'    =>  $request->incrementAmount,  
            'incrementPeriod'    =>  $request->incrementPeriod, 
            'status'             =>  1,           
        ];
        Payscale::create($requests);
        Alert::success('Success', 'Updated Successfully');
        return redirect('admin/payscales');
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
        $payscale =  Payscale::findorfail($id);
        $grades   =  Grade::where('status',1)->get();
        return view('admin.payscale.edit',compact('grades','payscale'))  ;

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $payscale  =  Payscale::findorfail($id);
       
        $request->validate([
            'title'             => 'required|string|max:200',
            'payFrequency'      => 'nullable|string|max:200',
            'gradeId'           => 'nullable|numeric', 
            'incrementAmount'   => 'nullable',
            'incrementPeriod'   => 'nullable',                  
        ]);
        $requests = [
            'title'              =>  $request->title,
            'payFrequency'       =>  $request->payFrequency,    
            'gradeId'            =>  $request->gradeId, 
            'incrementAmount'    =>  $request->incrementAmount,  
            'incrementPeriod'    =>  $request->incrementPeriod, 
            'status'             =>  1,           
        ];
        $payscale->fill($requests)->save();
        Alert::success('Success', 'Updated Successfully');    
        return redirect('admin/payscales');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
