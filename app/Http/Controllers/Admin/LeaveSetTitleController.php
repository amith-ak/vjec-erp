<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GroupSession;
use App\Models\LeaveSetTitle;
use App\Models\WorkSession;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class LeaveSetTitleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $workSessions  =  WorkSession::where('status',1)->get();
   
        if ($request->ajax()) {
            $titles = LeaveSetTitle::all();
            $modelname = 'LeaveSetTitle';
            return DataTables::of($titles)
                ->addIndexColumn()
                ->addColumn('title', function ($title) {
                    return $title->title; // Display title
                })
                ->addColumn('status', function($row) use ($modelname) {
                    $checked = $row->status == 1 ? 'checked' : '';
                    $statusText = $row->status == 1 ? 'Active' : 'Inactive';

                    return '<div class="demo-vertical-spacing">
                                <label class="switch">
                                    <input type="checkbox" data-model="'.$modelname.'" class="switch-input is-valid status-toggle" data-id="'.$row->id.'" '.$checked.'>
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label">'.$statusText.'</span>
                                </label>
                            </div>';
                })          
                
                ->addColumn('action', function ($title) {
                    $btn = '<a href="'.route('leave-set-title.edit', $title->id).'" class="editBranch btn btn-secondary btn-sm" >Edit</a>';
                    $btn .= '<a href="'.route('leave-set-title.show', $title->id).'" class="btn btn-primary btn-sm" style="margin-left:5px;">View</a>';
                    $btn .= ' <button type="button"  class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addNewShift" onclick="getTitle(' . $title->id . ')">  Assign  </button>';
                    return $btn;
                })
                ->rawColumns(['status', 'action']) // Allow HTML for status and action columns
                ->make(true);
        }    
        return view('admin.LeaveSet.index',compact('workSessions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.LeaveSet.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|string|max:200|unique:branches',
                    
        ]);
        $requests = [
            'title'            =>  $request->title,           
            'status'           =>  1,   
        ];
        LeaveSetTitle::create($requests);
        Alert::success('Success', 'Updated Successfully');
        return redirect()->route('leave-set-title.index');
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
        $setTitle  =   LeaveSetTitle::find($id);
        return view('admin.LeaveSet.edit',compact('setTitle'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $setTitle  =   LeaveSetTitle::findOrFail($id);
        $request->validate([
            'title' => 'required|string|max:200|unique:leave_set_titles,title,' . $id, // Ensure unique title, excluding current policy type
        ]);
      
         
        $setTitle->update([
            'title' => $request->title,
          ]);
      
        Alert::success('Success', 'Updated successfully');
      
        return redirect()->route('leave-set-title.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function assignShift($id)
   {
    $groupTitle    =  LeaveSetTitle::find($id);
    $workSessions  =  WorkSession::where('status',1)->get();
    return view('admin.WorkSession.assign-leave-set', compact('groupTitle','workSessions'));
 
   }
   public function storeassignShift(Request $request)
   {
    $request->validate([
        'titleId'         => 'required|numeric',     
        'session_id'      => 'required|numeric',        
    ]);
    $groupSession  = new GroupSession();
    $groupSession->group_title_id =  $request->titleId;
    $groupSession->session_id     =  $request->session_id;
    $groupSession->status         =  1;
    $groupSession->save();
    Alert::success('Success', 'Assigned Successfully');
    return back();
   }
}
