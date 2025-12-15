@extends('layouts.employee.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12">
        <h4 class="py-3 mb-4"><span >VJEC /</span> {{$employee->prefix}}{{$employee->firstName}}@if($employee->middleName)&nbsp;{{$employee->middleName}} @endif @if($employee->lastName)&nbsp;{{$employee->lastName}} @endif / Long Leave / Request</h4>
 
        </div>
       
    </div>
  
    
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"> Long Leave Request </h5>
        </div>
        <div class="card-body">
            <div class="row">
            <form id="formAccountSettings" method="post" action="{{route('longLeave-request.store')}}" enctype="multipart/form-data">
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
                            <label for="leaveType" class="form-label">Leave Type:</label>
                            <select id="leaveType" class="form-control" name="leaveType" >
                         
                                <option value="">Select One</option>
                                <option value="Medical" @if(old('leaveType') == "Medical") selected @endif>Medical</option>
                                <option value="Maternity" @if(old('leaveType') == "Maternity") selected @endif>Maternity</option>
                                <option value="Study" @if(old('leaveType') == "Study") selected @endif>Study</option>
                                <option value="Sabbatical" @if(old('leaveType') == "Sabbatical") selected @endif>Sabbatical</option>
                                <option value="Personal" @if(old('leaveType') == "Personal") selected @endif>Personal</option>
                            </select>
                        </div>
                       
                       
                            <div class="mb-3 col-md-6"  id="fromDate">
                                <label for="fromDate" class="form-label">From Date</label>                                                   
                                    <input type="date"  class="form-control" name="fromDate"  value="{{old('fromDate')}}">
                            </div>
                            <div class="mb-3 col-md-6"  id="toDate">
                                <label for="toDate" class="form-label">To Date</label>                                                   
                                    <input type="date"  class="form-control" name="toDate"  value="{{old('toDate')}}">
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
                        <div class="mb-3 col-md-6">
                            <label for="reason" class="form-label">Reason</label>
                            <textarea name="reason" class="form-control" id="collapsible-address" rows="4" placeholder="Reason"></textarea>
                        </div>
                       
                            
                        <div class="mt-2">
                            <button type="submit" class="btn btn-primary me-2">SUBMIT</button>
                    
                        </div>
                    </form>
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
$(document).ready(function() {
    $('.js-example-basic-single').select2();
});
</script>










@endsection