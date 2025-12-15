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