@extends('layouts.employee.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
         <div class="col-md-8">
            <h4 class="py-3 mb-4"><span >VJEC /</span> {{$employee->prefix}}{{$employee->firstName}}@if($employee->middleName)&nbsp;{{$employee->middleName}} @endif @if($employee->lastName)&nbsp;{{$employee->lastName}} @endif / Leave Management</h4>
          </div>
        <div class="col-md-4"> 
            @if($employee->is_leaveApprover == "yes")
            <a href="{{url('employee/apply-leave')}}" class="btn btn-primary waves-effect waves-light" style="float: right;">
                Leave Tray
            </a>
            @endif
        </div>
     </div>
    <div class="row">
        <div class="col-md-12 col-xl-12 mb-12">
            <div class="card h-100">
            
                <div class="card-body">
                    <div class="nav-align-top">
                        <ul class="nav nav-tabs nav-fill" role="tablist">
                            <li class="nav-item">
                                <button
                                    type="button"
                                    class="nav-link active"
                                    role="tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#navs-justified-leaveSet"
                                    aria-controls="navs-justified-leaveSet"
                                    aria-selected="true">
                                      Available  Leaves 
                                </button>
                            
                            </li>
                            <li class="nav-item">
                                <button
                                    type="button"
                                    class="nav-link"
                                    role="tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#navs-justified-link-applyLeave"
                                    aria-controls="navs-justified-link-applyLeave"
                                    aria-selected="false">
                                    Leave Details
                                </button>
                            </li>
                            
                        
                            
                        </ul>
                        <div class="tab-content pb-0">
                            <div class="tab-pane fade show active" id="navs-justified-leaveSet" role="tabpanel">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h6>
                                                    
                                                        Leave Set :@if($empLeaveset) <span class="badge bg-label-info">{{$empLeaveset->viewTitle->title}}</span>  @else <h6>
                                                        Not Assigned
                                                        </h6> @endif
                                                    </h6> 
                                                </div>
                                                <div class="col-md-6" >
                                                <a href="{{url('employee/holidays')}}" class="btn btn-warning waves-effect waves-light">
                                                        Holiday Calendar
                                                    </a>
                                                </div>
                                            </div>
                                        
                                        </div>
                                        <div class="card-body">
                                            <div class="col-md-12">
                                                <table class="table table-striped">
                                                
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Title</th>
                                                            <th>Total Count</th>  
                                                            <th>Taken Count</th> 
                                                            <th>Balance</th>                                                   
                                                        
                                                        </tr>
                                                    </thead>
                                                
                                                    <tbody>
                                                    @if(App\Models\EmployeeLeaveSet::where('employee_id',$employee->id)->exists())
                                                        @foreach($leaveSets as $leaveset)
                                                        <tr>
                                                            <td>{{$loop->index +1 }} </td>
                                                            <td>
                                                            {{$leaveset->viewCategory->title}}
                                                            </td>
                                                            <td>
                                                                {{$leaveset->count}}
                                                            </td>
                                                            <td>
                                                                --
                                                            </td>
                                                            <td>
                                                                --
                                                            </td>
                                                        
                                                        </tr>
                                                        @endforeach
                                                    @endif
                                                    
                                                    
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        
                                    </div>
                                   
                                    
                                </div>  
                                <div class="col-md-12" style="padding-top:5px;">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h6>
                                                    Approved Compensatory Leaves
                                                       
                                                    </h6> 
                                                </div>
                                                <div class="col-md-6" >
                                               
                                                </div>
                                            </div>
                                        
                                        </div>
                                        <div class="card-body">
                                        <div class="card-datatable table-responsive">
                                            <table id="leaveTable" class="datatables-customers table border-top">
                                                    <thead>
                                                    <tr>            
                                                        <th>#</th>
                                                        <th>Worked Date</th>
                                                        <th>Work Title</th>
                                                        <th>No.of Days</th>                          
                                                        
                                                        <th>Expiry Date</th>
                                                       
                                                        <th> Status</th>  
                                                        <th> Action</th>                    
                                                    
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($compLeaves as $compLeave)
                                                    
                                                        <tr>
                                                        <td>{{$loop->index +1 }} </td>
                                                        <td>  @if($compLeave->durationType == "single" ) {{\Carbon\Carbon::parse($compLeave->workedDate)->toFormattedDateString()}}  @else {{\Carbon\Carbon::parse($compLeave->fromDate)->toFormattedDateString()}}  -  to - {{\Carbon\Carbon::parse($compLeave->toDate)->toFormattedDateString()}}. @endif  
                                                        </td>
                                                        <td>
                                                        {{$compLeave->workedTitle}}   
                                                        </td>
                                                        <td>
                                                        @if($compLeave->durationType == "single" ) 
                                                            @if($compLeave->workedDuration == "half")
                                                                Half Day
                                                            @else
                                                        
                                                                Full Day
                                                            
                                                            @endif  
                                                        @else
                                                        {{$compLeave->dayCount}} days
                                                        @endif    
                                                    
                                                        </td>
                                                       
                                                        <td>
                                                        {{\Carbon\Carbon::parse($compLeave->expiryDate)->toFormattedDateString()}}
                                                        
                                                        </td>
                                                    
                                                       
                                                       
                                                    
                                                        <td>
                                                            @if($compLeave->status == "approved")
                                                                <span class="badge rounded-pill bg-success">Approved</span>
                                                            @endif
                                                            @if($compLeave->status == "applied")
                                                                <span class="badge rounded-pill bg-warning">Pending</span>
                                                            @endif
                                                            @if($compLeave->status == "rejected")
                                                                <span class="badge rounded-pill bg-danger">Rejected</span>
                                                            @endif
                                                    
                                                        </td>
                                                        <td>
                                                        <a href="{{route('apply.compOff',$compLeave->id)}}" class="btn btn-primary">Apply Now </a>
                                                        
                                                        </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                         </div>
                                        </div>
                                        
                                    </div>
                                   
                                    
                                </div>                            
                            </div>
                            <div class="tab-pane fade" id="navs-justified-link-applyLeave" role="tabpanel">
                              
                                <div class="card" style="padding-top:10px;">
                                    <div class="card-header" >
                                        <div class="row" >
                                            <div class="col-md-6" >
                                                <h4>All Leaves</h4>
                                            </div>
                                            <div class="col-md-6" >
                                                <a href="{{url('employee/apply-leave')}}" class="btn btn-primary waves-effect waves-light" style="float: right;">
                                                    Apply Leave
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                            <table class="table table-striped">
                                        
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Leave</th>
                                                        <th>From Date</th>  
                                                        <th>To Date</th>
                                                        <th>Status</th>                                                   
                                                    
                                                    </tr>
                                                </thead>
                                            
                                                <tbody>
                                                    @foreach($leaves as $leave)
                                                    <tr data-bs-toggle="collapse" data-bs-target="#details{{$leave->id}}">
                                                        <td>{{$loop->index +1 }} </td>
                                                        <td>
                                                            {{$leave->leaveType->title}}
                                                            @if($leave->leaveSubCategory)
                                                            ( {{$leave->leaveSubCategory}} hr )
                                                            @endif
                                                        </td>
                                                        <td>
                                                            {{$leave->fromDate}}
                                                        </td>
                                                        <td>
                                                            {{$leave->toDate}}
                                                        </td>
                                                        <td>
                                                            @if($leave->status == "approved")
                                                            <span class="badge bg-label-success">Approved</span>
                                                            @endif
                                                            @if($leave->status == "applied")
                                                            <span class="badge bg-label-warning">Applied</span>
                                                            @endif
                                                            @if($leave->status == "rejected")
                                                            <span class="badge bg-label-danger">Rejected</span>
                                                            @endif
                                                            @if($leave->status == "cancelled")
                                                            <span class="badge bg-label-danger">Cancelled</span>
                                                            @endif
                                                        </td>
                                                    
                                                    </tr>
                                                    <tr class="collapse" id="details{{$leave->id}}">
                                                    <td>
                                                    Reason :  {{$leave->reason}}<br>
                                                    Leave Approver#1 Status :
                                                    @if($leave->leaveApprover1_status == "approved")
                                                        <span class="badge bg-label-success">Approved</span>
                                                        @endif
                                                        @if($leave->leaveApprover1_status == "pending")
                                                        <span class="badge bg-label-warning">Pending</span>
                                                        @endif
                                                        @if($leave->leaveApprover1_status == "rejected")
                                                        <span class="badge bg-label-danger">Rejected</span>
                                                        @endif
                                                    
                                                    <br>
                                                    Leave Approver#2 Status :
                                                    @if($leave->leaveApprover2_status == "approved")
                                                        <span class="badge bg-label-success">Approved</span>
                                                        @endif
                                                        @if($leave->leaveApprover2_status == "pending")
                                                        <span class="badge bg-label-warning">Pending</span>
                                                        @endif
                                                        @if($leave->leaveApprover2_status == "rejected")
                                                        <span class="badge bg-label-danger">Rejected</span>
                                                        @endif
                                                    
                                                    <br>
                                                    Leave Approver#3 Status :
                                                    @if($leave->leaveApprover3_status == "approved")
                                                        <span class="badge bg-label-success">Approved</span>
                                                        @endif
                                                        @if($leave->leaveApprover3_status == "pending")
                                                        <span class="badge bg-label-warning">Pending</span>
                                                        @endif
                                                        @if($leave->leaveApprover3_status == "rejected")
                                                        <span class="badge bg-label-danger">Rejected</span>
                                                        @endif
                                                    
                                                    </td>
                                                    </tr>
                                                    @endforeach
                                            
                                                
                                                
                                                </tbody>
                                            </table> 
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-md-12" style="padding-top:5px;">
                                    <div class="card" style="padding-top:10px;">
                                        <div class="card-header" >
                                            <div class="row" >
                                                <div class="col-md-6" >
                                                    <h4>Compensatory Leaves</h4>
                                                </div>
                                                <div class="col-md-6" >
                                                   
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-12">
                                                <table class="table table-striped">
                                            
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Leave</th>
                                                    <th>Duration</th>
                                                    <th>Leave Count</th>
                                                    <th>Applied Date</th>  
                                                  
                                                    <th>Status</th>                                                   
                                                
                                                </tr>
                                            </thead>
                                        
                                            <tbody>
                                                @foreach($cleaves as $cleave)
                                                <tr data-bs-toggle="collapse" data-bs-target="#details{{$cleave->id}}">
                                                    <td>{{$loop->index +1 }} </td>
                                                    <td>
                                                      Compensatory Off for- {{$cleave->viewCompOffReq->workedTitle}}
                                                    </td>
                                                    <td>
                                                        {{$cleave->fromDate}} @if($cleave->startSession == "full-day") Full day @else Half day @endif - {{$cleave->toDate}}@if($cleave->endSession == "full-day") Full day @else Half day @endif
                                                     </td>
                                                    <td>
                                                        @if($cleave->leaveCount == 0) {{$cleave->leaveSubCategory}} hrs @else {{$cleave->leaveCount}} @endif
                                                    </td>
                                                   
                                                    <td>
                                                       {{$cleave->appliedDate}} 
                                                    </td>
                                                    <td>
                                                        @if($cleave->status == "approved")
                                                        <span class="badge bg-label-success">Approved</span>
                                                        @endif
                                                        @if($cleave->status == "applied")
                                                        <span class="badge bg-label-warning">Applied</span>
                                                        @endif
                                                        @if($cleave->status == "rejected")
                                                        <span class="badge bg-label-danger">Rejected</span>
                                                        @endif
                                                        @if($cleave->status == "cancelled")
                                                        <span class="badge bg-label-danger">Cancelled</span>
                                                        @endif
                                                    </td>
                                                
                                                </tr>
                                                <tr class="collapse" id="details{{$cleave->id}}">
                                                <td>
                                                Reason :  {{$cleave->reason}}<br>
                                                Leave Approver#1 Status :
                                                @if($cleave->leaveApprover1_status == "approved")
                                                    <span class="badge bg-label-success">Approved</span>
                                                    @endif
                                                    @if($cleave->leaveApprover1_status == "pending")
                                                    <span class="badge bg-label-warning">Pending</span>
                                                    @endif
                                                    @if($cleave->leaveApprover1_status == "rejected")
                                                    <span class="badge bg-label-danger">Rejected</span>
                                                    @endif
                                                
                                                <br>
                                                Leave Approver#2 Status :
                                                @if($cleave->leaveApprover2_status == "approved")
                                                    <span class="badge bg-label-success">Approved</span>
                                                    @endif
                                                    @if($cleave->leaveApprover2_status == "pending")
                                                    <span class="badge bg-label-warning">Pending</span>
                                                    @endif
                                                    @if($cleave->leaveApprover2_status == "rejected")
                                                    <span class="badge bg-label-danger">Rejected</span>
                                                    @endif
                                                
                                                <br>
                                                Leave Approver#3 Status :
                                                @if($cleave->leaveApprover3_status == "approved")
                                                    <span class="badge bg-label-success">Approved</span>
                                                    @endif
                                                    @if($cleave->leaveApprover3_status == "pending")
                                                    <span class="badge bg-label-warning">Pending</span>
                                                    @endif
                                                    @if($cleave->leaveApprover3_status == "rejected")
                                                    <span class="badge bg-label-danger">Rejected</span>
                                                    @endif
                                                
                                                </td>
                                                </tr>
                                                @endforeach
                                        
                                            
                                            
                                            </tbody>
                                        </table> 
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                
                               
                            </div>
                        
                        
                        
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div> 
@endsection