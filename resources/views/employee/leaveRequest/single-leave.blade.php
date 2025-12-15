@extends('layouts.employee.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span >Leave Approver /</span> Leave / view</h4>
    <div class="row mb-5">
      <div class="col-md-12 col-lg-12">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card shadow">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-4">
                               <h5>Leave Details </h5>
                            </div>
                            <div class="col-md-3">
                               <h5 style=" color: #e8105f;">Already taken   : {{$total_days}} </h5>
                            </div>
                            <div class="col-md-2">
                               <h5 style=" color:rgb(49, 30, 226);">Balance Leaves  : {{$availableCount}} </h5>
                            </div>
                            <div class="col-md-3" style="float: right;">
                                @if($leave->status == "applied")
                               <span class="badge rounded-pill bg-warning" style="float: right;">
                                                    Applied
                                            </span>
                                        @endif
                                        @if($leave->status == "approved")
                                        <span class="badge rounded-pill bg-success" style="float: right;"> Approved </span>
                                        @endif
                                        @if($leave->status == "rejected")
                                        <span class="badge rounded-pill bg-danger" style="float: right;"> Rejected </span>
                                        @endif
                             </div>
                        </div>
                       
                       
                       

                    </div>
                    <div class="card-body">
                    <table class="table table-striped">
                            
                            <tbody>
                            <tr>
                                    <td>
                                        <h6>Staff Name :</h6>
                                    </td>
                                    <td>
                                         {{$leave->employee->prefix}}{{$leave->employee->firstName}}&nbsp;{{$leave->employee->middleName}}&nbsp;{{$leave->employee->lastName}}
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <h6>Type of Leave :</h6>
                                    </td>
                                    <td>
                                        {{$leave->leaveType->title}}
                                      
                                    </td>
                                </tr>
                                @if($leave->reason)
                                <tr>
                                    <td>
                                        <h6>Reason:</h6>
                                    </td>
                                    <td>
                                   {{$leave->reason}}
                                    </td>
                                </tr>
                                @endif
                                <tr>
                                    <td>
                                        <h6>Total Leave Count:</h6>
                                    </td>
                                    <td>
                                    @if($leave->leaveCount == 0) {{$leave->leaveSubCategory}} hrs @else {{$leave->leaveCount}} @endif
                   
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <h6>Duration:</h6>
                                    </td>
                                    <td>
                                    {{$leave->fromDate}} @if($leave->startSession == "full-day") Full day @else Half day @endif - {{$leave->toDate}}@if($leave->endSession == "full-day") Full day @else Half day @endif
                       
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <h6>Applied Date :</h6>
                                    </td>
                                    <td>
                                        {{$leave->appliedDate}}
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <h6>Approver 1 Status :</h6>
                                    </td>
                                    <td>
                                     
                                   
                                        @if($leave->leaveApprover1_status == "pending")
                                        <span class="badge rounded-pill bg-warning"> Pending </span>
                                        @endif
                                        @if($leave->leaveApprover1_status == "rejected")
                                        <span class="badge rounded-pill bg-danger"> Rejected </span><br>
                                        <strong>
                                            Reason : {{$leave->reject_reason}}
                                        </strong> 
                                        @endif
                                        @if($leave->leaveApprover1_status == "approved")
                                        <span class="badge rounded-pill bg-success"> Approved </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <h6>Approver 2 Status :</h6>
                                    </td>
                                    <td>
                                       @if($leave->leaveApprover2_status == "approved")
                                       <span class="badge rounded-pill bg-success"> Approved
                                            </span>
                                        @endif
                                        @if($leave->leaveApprover2_status == "pending")
                                        <span class="badge rounded-pill bg-warning"> Pending </span>
                                        @endif
                                        @if($leave->leaveApprover2_status == "rejected")
                                        <span class="badge rounded-pill bg-danger"> Rejected </span>
                                        @endif
                                    </td>
                                </tr>
                              
                            
                            </tbody>
                        </table>
                       
                       

                        <form  method="POST" action="{{route('leaveStatus.toggle',$leave->id)}}" enctype="multipart/form-data">
                            @csrf
                            @if(Auth::user()->viewEmployee->is_leaveApprover2 == "yes")
                            <input type="hidden" name="approverType" id="approverType" value="approver2">
                            @endif
                            @if(Auth::user()->viewEmployee->is_leaveApprover1 == "yes")
                            <input type="hidden" name="approverType" id="approverType" value="approver1">
                            @endif
                            @if(Auth::user()->viewEmployee->is_leaveApprover3 == "yes")
                            <input type="hidden" name="approverType" id="approverType" value="approver3">
                            @endif
                            <input type="hidden" name="status" id="leaveStatus">
                            <input type="hidden" name="leaveId" id="leaveId" value="{{$leave->id}}">
                            
                            <div class="mt-3">
                            @if($leave->leaveApprover1_status == "approved")
                                @if(Auth::user()->viewEmployee->is_leaveApprover2 == "yes")
                                  @if($leave->leaveApprover1_status == "approved")
                                    <button type="button" class="btn btn-success" onclick="updateStatus('approved')">
                                        Approve
                                    </button>
                                   @else
                                   <button type="button" class="btn btn-success" disabled>
                                        Approve
                                    </button>
                                   @endif
                                @endif
                                @else
                                   <button type="button" class="btn btn-success" onclick="updateStatus('approved')" >
                                        Approve
                                    </button>
                                   @endif
                              
                            </div>
                        </form>
                        @if($leave->leaveApprover1_status == "approved")
                                @if(Auth::user()->viewEmployee->is_leaveApprover2 == "yes")
                                  @if($leave->leaveApprover1_status == "approved")
                                  <button type="button" class="btn btn-danger"  data-bs-toggle="modal"
                                        data-bs-target="#rejectRequest" style="float: right;">
                                                    Reject
                                   </button>
                                   @else
                                   <button type="button" class="btn btn-danger"  data-bs-toggle="modal"
                                        data-bs-target="#rejectRequest" style="float: right;" disabled>
                                        Reject
                                    </button>
                                   @endif
                                @endif
                                @else
                                   <button type="button" class="btn btn-danger"  data-bs-toggle="modal"
                                        data-bs-target="#rejectRequest" style="float: right;" >
                                        Reject
                                    </button>
                                   @endif
                       
                           
                       
                    </div>
                </div>
            </div>
        </div>
      </div>
    </div>


   
    <div class="modal fade" id="rejectRequest" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="rejectRequestTitle">Reject Leave Request</h5>
            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal"
                aria-label="Close"></button>
            </div>
            <form  method="POST" action="{{route('leaveRequest.reject',$leave->id)}}" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
            
            <div class="row">
                <div class="col mb-3">
                <label for="nameWithTitle" class="form-label">Reason</label>
                <textarea class="form-control" name="reason">{{old('reason')}}</textarea>
                
                </div>
            </div>
            
            </div>
            <div class="modal-footer">
            <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                Close
            </button>
            <button type="submit" class="btn btn-primary">Save </button>
            </div>
            </form>
        </div>
        </div>
    </div>
<script>
    function updateStatus(status) {
        document.getElementById('leaveStatus').value = status;
        document.querySelector('form').submit();
    }
</script>
</div>
@endsection