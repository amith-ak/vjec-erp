<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GroupSession;
use App\Models\LeaveSet;
use App\Models\LeaveSetTitle;
use App\Models\LeaveType;
use App\Models\WorkSession;
use Carbon\Carbon;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use SebastianBergmann\Environment\Console;
use Yajra\DataTables\Facades\DataTables;

class LeaveSetController extends Controller
{
  
   public function index(Request $request)
   {
   
    if ($request->ajax()) {
        $setValues = LeaveSet::with('viewTitle', 'viewCategory')->get();
        $modelname = 'LeaveSet';
        
        return DataTables::of($setValues)
            ->addIndexColumn()          
           
            ->addColumn('title', function ($setValue) {
                return $setValue->viewTitle->title ?? 'N/A';
            })
            ->addColumn('leaveType', function ($setValue) {
                return $setValue->viewCategory->title ?? 'N/A';
            })
            ->addColumn('count', function ($setValue) {
                return $setValue->count ?? 'N/A';
            })
            ->addColumn('minCount', function ($setValue) {
                return $setValue->minCount ?? 'N/A';
            })
            ->addColumn('minCount', function ($setValue) {
                return $setValue->minCount ?? 'N/A';
            })
            ->addColumn('maxCount', function ($setValue) {
                return $setValue->maxCount ?? 'N/A';
            })
            ->addColumn('durationCount', function ($setValue) {
                return $setValue->durationCount ?? 'N/A';
            })
            ->addColumn('period_start', function ($setValue) {
                return $setValue->period_start ?? 'N/A';
            })
            ->addColumn('period_end', function ($setValue) {
                return $setValue->period_end ?? 'N/A';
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
                $btn = '<a href="'.route('leave-set.edit', $setValue->id).'" class="editBranch btn btn-primary btn-sm">Edit</a>';
                $btn .= '<a href="'.route('leave-set.show', $setValue->id).'" class="btn btn-primary btn-sm">View</a>';
                
                return $btn;
            })
            ->rawColumns(['status','action'])
            ->make(true);
    } else {
        $setValues = LeaveSet::with('viewTitle', 'viewCategory')->get();
    }
    
    return view('admin.LeaveSet.view-all-set', compact('setValues'));
   }
   public function create()
   {
    $titles      =  LeaveSetTitle::where('status',1)->get();
    $leaveTypes  =  LeaveType::where('status',1)->get();
    return view('admin.LeaveSet.create-leave-set', compact('titles','leaveTypes'));
   }
   public function store(Request $request)
   {
     
     $request->validate([
        'title_id'         => 'required|numeric',     
        'leaveType_id'     => 'required|numeric',
        'count'            => 'required|max:50',
        'minCount'         => 'nullable',
        'maxCount'         => 'nullable',
        'durationCount'    => 'nullable',
        'period_start'     => 'required_if:needDate,1',
        'period_to'        => 'required_if:needDate,1',
    ]);
    if($request->period_start)
    {
        $periodStart  = Carbon::parse($request->period_start)->todateString();
    }
    else{

        $periodStart  = Carbon::parse(now())->startOfYear();
    }
    if($request->period_end)
    {
        $periodEnd  = Carbon::parse($request->period_end)->todateString();
    }
    else{

        $periodEnd  = Carbon::parse(now())->endOfYear();
    }

    $requests = [
        'leave_set_title_id'  =>  $request->title_id,           
        'leave_category_id'   =>  $request->leaveType_id, 
        'count'               =>  $request->count,
        'minCount'            =>  $request->minCount,
        'maxCount'            =>  $request->maxCount,
        'durationCount'       =>  $request->durationCount,
        'period_start'        =>  $periodStart,
        'period_end'          =>  $periodEnd,
        'status'              =>  1,
    ];
    LeaveSet::create($requests);
    Alert::success('Success', 'Updated Successfully');
    return redirect()->route('leave-set.index');

   }
   

}
