@extends('layouts.employee.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8">
        <h4 class="py-3 mb-4"><span >Leave Approver /</span> Comp-off / Requests</h4>
  
        </div>
        <div class="col-md-4">
            <a href="{{url('employee/leave-requests/view')}}" class="btn btn-primary">Leave Requests</a>
        </div>
    </div>
     
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"> All Requests</h5>
        </div>
        <div class="card-body">
            <div class="card-datatable table-responsive">
            <table id="leaveTable" class="datatables-customers table border-top">
                    <thead>
                        <tr>            
                            <th>#</th>
                            <th>Employee</th>
                            <th>Work Title</th>
                            <th>Worked Date</th>  
                            <th> Count </th>                        
                            <th>Assigned Person</th>                           
                            <th>Applied Date</th>
                            <th>Expiry Date</th>
                            <th>Approver 1 Status</th>  
                            <th>Approver 2 Status</th> 
                            <th> Status</th>  
                            <th> Action</th>                    
                           
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leaves as $leave)
                       
                        <tr>
                        <td>{{$loop->index +1 }} </td>
                        <td>{{$leave->viewEmployee->prefix}}{{$leave->viewEmployee->firstName}} @if($leave->viewEmployee->middleName)&nbsp;{{$leave->viewEmployee->middleName}} @endif @if($leave->viewEmployee->lastName)&nbsp; {{$leave->viewEmployee->lastName}} @endif</td>
                      <td>
                        {{$leave->workedTitle}}
                      </td>
                        <td>  @if($leave->durationType == "single" ) {{\Carbon\Carbon::parse($leave->workedDate)->toFormattedDateString()}}  @else {{\Carbon\Carbon::parse($leave->fromDate)->toFormattedDateString()}}  -  to - {{\Carbon\Carbon::parse($leave->toDate)->toFormattedDateString()}}. @endif  
                        </td>
                       
                        <td>
                        @if($leave->durationType == "single" ) 
                            @if($leave->workedDuration == "half")
                                Half Day
                            @else
                        
                                Full Day
                            
                            @endif  
                        @else
                        {{$leave->dayCount}} days
                        @endif    
                     
                         </td>
                        <td>
                            @if($leave->assignedPerson)
                                {{$leave->assignedPerson->prefix}}{{$leave->assignedPerson->firstName}}@if($leave->assignedPerson->middleName)&nbsp;{{$leave->assignedPerson->middleName}} @endif @if($leave->assignedPerson->lastName)&nbsp;{{$leave->assignedPerson->lastName}} @endif   
                            @endif
                        </td>
                        <td>
                              {{\Carbon\Carbon::parse($leave->appliedDate)->toFormattedDateString()}}
                        </td>
                        <td>
                             {{\Carbon\Carbon::parse($leave->expiryDate)->toFormattedDateString()}}
                           
                        </td>
                       
                        <td>
                            @if($leave->leaveApprover1_status == "approved")
                            <span class="badge rounded-pill bg-success">    Approved
                                </span>
                            @endif
                            @if($leave->leaveApprover1_status == "pending")
                            <span class="badge rounded-pill bg-warning"> Pending </span>
                            @endif
                            @if($leave->leaveApprover1_status == "rejected")
                            <span class="badge rounded-pill bg-danger"> Rejected </span>
                            @endif
                           
                          </td>
                        <td>
                       
                            @if($leave->leaveApprover2_status == "approved")
                                <span class="badge rounded-pill bg-success">Approved</span>
                            @endif
                            @if($leave->leaveApprover2_status == "pending")
                                <span class="badge rounded-pill bg-warning">Pending</span>
                            @endif
                            @if($leave->leaveApprover2_status == "rejected")
                            <span class="badge rounded-pill bg-danger"> Rejected </span>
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
                        <a href="{{route('compo-off.single',$leave->id)}}" class="btn btn-primary">View </a>
                           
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