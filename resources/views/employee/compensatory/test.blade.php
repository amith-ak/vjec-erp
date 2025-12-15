@extends('layouts.employee.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span >VJEC /</span> {{$employee->prefix}}{{$employee->firstName}}@if($employee->middleName)&nbsp;{{$employee->middleName}} @endif @if($employee->lastName)&nbsp;{{$employee->lastName}} @endif / Compensatory Leave / Request</h4>
 
    <div class="row">
        <div class="col-md-12 col-xl-12 mb-12">
            <div class="card" style="padding-top:10px;">
                <div class="card-header" >
                    <h4>
                     Compensatory Leave Approval
                    </h4>
                </div>
                <div class="card-body">
                <div class="col-md-12">
                    <form id="formAccountSettings" method="post" action="{{route('leave.apply')}}" enctype="multipart/form-data">
                        <div class="row">
                            @csrf
                        
                            @if ($errors->any())
                                <div class="alert alert-warning" role="alert">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        <div class="mb-3 col-md-6">
                            <label for="leaveType" class="form-label">Work Title</label>
                          <input type="text" class="form-control" name="workTitle" value="{{old('workTitle')}}">
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="workDuration" class="form-label">Worked Duration:</label>
                            <select id="workDuration" class="form-control" name="workDuration" onchange="getDates()">
                                <option value="">Select One</option>
                                <option value="single">Single Day</option>
                                <option value="multiple">Multiple Days</option>
                            </select>
                        </div>
                        <div class="mb-3 col-md-6" id="workedDate" style="display:none;">
                            <label for="fromDate" class="form-label">Worked Date</label>                                                   
                                <input type="date"  class="form-control" name="fromDate"  value="{{old('fromDate')}}">
                        </div>
                       
                            <div class="mb-3 col-md-6" style="display: none;" id="fromDate">
                                <label for="fromDate" class="form-label">From Date</label>                                                   
                                    <input type="date"  class="form-control" name="fromDate"  value="{{old('fromDate')}}">
                            </div>
                            <div class="mb-3 col-md-6" style="display: none;" id="toDate">
                                <label for="toDate" class="form-label">To Date</label>                                                   
                                    <input type="date"  class="form-control" name="toDate"  value="{{old('toDate')}}">
                            </div>
                       
                       
                      
                        <div class="mb-3 col-md-6" id="singleDuration" style="display: none;">
                            <label for="duration" class="form-label">Duration:</label>
                            <select id="duration" class="form-control" name="duration">
                                <option value="">Select One</option>
                                <option value="half-day">Half Day</option>
                                <option value="full-day">Full Day</option>
                            </select>
                        </div>
                        <div class="col-sm-6 mb-3 form-group">
                                <label for="assignedBy" class="form-label">Assigned By<span class="text-danger">*</span></label>
                                <select name="assignedBy" id="assignedBy" class="form-control"  >
                                        <option value="0" {{old('assignedBy') == "Select" ? 'selected' : '' }}>
                                            Select One
                                        </option>
                                        @foreach($employees as $employe)
                                       
                                        @if($employe->id  != $employee->id)
                                        <option value="{{$employe->id}}" {{old('assignedBy') == $employe->id? 'selected' : '' }}>
                                        {{$employe->prefix}}{{$employe->firstName}} {{$employe->middleName}} {{$employe->lastName}}
                                        </option>
                                        @endif
                                        @endforeach
                                        
                                
                                </select> 
                        </div>
                           
                        <div class="col-sm-6 mb-3 form-group">
                                <label for="approver1" class="form-label">Approver#1<span class="text-danger">*</span></label>
                                <select name="approver1" id="approver1" class="form-control"  >
                                        <option value="0" {{old('approver1') == "Select" ? 'selected' : '' }}>
                                            Select One
                                        </option>
                                        @foreach($approvers as $approver)
                                        <?php
                                        $emp1 = App\Models\Employee::find($approver->employee_id);
                                        ?>
                                        @if($emp1->id  != $employee->id)
                                        <option value="{{$emp1->id}}" {{old('approver2') == $approver->employee_id ? 'selected' : '' }}>
                                        {{$emp1->prefix}}{{$emp1->firstName}} {{$emp1->middleName}} {{$emp1->lastName}}
                                        </option>
                                        @endif
                                        @endforeach
                                        
                                
                                </select> 
                        </div>
                        <div class="col-sm-6 mb-3 form-group">
                            <label for="qualification_id" class="form-label">Approver#2<span class="text-danger"></span></label>
                            <select name="approver2" id="approver2" class="form-control"  >
                                    <option value="0" {{old('approver2') == "Select" ? 'selected' : '' }}>
                                        Select One
                                    </option>
                                    @foreach($approvers as $approver)
                                        <?php
                                        $emp2 = App\Models\Employee::find($approver->employee_id);
                                        ?>
                                        @if($emp2->id  != $employee->id)
                                        <option value="{{$emp2->id}}" {{old('approver2') == $approver->employee_id ? 'selected' : '' }}>
                                        {{$emp2->prefix}} {{$emp2->firstName}} {{$emp2->middleName}} {{$emp2->lastName}}
                                        </option>
                                        @endif
                                    @endforeach
                                
                            </select> 
                        </div>
                        
                     
                        <div class="mb-3 col-md-6">
                            <label for="reason" class="form-label">Reason</label>
                            <textarea name="reason" class="form-control" id="collapsible-address" rows="4" placeholder="Reason"></textarea>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="leaveFile" class="form-label">File upload</label>
                            <input
                            class="form-control"
                            type="file"
                            id="leaveFile"
                            name="leaveFile"
                            value="{{old('leaveFile')}}"
                            autofocus />
                        </div>
                        <!-- <div class="mb-3 col-md-6">
                        
                            <label for="totalLeave" class="form-label">Total Leave</label>
                            <h4>Total Leave Count: <span id="totalLeaveCount">0</span></h4>
                        </div>  -->
                        <div class="mb-3 col-md-6">
                            
                        </div>
                            
                        <div class="mt-2">
                            <button type="submit" class="btn btn-primary me-2">Save changes</button>
                    
                        </div>
                    </form>
                </div>
                </div> 
            </div> 
        </div> 
    </div> 
</div> 
@endsection
@section('custom-scripts')
<script>
function getDates()
{
    alert(document.getElementById('workDuration').value);
    if(document.getElementById('workDuration').value == "single")
    {
        document.getElementById('workedDate').style.display = "block";
        document.getElementById('singleDuration').style.display = "block";        
        document.getElementById('fromDate').style.display = "none";
        document.getElementById('toDate').style.display = "none";

    }
    else if(document.getElementById('workDuration').value == "multiple")
    {
        document.getElementById('fromDate').style.display = "block";
        document.getElementById('toDate').style.display = "block";
        document.getElementById('workedDate').style.display = "none";
        document.getElementById('singleDuration').style.display = "none";
       
       

    }
}
</script>










@endsection
