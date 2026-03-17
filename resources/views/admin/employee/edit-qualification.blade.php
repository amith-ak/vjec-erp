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
                    Update Qualification
                </li>

            </ol>
        </nav>
        <a class="btn btn-info mb-2" href="{{ url('admin/configurations') }}">
            Configurations
        </a>

    </div>
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Update Qualification Details </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('employeeQualification.update',$empQualification->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-sm-6 mb-3 form-group">
                        <label for="qualification_id" class="form-label">Qualification <span class="text-danger">*</span></label>
                        <select name="qualification_id" id="qualifications" class="form-control select2Basic">
                            <option value="">-- Select --</option>
                            @foreach ($qualifications as $qualification)
                            <option value="{{ $qualification->id }}" {{ $empQualification->qualification_id == $qualification->id ? 'selected' : '' }}>
                                {{ $qualification->title }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6 mb-3 form-group">
                        <label for="degree_id" class="form-label">Degree <span class="text-danger">*</span></label>
                        <select name="degree_id" id="degree" class="form-control select2Basic">
                            <option value="">-- Select --</option>
                            @foreach($degrees as $degree)
                            <option value="{{$degree->id}}" {{ $empQualification->degree_id == $degree->id ? 'selected' : '' }}>{{$degree->title}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-sm-6 mb-3">
                        <label for="stream" class="form-label">Specialization<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="stream" name="stream" value="{{$empQualification->stream}}">
                        @error('stream')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="institution" class="form-label">Institution<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="institution" name="institution" value="{{$empQualification->institution}}">
                        @error('institution')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="university" class="form-label">University<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="university" name="university" value="{{$empQualification->university}}">
                        @error('university')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="grade" class="form-label">Grade / CGPA<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="grade" name="grade" value="{{$empQualification->grade}}">
                        @error('grade')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="percentage" class="form-label">Percentage<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="percentage" name="percentage" value="{{ old('percentage', $empQualification->percentage) }}" required>
                        @error('percentage')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-sm-6 mb-3">
                        <label for="regYear" class="form-label"> Year of Registration<span class="text-danger">*</span></label>
                        <select id="regYear" class="select2Basic form-select"
                            data-style="btn-transparent"
                            data-icon-base="ti"
                            data-tick-icon="ti-check text-white"
                            name="regYear">
                            <option value="" @if(old('regYear')=="" ) selected @endif> -- Select --</option>
                            @for($i = $startYear;$i <= Carbon\Carbon::now()->year;$i++ )
                                <option value="{{$i}}" @if(old('regYear',$empQualification->registrationYear) == $i) selected @endif>{{$i}}</option>
                                @endfor
                        </select>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="passingYear" class="form-label"> Year of Passing<span class="text-danger">*</span></label>
                        <select id="passingYear" class="select2Basic form-select"
                            data-style="btn-transparent"
                            data-icon-base="ti"
                            data-tick-icon="ti-check text-white"
                            name="passingYear">
                            <option value="" @if(old('passingYear')=="" ) selected @endif>-- Select --</option>
                            @for($i = $startYear;$i <= Carbon\Carbon::now()->year;$i++ )
                                <option value="{{$i}}" @if(old('passingYear',$empQualification->yearOfPassing) == $i) selected @endif>{{$i}}</option>
                                @endfor
                        </select>
                    </div>

                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="priority">Priority</label>
                        <input type="number" name="priority" id="priority" class="form-control" value="{{$empQualification->priority}}" aria-label="" />
                        @error('priority')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="remarks">Remarks</label>
                        <textarea class="form-control" name="remarks" id="remarks">{{ old('remarks',$empQualification->remarks) }}</textarea>
                        @error('remarks')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="certificate">Certificate</label>
                        <input type="file" name="certificate" id="certificate" class="form-control" aria-label="" />
                        @error('certificate')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">

                    <a href="javascript:history.back()" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary me-2">UPDATE</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
@section('custom-scripts')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>

<script>
    $(document).ready(function() {

        $('.select2Basic').select2({
            width: '100%'
        });

        $('#qualifications').on('change', function() {
            var qualificationID = $(this).val();

            if (qualificationID) {
                $.ajax({
                    url: '{{ route("getDegrees", "") }}/' + qualificationID,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        $('#degree').empty(); // Clear the degree dropdown
                        $('#degree').append('<option value="">-- Select --</option>'); // Default option
                        $.each(data, function(key, value) {
                            $('#degree').append('<option value="' + key + '">' + value + '</option>');
                        });
                    },
                    error: function() {
                        console.error("Failed to fetch branches.");
                    }
                });
            } else {
                $('#degree').empty();
                $('#degree').append('<option value="">-- Select --</option>'); // Reset if no qualifications selected
            }
        });
    });
</script>

@endsection