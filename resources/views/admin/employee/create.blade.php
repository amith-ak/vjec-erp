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

                <li class="breadcrumb-item active" aria-current="page">
                    Create
                </li>

            </ol>
        </nav>
        <div class="col-md-4 text-end">
            <a class="btn btn-info mb-2" href="{{ url('admin/configurations') }}">
                Configurations
            </a>
        </div>
    </div>



    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Create Employee</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="mb-3 col-md-2">
                        <label class="form-label" for="prefix">Prefix</label>
                        <select
                            id="form-repeater-1-1" class="select2 form-select"
                            data-style="btn-transparent"
                            data-icon-base="ti"
                            data-tick-icon="ti-check text-white"
                            name="prefix">

                            <option value="" @if(old('prefix')=="" ) selected @endif>Select one</option>
                            <option value="Fr." @if(old('prefix')=="Fr." ) selected @endif>Fr.</option>
                            <option value="Sr." @if(old('prefix')=="Sr." ) selected @endif>Sr.</option>

                            <option value="Dr." @if(old('prefix')=="Dr." ) selected @endif>Dr.</option>

                            <option value="Mr." @if(old('prefix')=="Mr." ) selected @endif>Mr.</option>
                            <option value="Ms." @if(old('prefix')=="Ms." ) selected @endif>Ms.</option>

                        </select>


                    </div>
                    <div class="mb-3 col-md-4">
                        <label for="firstName" class="form-label">First Name<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="firstName" name="firstName" value="{{old('firstName')}}" required>
                    </div>
                    <div class="mb-3 col-md-3">
                        <label for="middleName" class="form-label">Middle Name<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="middleName" name="middleName" value="{{old('middleName')}}">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="lastName" class="form-label">Last Name<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="lastName" name="lastName" value="{{old('lastName')}}" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <label for="image" class="form-label">Image <span class="text-danger">* (Allowed JPG, GIF or PNG. Max size of 800K)</span></label>
                        <input type="file" class="form-control" id="image" name="image" value="{{old('image')}}" required>
                        @error('image')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-sm-6 mb-3 form-group">
                        <label class="form-label" for="maritalStatus">Marital Status</label>
                        <select class="form-control"
                            data-style="btn-transparent"
                            data-icon-base="ti"
                            data-tick-icon="ti-check text-white"
                            name="maritalStatus">
                            <option value="" @if(old('maritalStatus')=="" ) selected @endif>Select one</option>
                            <option value="married" @if(old('maritalStatus')=="married" ) selected @endif>Married</option>
                            <option value="single" @if(old('maritalStatus')=="single" ) selected @endif>Single</option>
                            <option value="other" @if(old('maritalStatus')=="other" ) selected @endif>Other</option>
                        </select>


                    </div>
                </div>
                <div class="row">

                    <div class="col-sm-6 mb-3">
                        <label for="phone" class="form-label">Phone Number<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="phone" name="phone" value="{{old('phone')}}" required>
                        @error('phone')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="email" class="form-label">Email<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="email" name="email" value="{{old('email')}}" required>
                        @error('email')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="designation" class="form-label">Designations </label>
                        <select class="form-control select2 js-example-basic-single " name="designation_id" id="designation_id">
                            <option value="0">Select one</option>

                            @foreach($designations as $designation)
                            <option value="{{$designation->id}}" @if(old('designation_id')==$designation->id) selected @endif>{{$designation->title}}</option>
                            @endforeach
                        </select>
                        @if ($errors->has('designation_id'))
                        <span class="help-block">
                            <small style="color: red;">{{ $errors->first('designation_id') }}</small>
                        </span>
                        @endif
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="department" class="form-label">Department </label>
                        <select class="form-control select2 js-example-basic-single " name="department_id" id="department_id">
                            <option value="0">Select one</option>

                            @foreach($departments as $department)
                            <option value="{{$department->id}}" @if(old('department_id')==$department->id) selected @endif>{{$department->title}}</option>
                            @endforeach
                        </select>
                        @if ($errors->has('department_id'))
                        <span class="help-block">
                            <small style="color: red;">{{ $errors->first('department_id') }}</small>
                        </span>
                        @endif
                    </div>

                    <div class="col-sm-6 mb-3">
                        <label for="joinedDate" class="form-label">Joining date<span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="joinedDate" name="joinedDate" value="{{old('joinedDate')}}" required>
                        @error('joinedDate')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="dob" class="form-label">Date of birth<span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="dob" name="dob" value="{{old('dob')}}" required>
                        @error('dob')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-sm-6 mb-3 form-group">
                        <label class="form-label" for="gender">Gender</label>
                        <select
                            id="form-repeater-1-1" class="select2 form-select"
                            data-style="btn-transparent"
                            data-icon-base="ti"
                            data-tick-icon="ti-check text-white"
                            name="gender">
                            <option value="" @if(old('gender')=="" ) selected @endif>Select one</option>
                            <option value="female" @if(old('gender')=="female" ) selected @endif>Female</option>
                            <option value="male" @if(old('gender')=="male" ) selected @endif>Male</option>
                            <option value="other" @if(old('gender')=="other" ) selected @endif>Other</option>

                        </select>


                    </div>

                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="religion">Religion</label>
                        <select
                            id="religion" class="select2 form-select"
                            data-style="btn-transparent"
                            data-icon-base="ti"
                            data-tick-icon="ti-check text-white"
                            name="religion" onchange="getNew()">
                            <option value="" @if(old('religion')=="" ) selected @endif>Select one</option>
                            <option value="Christian" @if(old('religion')=="Christian" ) selected @endif>Christian</option>
                            <option value="Hindu" @if(old('religion')=="Hindu" ) selected @endif>Hindu</option>
                            <option value="Muslim" @if(old('religion')=="Muslim" ) selected @endif>Muslim</option>
                            <option value="Other" @if(old('religion')=="Other" ) selected @endif>Other</option>

                        </select>
                    </div>
                    <div class="col-sm-6 mb-3" id="otherReligion" style="display:none;">
                        <label class="form-label" for="newReligion">Religion </label>
                        <input
                            type="text"
                            name="newReligion"
                            id="newReligion"
                            class="form-control"
                            value="{{old('newReligion')}}"
                            aria-label="" />
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="caste">Caste</label>
                        <input
                            type="text"
                            name="caste"
                            id="caste"
                            class="form-control"
                            value="{{old('caste')}}"
                            aria-label="" />
                        @error('caste')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="parish">Parish (If Christian)</label>
                        <input
                            type="text"
                            name="parish"
                            id="parish"
                            class="form-control"
                            value="{{old('parish')}}"
                            aria-label="" />
                        @error('parish')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="diocese">Diocese (If Christian)</label>
                        <input
                            type="text"
                            name="diocese"
                            id="diocese"
                            class="form-control"
                            value="{{old('diocese')}}"
                            aria-label="" />
                        @error('diocese')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="nationality">Nationality</label>
                        <select
                            id="form-repeater-1-1" class="select2 form-select"
                            data-style="btn-transparent"
                            data-icon-base="ti"
                            data-tick-icon="ti-check text-white"
                            name="nationality">
                            <option value="" @if(old('nationality')=="" ) selected @endif>Select one</option>
                            <option value="Indian" @if(old('nationality')=="Indian" ) selected @endif>Indian</option>
                            <option value="Other" @if(old('nationality')=="Other" ) selected @endif>Other</option>
                        </select>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="addressline1">House name / number</label>
                        <input
                            type="text"
                            name="addressline1"
                            id="addressline1"
                            class="form-control"
                            value="{{old('addressline1')}}"
                            aria-label="" />
                        @error('addressline1')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="addressline2">Post office</label>
                        <input
                            type="text"
                            name="addressline2"
                            id="addressline2"
                            class="form-control"
                            value="{{old('addressline2')}}"
                            aria-label="" />
                              @error('addressline2')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="city">District</label>
                        <input
                            type="text"
                            name="city"
                            id="city"
                            class="form-control"
                            value="{{old('city')}}"

                            aria-label="" />
                              @error('city')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="state">State</label>
                        <select
                            id="form-repeater-1-1" class="select2 form-select"
                            data-style="btn-transparent"
                            data-icon-base="ti"
                            data-tick-icon="ti-check text-white"
                            name="state">


                            <option value="" @if(old('state')=="" ) selected @endif>Select one</option>
                            @foreach($states as $state)
                            <option value="{{$state->id}}" @if(old('state')==$state->id) selected @endif >{{$state->title}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="zipcode">Pincode</label>
                        <input type="text" name="zipcode" id="zipcode" class="form-control"
                            value="{{old('zipcode')}}"
                            aria-label="" />
                              @error('zipcode')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="code" class="form-label">Employee type </label>
                        <select class="form-control select2 js-example-basic-single " name="employeeType_id" id="employeeType_id">
                            <option value="">Select one</option>

                            @foreach($employeeTypes as $employeeType)
                            <option value="{{ $employeeType->id }}"
                                data-staff_type="{{ $employeeType->staff_type }}"
                                {{ old('employeeType_id') == $employeeType->id ? 'selected' : '' }}>
                                {{ $employeeType->title }}
                            </option>
                            @endforeach
                        </select>
                        @if ($errors->has('employeeType_id'))
                        <span class="help-block">
                            <small style="color: red;">{{ $errors->first('employeeType_id') }}</small>
                        </span>
                        @endif
                    </div>
                    <div class="col-sm-6 mb-3 d-none" id="teachingLabDiv">
                        <label class="form-label">Staff Category</label>
                        <select name="staff_category" class="form-control">
                            <option value="">Select</option>
                            <option value="1">Teaching Staff</option>
                            <option value="2">Lab Staff</option>
                        </select>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="code" class="form-label">Employment status </label>
                        <select class="form-control select2 js-example-basic-single " name="empStatus_id" id="empStatus_id">
                            <option value="0">Select one</option>

                            @foreach($employmentStatus as $empStatus)
                            <option value="{{$empStatus->id}}" @if(old('empStatus_id')==$empStatus->id) selected @endif>{{$empStatus->title}}</option>
                            @endforeach
                        </select>
                        @if ($errors->has('empStatus_id'))
                        <span class="help-block">
                            <small style="color: red;">{{ $errors->first('empStatus_id') }}</small>
                        </span>
                        @endif
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="ktu_id">KTU Id</label>
                        <input
                            type="text"
                            name="ktu_id"
                            id="ktu_id"
                            class="form-control"
                            value="{{old('ktu_id')}}"

                            aria-label="" />
                              @error('ktu_id')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">

                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary me-2">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('custom-scripts')
<script>
    function getNew() {

        var status = document.getElementById('religion').value;
        if (status == "Other") {
            document.getElementById('otherReligion').style.display = 'block'; // Corrected
        } else {
            document.getElementById('otherReligion').style.display = 'none'; // Corrected
        }
    }
    $(document).ready(function() {

        function toggleStaffCategory() {

            let staffType = $('#employeeType_id option:selected').data('staff_type');


            if (staffType == 'academic') { // ✅ SHOW only when 1
                $('#teachingLabDiv').removeClass('d-none');
            } else {
                $('#teachingLabDiv').addClass('d-none');
                $('#teachingLabDiv select').val('');
            }
        }

        // change event
        $('#employeeType_id').on('change', function() {
            toggleStaffCategory();
        });

        // page load (important)
        toggleStaffCategory();

    });
</script>
@endsection