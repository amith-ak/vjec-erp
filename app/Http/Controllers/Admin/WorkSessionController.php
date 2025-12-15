<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkSession;
use Carbon\Carbon;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class WorkSessionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   
    public function index(Request $request)
    {
     if ($request->ajax()) {
        $sessions   =   WorkSession::where('status',1)->get();
     
         $modelname = 'WorkSession';         
         return DataTables::of($sessions)
             ->addIndexColumn() 
             ->addColumn('title', function ($session) {
                 return $session->title ?? 'N/A';
             })
             ->addColumn('inTime', function ($session) {
               
                return Carbon::parse($session->inTime)->format('h:i A') ?? 'N/A';
           
            })
            ->addColumn('outTime', function ($session) {
               
                return Carbon::parse($session->outTime)->format('h:i A') ?? 'N/A';
           
            })
            ->addColumn('halfDay', function ($session) {
               
                return Carbon::parse($session->halfDay)->format('h:i A') ?? 'N/A';
           
            })
            ->addColumn('oneHrTime', function ($session) {
                return Carbon::parse($session->oneHrTime)->format('h:i A') ?? 'N/A';
            })
            ->addColumn('twoHrTime', function ($session) {
              
                return Carbon::parse($session->twoHrTime)->format('h:i A') ?? 'N/A';
           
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
             ->addColumn('action', function ($setValue) {
                 $btn = '<a href="'.route('work-sessions.edit', $setValue->id).'" class="editBranch btn btn-primary btn-sm">Edit</a>';
                 $btn .= '<a href="'.route('work-sessions.show', $setValue->id).'" class="btn btn-primary btn-sm">View</a>';
                 return $btn;
             })
             ->rawColumns(['status','action'])
             ->make(true);
     } else {
        $sessions   =   WorkSession::where('status',1)->get();     
     }
     
     return view('admin.workSession.index',compact('sessions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.workSession.create');
   
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       
        $request->validate([
            'title'    =>  'required',           
            'inTime'   =>  'required|date_format:H:i',  
            'outTime'  =>  'required|date_format:H:i|after:inTime',  
             ]);
     
        $inTime               = Carbon::createFromFormat('H:i', $request->input('inTime'));
        $outTime              = Carbon::createFromFormat('H:i', $request->input('outTime'));       
        $totalWorkingHours    = $inTime->diffInMinutes($outTime) / 60;
        $halfDayTime          = $totalWorkingHours / 2;
        $oneHourBeforeOutTime = $outTime->copy()->subHour()->format('H:i');
      
        $twoHoursBeforeOutTime = $outTime->copy()->subHours(2)->format('H:i');
       
        $session    =   new WorkSession;
        //$time->format('h:i A'),
        $session->title   =   $request->title;
        $session->inTime  =   $inTime;
        $session->outTime =   $outTime;
        $session->halfDay =   $request->halfdayTime;        
        $session->afternoonstartTime =   $request->afternoonstartTime;
       
        $session->oneHrTime =   $oneHourBeforeOutTime;
        $session->twoHrTime =   $twoHoursBeforeOutTime;
        $session->status    =   1;
        $session->save();
        Alert::success('Success', 'Updated Successfully');
        return redirect()->route('work-sessions.index');
    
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
       
        $session    =    WorkSession::find($id);
        return view('admin.workSession.edit',compact('session'));
    
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title'    =>  'required',           
            'inTime'   =>  'required|date_format:H:i',  
            'outTime'  =>  'required|date_format:H:i|after:inTime',  
             ]);
     
        $inTime               = Carbon::createFromFormat('H:i', $request->input('inTime'));
        $outTime              = Carbon::createFromFormat('H:i', $request->input('outTime'));       
        $totalWorkingHours    = $inTime->diffInMinutes($outTime) / 60;
        $halfDayTime          = $totalWorkingHours / 2;
        $oneHourBeforeOutTime = $outTime->copy()->subHour()->format('H:i');
      
        $twoHoursBeforeOutTime = $outTime->copy()->subHours(2)->format('H:i');
       
        $session    =    WorkSession::find($id);
       
        //$time->format('h:i A'),
        $session->title   =   $request->title;
        $session->inTime  =   $inTime;
        $session->outTime =   $outTime;
        $session->halfDay =   $request->halfdayTime;        
        $session->afternoonstartTime =   $request->afternoonstartTime;
       
        $session->oneHrTime =   $oneHourBeforeOutTime;
        $session->twoHrTime =   $twoHoursBeforeOutTime;
        $session->status    =   1;
        $session->save();
        Alert::success('Success', 'Updated Successfully');
        return redirect()->route('work-sessions.index');
    
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function viewworkSessions(string $id)
    {
        //
    }
}
