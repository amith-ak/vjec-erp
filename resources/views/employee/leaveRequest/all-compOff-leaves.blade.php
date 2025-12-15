@extends('layouts.employee.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6">
            <h4 class="py-3 mb-4"><span >Leave Approver /</span> Leaves Using Compensatory Offs / All</h4>
  
        </div>
        <div class="col-md-3">
            <a href="{{url('employee/leaves/all')}}" class="btn btn-primary"> Leaves</a>
        </div>
        
    </div>
     
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"> All Leaves</h5>
        </div>
        <div class="card-body">
            <div class="card-datatable table-responsive">
                <table id="leaveTable" class="datatables-customers table border-top">
                    <thead>
                        <tr>            
                            <th>#</th>
                            <th>Employee</th>
                           
                            <th>Applied Date</th>
                            <th>Duration</th>
                            <th>Leave Count</th>
                            <th>Approver 1 Status</th>  
                            <th>Approver 2 Status</th> 
                            <th> Status</th>  
                            <th> Action</th>                    
                           
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leaveDetails as $leaveDetail)
                       
                        <tr>
                        <td>{{$loop->index +1 }} </td>
                        <td>{{$leaveDetail->viewEmployee->prefix}}{{$leaveDetail->viewEmployee->firstName}} @if($leaveDetail->viewEmployee->middleName)&nbsp;{{$leaveDetail->viewEmployee->middleName}} @endif @if($leaveDetail->viewEmployee->lastName)&nbsp; {{$leaveDetail->viewEmployee->lastName}} @endif</td>
                       
                        <td>
                        {{$leaveDetail->appliedDate}} 
                        </td>
                        <td>
                         {{$leaveDetail->fromDate}} @if($leaveDetail->startSession == "full-day") Full day @else Half day @endif - {{$leaveDetail->toDate}}@if($leaveDetail->endSession == "full-day") Full day @else Half day @endif
                        </td>
                        <td>
                       @if($leaveDetail->leaveCount == 0) {{$leaveDetail->leaveSubCategory}} hrs @else {{$leaveDetail->leaveCount}} @endif
                        </td>
                        <td>
                            @if($leaveDetail->leaveApprover1_status == "approved")
                            <span class="badge rounded-pill bg-success">    Approved
                                </span>
                            @endif
                            @if($leaveDetail->leaveApprover1_status == "pending")
                            <span class="badge rounded-pill bg-warning"> Pending </span>
                            @endif
                            @if($leaveDetail->leaveApprover1_status == "rejected")
                            <span class="badge rounded-pill bg-danger"> Rejected </span>
                            @endif
                          </td>
                        <td>
                       
                            @if($leaveDetail->leaveApprover2_status == "approved")
                                <span class="badge rounded-pill bg-success">Approved</span>
                            @endif
                            @if($leaveDetail->leaveApprover2_status == "pending")
                                <span class="badge rounded-pill bg-warning">Pending</span>
                            @endif
                            @if($leaveDetail->leaveApprover2_status == "rejected")
                                <span class="badge rounded-pill bg-danger">Rejected</span>
                            @endif
                        </td>
                        <td>
                            @if($leaveDetail->status == "approved")
                                <span class="badge rounded-pill bg-success">Approved</span>
                            @endif
                            @if($leaveDetail->status == "applied")
                                <span class="badge rounded-pill bg-warning">Pending</span>
                            @endif
                            @if($leaveDetail->status == "rejected")
                                <span class="badge rounded-pill bg-danger">Rejected</span>
                            @endif
                       
                        </td>
                        <td>
                        <a href="{{url('employee/compensatoryLeave/view',$leaveDetail->id)}}" class="btn btn-primary">View </a>
                           
                        </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
           
        </div>
    </div>
</div>

@endsection