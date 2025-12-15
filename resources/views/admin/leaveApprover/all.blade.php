@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6">
             <h4 class="py-3 mb-2"><span class="text-muted fw-light">Leave Approvers /</span> All </h4>
        </div>
        
        <div class="col-md-2">
          <a class="btn btn-info" href="{{url('admin/configurations')}}"  style="float:right;"> Configurations</a>  
        </div>
        <div class="col-md-4">
        <a class="btn btn-info" href="{{route('leaveApprover.create')}}"  style="float:right;"> Add New </a>  
        </div>

    </div>
   

    <!-- customers List Table -->
    <div class="card">
        <div class="row">
            <div class="col-md-6" >
            </div>
            <div class="col-md-4" >
                        
            </div>
            <div class="col-md-2" >
            </div>
        </div>
        <div class="card-datatable table-responsive">
            <table id="branchTable"  class="datatables-customers table border-top">
                <thead>
                    <tr>            
                    <th>#</th>
                    <th>Employee</th>
                    <th>Designation</th>   
                    <th>Department</th>
                    <th>Status</th>                       
                    <th class="text-nowrap">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($leaveApprovers as $leaveApprover)
                    <tr>
                    <td>{{$loop->index +1 }} </td>
                        <td>{{$leaveApprover->viewEmployee->firstName}}{{$leaveApprover->viewEmployee->middleName}}{{$leaveApprover->viewEmployee->lastName}}</td>
                        <td>{{$leaveApprover->viewDepartment->title}}</td>
                        <td>{{$leaveApprover->viewDesignation->title}}</td>
                        <td>{{$leaveApprover->status}}</td>
                        <td></td>
                    </tr>
                    @endforeach
                
                </tbody>
            </table>
        </div>
    
    
    </div>
   
</div>
@endsection
@section('custom-scripts')


@endsection
