@extends('layouts.employee.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6">
            <h4 class="py-3 mb-4"><span >Leave Approver /</span> Leave / All</h4>
  
        </div>
        <div class="col-md-3">
            <a href="{{url('employee/compsensatoryLeaves/all')}}" class="btn btn-primary">Comp-off Leaves</a>
        </div>
        <div class="col-md-3">
            <a href="{{url('employee/compsensatoryRequest/all')}}" class="btn btn-primary">Comp-off Requests</a>
        </div>
    </div>
     
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"> All Leave Requests</h5>
        </div>
        <div class="card-body">
          
            <div class="row">
               
                <div class="col-xl-12">
                 
                  <div class="nav-align-left nav-tabs-shadow mb-4">
                    <ul class="nav nav-tabs" role="tablist">
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link active"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-left-leaves"
                          aria-controls="navs-left-leaves"
                          aria-selected="true">
                          Leaves
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-left-longLeave"
                          aria-controls="navs-left-longLeave"
                          aria-selected="false">
                          Long Leaves
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-left-compRequest"
                          aria-controls="navs-left-compRequest"
                          aria-selected="false">
                          Comp-off Requests
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-left-compLeave"
                          aria-controls="navs-left-compLeave"
                          aria-selected="false">
                          Compensatory Leaves
                        </button>
                      </li>
                    </ul>
                    <div class="tab-content" style="width:817px;">
                      <div class="tab-pane fade show active" id="navs-left-leaves" >
                            <div class="card">
                                <div class="card-header">
                                    <h5>Regular Leave Requests</h5>
                                </div>
                                <div class="card-body">
                                    <div class="card-datatable table-responsive">
                                        <table id="leaveTable" class="datatables-customers table border-top">
                                            <thead>
                                                <tr>            
                                                    <th>#</th>
                                                    <th>Employee</th>
                                                    <th>Leave Type</th>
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
                                                <td>{{$leaveDetail->employee->prefix}}{{$leaveDetail->employee->firstName}} @if($leaveDetail->employee->middleName)&nbsp;{{$leaveDetail->employee->middleName}} @endif @if($leaveDetail->employee->lastName)&nbsp; {{$leaveDetail->employee->lastName}} @endif</td>
                                                <td>
                                                {{$leaveDetail->leaveType->title}}   
                                                </td>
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
                                                <a href="{{url('employee/leave/view',$leaveDetail->id)}}" class="btn btn-primary">View </a>
                                                    
                                                </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                       
                      </div>
                      <div class="tab-pane fade" id="navs-left-longLeave">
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
                                               
                                                <th> Status</th>  
                                                <th> Action</th>                    
                                            
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($longLeaves as $leave)
                                        
                                            <tr >
                                            <td>{{$loop->index +1 }} </td>
                                            <td>   
                                            {{\Carbon\Carbon::parse($leave->fromDate)->toFormattedDateString()}}
                                            </td>
                                            <td>   
                                            {{\Carbon\Carbon::parse($leave->toDate)->toFormattedDateString()}}
                                            </td>
                                           
                                        
                                        
                                            <td>
                                            {{\Carbon\Carbon::parse($leave->appliedDate)->toFormattedDateString()}}
                                            </td>
                                           
                                        
                                        
                                          
                                          
                                         
                                        
                                            <td>
                                                @if($leave->leaveStatus == "approved")
                                                    <span class="badge rounded-pill bg-success">Approved</span>
                                                @endif
                                                @if($leave->leaveStatus == "pending")
                                                    <span class="badge rounded-pill bg-warning">Pending</span>
                                                @endif
                                                @if($leave->leaveStatus == "rejected")
                                                    <span class="badge rounded-pill bg-danger">Rejected</span>
                                                @endif
                                        
                                            </td>
                                            <td>
                                             <a href="{{url('employee/longLeave/view/'.$leave->id)}}" class="btn btn-primary">View</a>
                                            </td>
                                            </tr>
                                          
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            
                            </div>
                        </div>
                      </div>
                      <div class="tab-pane fade" id="navs-left-compRequest">
                      
                      </div>
                      <div class="tab-pane fade" id="navs-left-compLeave">
                       
                       </div>
                      
                    </div>
                  </div>
                </div>
               
              </div>
           
        </div>
    </div>
</div>

@endsection