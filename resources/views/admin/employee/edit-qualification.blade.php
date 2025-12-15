@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">VJEC /</span> {{$employee->firstName}}@if($employee->middleName)&nbsp;{{$employee->middleName}} @endif @if($employee->lastName)&nbsp;{{$employee->lastName}} @endif/ Qualifications / Create</h4>
    
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Create Qualification Details </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('employeeQualification.update',$empQualification->id) }}" method="POST" enctype="multipart/form-data">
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
                       <label for="qualification_id" class="form-label">Qualification <span class="text-danger">*</span></label>
                        <select name="qualification_id" id="qualifications" class="form-control"  >
                            @foreach ($qualifications as $qualification)
                                <option value="{{ $qualification->id }}" {{ $empQualification->qualification_id == $qualification->id ? 'selected' : '' }}>
                                    {{ $qualification->title }}
                                </option>
                            @endforeach
                        </select>
                            

                    </div>
                    <div class="col-sm-6 mb-3 form-group">
                      <label for="degree_id" class="form-label">Degree <span class="text-danger">*</span></label>
                      <select name="degree_id" id="degree" class="form-control">
                            <option value="">Select Degree</option>
                            @foreach($degrees as $degree)
                             <option value="{{$degree->id}}" {{ $empQualification->degree_id == $degree->id ? 'selected' : '' }}>{{$degree->title}}</option>
                            @endforeach
                       </select>
                        

                </div>

                    <div class="col-sm-6 mb-3">
                        <label for="stream" class="form-label">Discipline / Stream<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="stream" name="stream" value="{{$empQualification->stream}}" >
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="institution" class="form-label">Institution<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="institution" name="institution" value="{{$empQualification->institution}}" >
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="university" class="form-label">University<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="university" name="university" value="{{$empQualification->university}}" >
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="grade" class="form-label">Grade / CGPA<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="grade" name="grade" value="{{$empQualification->grade}}" >
                    </div>
                   
                
                    <div class="col-sm-6 mb-3">
                        <label for="regYear" class="form-label"> Year of Registration<span class="text-danger">*</span></label>
                    
                        <select
                                id="regYear" class="select2 form-select"
                                data-style="btn-transparent"
                                data-icon-base="ti"
                                data-tick-icon="ti-check text-white"
                                name="regYear"
                                > 
                                <option value="" @if(old('regYear') == "") selected @endif>Select one</option>
                                @for($i = $startYear;$i <= Carbon\Carbon::now()->year;$i++ )
                                  <option value="{{$i}}" @if($empQualification->registrationYear == $i) selected @endif >{{$i}}</option>
                                @endfor
                            </select>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="passingYear" class="form-label"> Year of Passing<span class="text-danger">*</span></label>
                        <select
                                id="passingYear" class="select2 form-select"
                                data-style="btn-transparent"
                                data-icon-base="ti"
                                data-tick-icon="ti-check text-white"
                                name="passingYear"
                                > 
                                <option value="" @if(old('passingYear') == "") selected @endif>Select one</option>
                                @for($i = $startYear;$i <= Carbon\Carbon::now()->year;$i++ )
                                  <option value="{{$i}}" @if($empQualification->yearOfPassing == $i ) selected @endif >{{$i}}</option>
                                @endfor
                            </select>
                    </div>
                   
                    <div class="col-sm-6 mb-3">
                     <label class="form-label" for="priority">Priority</label>
                      <input type="number" name="priority" id="priority" class="form-control" value="{{$empQualification->priority}}" aria-label="" /> 
                    </div>   
                        
                </div>
               
               
               
               
               
               
                
                <div class="row">
                    <div class="col-sm-6 mb-3">
                            <label class="form-label" for="remarks">Remarks</label>
                            <textarea class="form-control" name="remarks" id="remarks">
                                {{$empQualification->remarks}}
                            </textarea>
                          
                    </div> 
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="certificate">Certificate</label>
                        <input type="file" name="certificate" id="certificate" class="form-control" value="{{old('certificate')}}" aria-label="" /> 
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
        $('#qualifications').on('change', function () {
            var qualificationID = $(this).val();
            
            if (qualificationID) {
                $.ajax({
                    url: '{{ route("getDegrees", "") }}/' + qualificationID,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('#degree').empty(); // Clear the degree dropdown
                        $('#degree').append('<option value="">Select Degree</option>'); // Default option
                        $.each(data, function (key, value) {
                            $('#degree').append('<option value="' + key + '">' + value + '</option>');
                        });
                    },
                    error: function () {
                        console.error("Failed to fetch branches.");
                    }
                });
            } else {
                $('#degree').empty();
                $('#degree').append('<option value="">Select degree</option>'); // Reset if no qualifications selected
            }
        });
    });
</script>

@endsection