@extends('layouts.employee.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8">
        <h4 class="py-3 mb-4"><span >Employee /</span> Long Leaves / All</h4>
        </div>
        <div class="col-md-4">
            <a href="{{route('long-leave.create')}}" class="btn btn-primary">Add New</a>
        </div>
    </div>
  
    
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"> All </h5>
        </div>
        <div class="card-body">
            <div class="card-datatable table-responsive">
                <table id="leaveTable" class="datatables-customers table border-top">
                    <thead>
                        <tr>            
                            <th>#</th>
                            <th>From Date</th>
                            <th>To Date</th>
                             
                            <th>Applied Date</th>
                            <th>Reason</th>
                            <th>Approver 1 Status</th>  
                            <th>Approver 2 Status</th> 
                            <th>Approver 3 Status</th> 
                            <th> Status</th>  
                            <th> Action</th>                    
                           
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($longLeaves as $leave)
                       
                        <tr>
                        <td>{{$loop->index +1 }} </td>
                        <td>   
                          {{\Carbon\Carbon::parse($leave->fromDate)->toFormattedDateString()}}
                        </td>
                        <td>   
                          {{\Carbon\Carbon::parse($leave->toDate)->toFormattedDateString()}}
                        </td>
                        <td>
                             {{$leave->dayCount}} days
                        </td>
                       
                       
                        <td>
                        {{\Carbon\Carbon::parse($leave->appliedDate)->toFormattedDateString()}}
                        </td>
                        <td>
                            {{$leave->reason}}
                        </td>
                       
                       
                        <td>
                            @if($leave->leaveApprover1_status == "approved")
                            <span class="badge rounded-pill bg-success">    Approved
                                </span>
                            @endif
                            @if($leave->leaveApprover1_status == "pending")
                            <span class="badge rounded-pill bg-warning"> Pending </span>
                            @endif
                           
                          </td>
                        <td>
                       
                            @if($leave->leaveApprover2_status == "approved")
                                <span class="badge rounded-pill bg-success">Approved</span>
                            @endif
                            @if($leave->leaveApprover2_status == "pending")
                                <span class="badge rounded-pill bg-warning">Pending</span>
                            @endif
                           
                        </td>
                        <td>
                       
                       @if($leave->leaveApprover3_status == "approved")
                           <span class="badge rounded-pill bg-success">Approved</span>
                       @endif
                       @if($leave->leaveApprover3_status == "pending")
                           <span class="badge rounded-pill bg-warning">Pending</span>
                       @endif
                      
                   </td>
                       
                        <td>
                            @if($leave->status == "approved")
                                <span class="badge rounded-pill bg-success">Approved</span>
                            @endif
                            @if($leave->status == "applied")
                                <span class="badge rounded-pill bg-warning">Pending</span>
                            @endif
                            @if($leave->status == "rejected")
                                <span class="badge rounded-pill bg-danger">Rejected</span>
                            @endif
                       
                        </td>
                        <td>
                        <a href="{{asset($leave->document)}}" class="btn btn-primary">View </a>
                           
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