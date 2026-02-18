<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Holiday;
use App\Models\HolidaySet;
use App\Models\LeaveSetTitle;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use RealRashid\SweetAlert\Facades\Alert;



class HolidayController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $holidays = Holiday::query();

            return DataTables::of($holidays)
                ->addIndexColumn()
                ->addColumn('recurring', fn($holiday) => $holiday->recurring ? 'Yes' : 'No')
                ->addColumn('status', function ($holiday) {
                    $toggleRoute = route('holiday.toggle', $holiday->id);
                    $badgeClass = $holiday->status == '1' ? 'bg-success' : 'bg-danger';
                    $statusText = $holiday->status == '1' ? 'Active' : 'Inactive';

                    return "<a href='{$toggleRoute}'><span class='badge {$badgeClass}'>{$statusText}</span></a>";
                })
                ->addColumn('action', function ($holiday) {
                    $editRoute = route('holiday.edit', $holiday->id);
                    $deleteRoute = route('holiday.destroy', $holiday->id);

                    return "<a href='{$editRoute}' class='btn btn-primary btn-sm'>Edit</a>
                            <form action='{$deleteRoute}' method='POST' style='display:inline'>
                                " . csrf_field() . "
                                " . method_field('DELETE') . "
                                <button type='submit' class='btn btn-danger btn-sm'>Delete</button>
                            </form>";
                })
                ->rawColumns(['status', 'action']) // Render status and action as raw HTML
                ->make(true);
        }

        return view('admin.holiday.index');
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.holiday.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    // Validate the input
    $request->validate([
        'title'       => 'required|string|max:200|unique:holidays,title',       
        'start_date'  => 'required|date',
        'end_date'    => 'nullable|date',
        'recurring'   => 'required|boolean',
        'type'        => 'nullable|string|max:255',
   
    ]);
    $holiday = new Holiday;
    $holiday->title      =  $request->title; 
    $holiday->start_date =  $request->start_date; 
    $holiday->end_date   =  $request->end_date;
    $holiday->recurring  =  $request->recurring; 
    $holiday->type       =  $request->type; 
    $holiday->status     =  1;
    $holiday->save();   
    Alert::success('Success', 'Holiday created successfully');
    return redirect()->route('holiday.index');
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
        //
        $holiday = Holiday::findOrFail($id);
        return view('admin.holiday.edit',compact('holiday'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        
        // Validate the input
        $request->validate([
            'title'       => 'required|string|max:200|unique:holidays,title,' . $id,
            'date'        => 'required|date',
            'recurring'   => 'required|boolean',
            'type'        => 'nullable|string|max:255',
           // 'status'      => 'required|boolean',
        ]);
    
        // Find the holiday record by ID
        $holiday = Holiday::findOrFail($id);
    
        // Update the holiday
        $holiday->update([
            'title'      => $request->title,
            'date'       => $request->date,
            'recurring'  => $request->recurring,
            'type'       => $request->type,
          //  'status'     => $request->status,
        ]);
    
        // Flash a success message
        Alert::success('Success', 'Holiday updated successfully');
        
        // Redirect to the index page
        return redirect()->route('holiday.index');
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
   
        $holiday = Holiday::findOrFail($id);        
        $holiday->delete();
        Alert::success('Success', 'Holiday deleted successfully');
        return redirect()->route('holiday.index');
    }


public function toggle($id)
{
    $holiday = Holiday::findOrFail($id);
    $holiday->status = $holiday->status == '1' ? '0' : '1';
    $holiday->save();

    Alert::success('Success', 'Status updated successfully');
    return redirect()->route('holiday.index');
}
public function viewHolidaySetw(Request $request)
{
    $holidaySets  =  HolidaySet::all();
    return view('admin.holiday.view-all-holidaySets',compact('holidaySets'));
   
}
public function viewHolidaySet(Request $request)
{
 if ($request->ajax()) {
     $holidaySets = HolidaySet::with('viewGroupTitle', 'viewHoliday')->get();
     $modelname = 'HolidaySet';
     
     return DataTables::of($holidaySets)
         ->addIndexColumn()          
        
         ->addColumn('title', function ($setValue) {
             return $setValue->viewGroupTitle->title ?? 'N/A';
         })
         ->addColumn('holiday', function ($setValue) {
             return $setValue->viewHoliday->title ?? 'N/A';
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
             $btn = '<a href="'.route('holiday-set.edit', $setValue->id).'" class="editBranch btn btn-primary btn-sm">Edit</a>';
             $btn .= '<a href="'.route('holiday-set.show', $setValue->id).'" class="btn btn-primary btn-sm">View</a>';
             return $btn;
         })
         ->rawColumns(['status','action'])
         ->make(true);
 } else {
    $holidaySets  =  HolidaySet::with('viewGroupTitle', 'viewHoliday')->get();
 }
    return view('admin.holiday.view-all-holidaySets',compact('holidaySets'));
   
 
 //return view('admin.LeaveSet.view-all-set', compact('setValues'));
}
public function createHolidaySet()
{
    $holidays     =  Holiday::where('status',1)->get();
    $groupTitles  =  LeaveSetTitle::all();   
    return view('admin.holiday.create-holiday-set', compact('holidays','groupTitles'));

}
public function storeHolidaySet(Request $request)
{
    $request->validate([
        'title_id'       => 'required|numeric',     
        'holiday_id'     => 'required|numeric',
          ]);

        
          $requests = [
            'group_title_id '  =>  $request->title_id,           
            'holiday_id '      =>  $request->holiday_id,
            'status'           =>  1,
        ];
        $set                 =   new HolidaySet;
        $set->group_title_id =   $request->title_id ;
        $set->holiday_id     =   $request->holiday_id ;    
        $set->status         =   1; 
        $set->save(); 
      
        Alert::success('Success', 'Updated Successfully');
        return redirect()->route('holiday-set.index');    
}
public function calendar()
    {
        return view('admin.holiday.calendar');
    }
    public function getCalendarEvents()
    {
        $holidays = Holiday::all();

        $events = $holidays->map(function ($holiday) {
            return [
                'title' => $holiday->title,
                'start' => $holiday->start_date ? \Carbon\Carbon::parse($holiday->start_date)->toDateString() : null,
                'end'   => $holiday->end_date ? \Carbon\Carbon::parse($holiday->end_date)->addDay()->toDateString() : null,
                'color' => 'red', // optional: make holidays red
            ];
        });

        return response()->json($events);
    }

}
