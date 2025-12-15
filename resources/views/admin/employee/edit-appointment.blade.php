@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">VJEC /</span> {{$appointment->viewEmployee->firstName}}@if($appointment->viewEmployee->middleName)&nbsp;{{$appointment->viewEmployee->middleName}} @endif @if($appointment->viewEmployee->lastName)&nbsp;{{$appointment->viewEmployee->lastName}} @endif/ Appointment / Update</h4>
    
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Update Appointment Details </h5>
        </div>
        <div class="card-body">
            <form action="{{ url('admin/employeeAppointment/update/'.$appointment->id) }}" method="POST" enctype="multipart/form-data">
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
                <div class="row">
                    <div class="col-sm-6 mb-3 form-group">
                       <label for="departmentId" class="form-label">Department <span class="text-danger">*</span></label>
                        <select name="departmentId" id="departmentId" class="form-control"  disabled>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" {{ $appointment->department_id == $department->id ? 'selected' : '' }}>
                                    {{ $department->title }}
                                </option>
                            @endforeach
                        </select>
                            

                    </div>
                    <div class="col-sm-6 mb-3 form-group">
                       <label for="designationId" class="form-label">Designation <span class="text-danger">*</span></label>
                        <select name="designationId" id="designationId" class="form-control" disabled >
                            @foreach ($designations as $designation)
                                <option value="{{ $designation->id }}" {{ $appointment->designation_id == $designation->id ? 'selected' : '' }}>
                                    {{ $designation->title }}
                                </option>
                            @endforeach
                        </select>
                            

                    </div>
                   

                    <div class="col-sm-6 mb-3">
                        <label for="fromDate" class="form-label">From Date<span class="text-danger"></span></label>
                        <input type="date" class="form-control" id="fromDate" name="fromDate" value="{{$appointment->fromDate}}" >
                    </div>
                    <div class="col-sm-6 mb-3 form-group">
                       <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-control"  >
                           
                                <option value="ongoing" {{ $appointment->status == "ongoing" ? 'selected' : '' }}>
                                    Ongoing
                                </option>
                                <option value="transferred" {{ $appointment->status == "transferred" ? 'selected' : '' }}>
                                    Transferred
                                </option>
                                <option value="completed" {{ $appointment->status == "completed" ? 'selected' : '' }}>
                                     Completed
                                </option>
                                <option value="promoted" {{ $appointment->status == "promoted" ? 'selected' : '' }}>
                                     Promoted
                                </option>
                          
                        </select>
                    </div>
                    <div class="col-sm-6 mb-3" style="display:none;" id="toDateDiv">
                        <label for="toDate" class="form-label">To Date<span class="text-danger"></span></label>
                        <input type="date" class="form-control" id="toDate" name="toDate" value="{{old('toDate')}}" >
                    </div>
                        
                </div>
               
               
               
               
               
               
                
               
                
               
               
                
                  
                <button type="submit" class="btn btn-primary">SAVE </button>
              
            </form>
        </div>
    </div>
</div>
@endsection
@section('custom-scripts')
<script>
    $(document).ready(function () {
        $('#status').on('change', function () {
            var status = $(this).val();
            
            if (status != "ongoing") {
                    document.getElementById('toDateDiv').style.display = "block";
               
            } else {
                document.getElementById('toDateDiv').style.display = "none";
               
                }
        });
    });
</script>

@endsection