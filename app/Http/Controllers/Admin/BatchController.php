<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicBatch;
use App\Models\BatchBranch;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Scheme;
use App\Models\Tutor;
use Illuminate\Http\Request;
use Laravel\Ui\Presets\React;
use RealRashid\SweetAlert\Facades\Alert;


class BatchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $batches = AcademicBatch::all();

        return view('admin.batch.all', compact('batches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $schemes = Scheme::where('status',1)->get();
        return view('admin.batch.create',compact('schemes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
     
        $request->validate([
            'scheme_id' => 'required',
            'title' => 'required|string|max:200|unique:academic_batches',
            'startDate' => 'required|date', 
            'endDate'   => 'required|date',           
        ]);
        $requests = [
            'scheme_id'      =>  $request->scheme_id,
            'title'          =>  $request->title,
            'startDate'      =>  $request->startDate,    
            'endDate'        =>  $request->endDate,  
            'status'         =>  1,           
        ];
        AcademicBatch::create($requests);
        Alert::success('Success', 'Batch Created Successfully');
        return redirect('admin/batches');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $batch            =  AcademicBatch::findorfail($id);
        $branches         =  Branch::all();
        $batch_branches   =  BatchBranch::where('batch_id',$id)->get();    
        return view('admin.batch.single-batch',compact('batch','batch_branches','branches'));
    }

    
    public function edit(string $id)
    {
        $schemes = Scheme::where('status',1)->get();
        $batch  =  AcademicBatch::findorfail($id);
        return view('admin.batch.edit',compact('batch','schemes'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $batch =  AcademicBatch::find($id);
        $request->validate([
            'scheme_id' => 'required',
            'title' => 'required|string|max:200',
            'startDate' => 'required|date', 
            'endDate'   => 'required|date',           
        ]);
        $requests = [
            'scheme_id'      =>  $request->scheme_id,
            'title'          =>  $request->title,
            'startDate'      =>  $request->startDate,    
            'endDate'        =>  $request->endDate,  
            'status'         =>  1,           
        ];
        $batch->update($requests);
        Alert::success('Success', 'Updated Successfully');
        return redirect('admin/batches');
    }
    public function storeassignedBranch(Request $request,$id)
    {
        $batch =  AcademicBatch::find($id);
      
        $branchId =  $request->branchId;
      
        for($i=0;$i<count($branchId);$i++)
        {
            if(BatchBranch::where('batch_id',$batch->id)->where('branch_id', $branchId[$i])->exists())
            {
                $batchBranch = BatchBranch::where('batch_id',$batch->id)->where('branch_id', $branchId[$i])->first();
            }
            else
            {
                $batchBranch = new BatchBranch;
            }
           
            $batchBranch->batch_id  = $batch->id;
            $batchBranch->branch_id  = $branchId[$i];
            $batchBranch->save();
         }
         Alert::success('Success', 'Updated Successfully');
         return redirect('admin/batches/'.$batch->id);
        
    }
    public function deleteAssignedBranch($id)
    {
        $batchBranch  =   BatchBranch::find($id);
        $batchBranch->delete();
        Alert::success('Success', 'Updated Successfully');
        return redirect('admin/batches/'.$batchBranch->batch_id);
    }
    public function viewTutors($id)
    {
        $batch       =  AcademicBatch::find($id);
        $employees   =  Employee::all();
        $branches    =  Branch::all();
        $departments =  Department::all();
        $tutors      =  Tutor::where('batchId',$batch->id)->where('status',"ongoing")->get();
        $prev_tutors =  Tutor::where('batchId',$batch->id)->where('status',"completed")->get(); 
        return view('admin.batch.view-batch-tutors',compact('batch','tutors','branches','employees','departments','prev_tutors'));
        
    }
    public function storeAssignedTutor(Request $request,$id) 
    {
        $batch      =  AcademicBatch::find($id);
        $request->validate([
            'course'        =>  'required|string|max:200',           
            'employee_id'   =>  'required|numeric',  
            'branch_id'     =>  'required|numeric', 
            'semester'      =>  'required|numeric',  
            ]);
       
        $tutor  =  new Tutor;
        $tutor->batchId        =  $batch->id;
        $tutor->course         =  $request->course;
        $tutor->employee_id    =  $request->employee_id;
        $tutor->department_id  =  $request->department_id;
        $tutor->branch_id      =  $request->branch_id;
        $tutor->semester       =  $request->semester;
        $tutor->fromDate       =  $request->startDate;
        $tutor->toDate         =  $request->endDate;
        $tutor->status         =  $request->status;
        $tutor->save();
        
        Alert::success('Success', 'Updated Successfully');
        return back();

    }
    public function editTutors($id)
    {
        $tutor  =  Tutor::find($id);
        $batch  =  AcademicBatch::find($tutor->batchId);
        $employees   =  Employee::all();
        $branches    =  Branch::all();
        $departments = Department::all();       
        return view('admin.batch.edit-batch-tutor',compact('batch','tutor','branches','employees','departments'));
     
    }
    public function updateTutors(Request $request,$id)
    {
        $tutor  =  Tutor::find($id);
        $batch  =  AcademicBatch::find($tutor->batchId);
        $request->validate([
            'course'        =>  'required|string|max:200',           
            'employee_id'   =>  'required|numeric',  
            'branch_id'     =>  'required|numeric', 
            'semester'      =>  'required|numeric',  
            ]);
        $tutor->batchId        =  $batch->id;
        $tutor->course         =  $request->course;
        $tutor->employee_id    =  $request->employee_id;
        $tutor->department_id  =  $request->department_id;
        $tutor->branch_id      =  $request->branch_id;
        $tutor->semester       =  $request->semester;
        $tutor->fromDate       =  $request->startDate;
        $tutor->toDate         =  $request->endDate;
        $tutor->status         =  $request->status;
        $tutor->save();
        
        Alert::success('Success', 'Updated Successfully');
        return redirect('admin/batch/tutors/assign/'.$tutor->batchId);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $batch = AcademicBatch::find($id);
        $batch->delete();
        Alert::success('Success', 'Batch deleted successfully');
        return back();
    }
}