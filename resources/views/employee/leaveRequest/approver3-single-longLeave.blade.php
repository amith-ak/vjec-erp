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
                               <h5>Leave Details  </h5>
                            </div>
                           
                            <div class="col-md-3" style="float: right;">
                                @if($leave->leaveStatus == "pending")
                               <span class="badge rounded-pill bg-warning" style="float: right;">
                                                    Applied
                                            </span>
                                        @endif
                                        @if($leave->leaveStatus == "approved")
                                        <span class="badge rounded-pill bg-success" style="float: right;"> Approved </span>
                                        @endif
                                        @if($leave->leaveStatus == "rejected")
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
                                        {{$leave->leaveType}}
                                      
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
                                        <h6>  Duration:</h6>
                                    </td>
                                    <td>
                                    {{$leave->fromDate}} -    {{$leave->toDate}}                   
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
                                     
                                   
                                        @if($leave->approver1_status == "pending")
                                        <span class="badge rounded-pill bg-warning"> Pending </span>
                                        @endif
                                     
                                        @if($leave->approver1_status == "forwarded")
                                        <span class="badge rounded-pill bg-success"> Forwarded </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <h6>Approver 2 Status :</h6>
                                    </td>
                                    <td>
                                       @if($leave->approver2_status == "forwarded")
                                       <span class="badge rounded-pill bg-success"> Forwarded
                                            </span>
                                        @endif
                                        @if($leave->approver2_status == "pending")
                                        <span class="badge rounded-pill bg-warning"> Pending </span>
                                        @endif
                                        @if($leave->approver2_status == "rejected")
                                        <span class="badge rounded-pill bg-danger"> Rejected </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <h6>Approver 3 Status :</h6>
                                    </td>
                                    <td>
                                       @if($leave->approver3_status == "approved")
                                        <span class="badge rounded-pill bg-success"> Approved
                                        </span>
                                        @endif
                                        @if($leave->approver3_status == "pending")
                                        <span class="badge rounded-pill bg-warning"> Pending </span>
                                        @endif
                                        @if($leave->approver3_status == "rejected")
                                        <span class="badge rounded-pill bg-danger"> Rejected </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <h6>
                                            Supported File :
                                        </h6>
                                    </td>
                                    <td>
                                        <a href="{{asset($leave->document)}}" target="_blank" class="badge rounded-pill bg-info"><i class="fa fa-eye"></i>View Doc</a>
                                    </td>
                                </tr>
                                @if($leave->approver1_status == "forwarded")
                                <tr>
                                    <td>
                                        <h6>Approver 1 Remarks :</h6>
                                    </td>
                                    <td>
                                        {{$leave->remarks1}}
                                    </td>
                                </tr>
                                @endif
                                @if($leave->approver2_status == "forwarded")
                                <tr>
                                <td>
                                        <h6>Approver 2 Remarks :</h6>
                                    </td>
                                    <td>
                                     {{$leave->remarks2}}
                                    </td>
                                </tr>
                                @endif
                                @if($leave->approver3_status == "approved")
                                <tr>
                                <td>
                                        <h6>Approver 3 Remarks :</h6>
                                    </td>
                                    <td>
                                        {{$leave->remarks3}}
                                    </td>
                                </tr>
                                @endif
                                @if($leave->approver3_status == "rejected")
                                <tr>
                                <td>
                                        <h6>Approver 3 Remarks :</h6>
                                    </td>
                                    <td>
                                        {{$leave->remarks3}}
                                    </td>
                                </tr>
                                @endif
                              
                            
                            </tbody>
                        </table>
                       
                       

                        <form  method="POST" action="{{route('longLeave-toggle.approver3',$leave->id)}}" enctype="multipart/form-data">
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
                            <div class="row">
                                <label>Remarks</label>
                                <div class="col-lg-6">

                                     <textarea class="form-control" name="remarks">{{old('remarks')}} </textarea>
                                </div>
                                <div class="col-lg-6">
                                </div>
                               
                            </div>
                            
                            <div class="mt-3">
                            
                                    <button type="button" class="btn btn-success" onclick="updateStatus('approved')">
                                        Approve / Forwarded
                                    </button>
                                  
                               
                              
                            </div>
                        </form>
                        <button type="button" class="btn btn-danger"  data-bs-toggle="modal"
                                        data-bs-target="#rejectRequest" style="float: right;" >
                                        Reject
                        </button>
                       
                                   
                                  
                           
                       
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
                              <form  method="POST" action="{{route('longLeave-Request.reject',$leave->id)}}" enctype="multipart/form-data">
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