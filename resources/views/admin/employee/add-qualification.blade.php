@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
   <div class="d-flex justify-content-between align-items-center mb-4">

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">

                <li class="breadcrumb-item">
                    <a href="{{ url('admin/configurations') }}">
                        <i class="icon-base ti tabler-settings-cog me-1"></i>
                        Configurations
                    </a>
                </li>

                <li class="breadcrumb-item">
                    <a href="{{ route('employees.index') }}">
                        Employees
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="javascript:history.back()">
                        {{$employee->firstName}} {{$employee->middleName}} {{$employee->lastName}}
                    </a>
                </li>


                <li class="breadcrumb-item active" aria-current="page">
                    Qualification
                </li>

            </ol>
        </nav>
        <a class="btn btn-info mb-2" href="{{ url('admin/configurations') }}">
            Configurations
        </a>

    </div>
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Create Qualification Details </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('employeeQualification.store',$employee->id) }}" method="POST" enctype="multipart/form-data">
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
                                <option value="{{ $qualification->id }}" {{ old('qualification_id') == $qualification->id ? 'selected' : '' }}>
                                    {{ $qualification->title }}
                                </option>
                            @endforeach
                        </select>
                            

                    </div>
                    <div class="col-sm-6 mb-3 form-group">
                      <label for="degree_id" class="form-label">Degree <span class="text-danger">*</span></label>
                      <select name="degree_id" id="degree" class="form-control">
                            <option value="">Select Degree</option>
                       </select>
                        

                </div>

                    <div class="col-sm-6 mb-3">
                        <label for="stream" class="form-label">Specializations<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="stream" name="stream" value="{{old('stream')}}" >
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="institution" class="form-label">Institution<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="institution" name="institution" value="{{old('institution')}}" >
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="university" class="form-label">University<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="university" name="university" value="{{old('university')}}" >
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="grade" class="form-label">Grade / CGPA<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="grade" name="grade" value="{{old('grade')}}" >
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="percentage" class="form-label">Percentage<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="percentage" name="percentage" value="{{old('percentage')}}" >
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
                                  <option value="{{$startYear}}" @if(old('regYear') == $startYear) selected @endif >{{$i}}</option>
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
                                  <option value="{{$startYear}}" @if(old('passingYear') == $startYear) selected @endif >{{$i}}</option>
                                @endfor
                            </select>
                    </div>
                   
                    <div class="col-sm-6 mb-3">
                     <label class="form-label" for="priority">Priority</label>
                      <input type="number" name="priority" id="priority" class="form-control" value="{{old('priority')}}" aria-label="" /> 
                    </div>   
                        
                </div>
                <div class="row">
                    <div class="col-sm-6 mb-3">
                            <label class="form-label" for="remarks">Remarks</label>
                            <textarea class="form-control" name="remarks" id="remarks">
                                {{old('remarks')}}
                            </textarea>
                          
                    </div> 
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="certificate">Certificate</label>
                        <input type="file" name="certificate" id="certificate" class="form-control" value="{{old('certificate')}}" aria-label="" /> 
                    </div>                
                    
                   
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="javascript:history.back()" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
              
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