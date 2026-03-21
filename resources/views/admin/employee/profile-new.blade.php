@extends('layouts.admin.app')

@section('content')
<style>
    .offcanvas-large {
        width: 750px !important;
        /* change size as needed */
    }
</style>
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
                    <a href="javascript:history.back()">
                        Profile
                    </a>
                </li>

            </ol>
        </nav>
        <a class="btn btn-info mb-2" href="{{ url('admin/configurations') }}">
            Configurations
        </a>

    </div>
    <div class="row">
        <div class="col-xl-12">
            <div class="nav-align-top ">
                <ul class="nav nav-pills me-3" role="tablist">
                    <li class="nav-item">
                        <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
                            data-bs-target="#navs-pills-left-home" aria-controls="navs-pills-left-home"
                            aria-selected="true">
                            Home
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                            data-bs-target="#navs-pills-left-qualification"
                            aria-controls="navs-pills-left-qualification" aria-selected="false">
                            Qualifications
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                            data-bs-target="#navs-pills-left-experience" aria-controls="navs-pills-left-experience"
                            aria-selected="false">
                            Experiences
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                            data-bs-target="#navs-pills-left-publications" aria-controls="navs-pills-left-publications"
                            aria-selected="false">
                            Publications
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                            data-bs-target="#navs-pills-left-publications" aria-controls="navs-pills-left-publications"
                            aria-selected="false">
                            Subjects Handled/Handling
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                            data-bs-target="#navs-pills-left-publications" aria-controls="navs-pills-left-publications"
                            aria-selected="false">
                            Programs Coordinated
                        </button>
                    </li>

                </ul>
            </div>
        </div>
    </div>
    <div class="tab-content">
        <div class="tab-pane fade show active" id="navs-pills-left-home" role="tabpanel">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-6">
                            <h4>
                                Personal Profile
                            </h4>
                        </div>
                        <div class="col-md-6">
                            <a href="{{url('admin/employee/settings/'.$employee->id)}}" class="btn btn-info"
                                style="float:right;">Employee Configurations</a>
                        </div>
                    </div>

                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">

                            <div class="card-body">
                                <div class="d-flex align-items-start align-items-sm-center gap-4">


                                    <img src="{{asset($employee->image)}}" alt="employee image"
                                        class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar" />
                                    <div class="button-wrapper">
                                        <a href="{{url('admin/employees/crop-image/'.$employee->id)}}"
                                            class="btn btn-primary" target="_blank"> Update Image</a>


                                        <div class="text-muted">Allowed JPG, GIF or PNG. Max size of 800K</div>
                                    </div>

                                </div>
                            </div>
                            <hr class="my-0" />
                            <div class="card-body">
                                <form id="formAccountSettings" method="post"
                                    action="{{route('employees.update',$employee->id)}}" enctype="multipart/form-data">
                                    <div class="row">
                                        @csrf
                                        <input name="_method" type="hidden" value="PUT">

                                        <div class="mb-3 col-md-2">
                                            <label for="prefix" class="form-label">Salutation</label>
                                            <select id="prefix" class="form-select select2Basic" name="prefix">

                                                <option value="" @if($employee->prefix == "") selected @endif>-- Select --
                                                </option>
                                                <option value="Fr." @if($employee->prefix == "Fr.") selected @endif>Fr.
                                                </option>
                                                <option value="Sr." @if($employee->prefix == "Sr.") selected @endif>Sr.
                                                </option>

                                                <option value="Dr." @if($employee->prefix == "Dr.") selected @endif>Dr.
                                                </option>
                                                <option value="Prof." @if($employee->prefix == "Prof.") selected
                                                    @endif>Prof.</option>

                                                <option value="Mr." @if($employee->prefix == "Mr.") selected @endif >Mr.
                                                </option>
                                                <option value="Ms." @if($employee->prefix == "Ms.") selected @endif>Ms.
                                                </option>

                                            </select>
                                        </div>
                                        <div class="mb-3 col-md-4">
                                            <label for="firstName" class="form-label">First Name</label>
                                            <input class="form-control" type="text" id="firstName" name="firstName"
                                                value="{{$employee->firstName}}" autofocus />

                                        </div>
                                        <div class="mb-3 col-md-3">
                                            <label for="lastName" class="form-label">Middle Name</label>
                                            <input class="form-control" type="text" name="middleName" id="middleName"
                                                value="{{$employee->middleName}}" />
                                        </div>
                                        <div class="mb-3 col-md-3">
                                            <label for="lastName" class="form-label">Last Name</label>
                                            <input class="form-control" type="text" name="lastName" id="lastName"
                                                value="{{$employee->lastName}}" />
                                        </div>
                                        <div class="col-sm-6 mb-3">
                                            <label for="staffId" class="form-label">Staff ID<span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="staffId" name="staffId"
                                                value="{{$employee->staffId}}" required>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label for="email" class="form-label">E-mail</label>
                                            <input class="form-control" type="text" id="email" name="email"
                                                value="{{$employee->email}}" />
                                            @error('email')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label for="phone" class="form-label">Phone</label>
                                            <input class="form-control" type="text" id="phone" name="phone"
                                                value="{{$employee->phone}}" />
                                            @error('phone')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label for="dob" class="form-label">Date of birth</label>
                                            <input class="form-control" type="date" id="dob" name="dob"
                                                value="{{Carbon\Carbon::parse($employee->dob)->toDateString() }}" />
                                            @error('dob')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label for="gender" class="form-label">Gender</label>
                                            <select id="gender" class="select2Basic form-select"
                                                data-style="btn-transparent" data-icon-base="ti"
                                                data-tick-icon="ti-check text-white" name="gender">
                                                <option value="" @if($employee->gender == "") selected @endif>-- Select --
                                                </option>
                                                <option value="female" @if($employee->gender == "female") selected
                                                    @endif >Female</option>
                                                <option value="male" @if($employee->gender == "male") selected
                                                    @endif>Male</option>
                                                <option value="other" @if($employee->gender == "other") selected
                                                    @endif>Other</option>

                                            </select>
                                        </div>

                                        <div class="col-sm-6 mb-3">
                                            <label class="form-label" for="religion">Religion</label>
                                            <select id="religion" class="select2Basic form-select"
                                                data-style="btn-transparent" data-icon-base="ti"
                                                data-tick-icon="ti-check text-white" name="religion"
                                                onchange="getNew()">
                                                <option value="" @if(old('religion')=="" ) selected @endif>-- Select --
                                                </option>
                                                <option value="Christian" @if($employee->religion == "Christian")
                                                    selected @endif>Christian</option>
                                                <option value="Hindu" @if($employee->religion == "Hindu") selected
                                                    @endif>Hindu</option>
                                                <option value="Muslim" @if($employee->religion == "Muslim") selected
                                                    @endif>Muslim</option>
                                                <option value="Other" @if($employee->religion == "Other") selected
                                                    @endif>Other</option>

                                            </select>
                                        </div>

                                        <div class="col-sm-6 mb-3" id="otherReligion" @if($employee->religion ==
                                            "Other") style="display:block;" @else style="display:none;" @endif>
                                            <label class="form-label" for="newReligion">Religion </label>
                                            <input type="text" name="newReligion" id="newReligion" class="form-control"
                                                value="{{old('newReligion')}}" aria-label="" />
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label" for="caste">Caste</label>
                                            <input type="text" name="caste" id="caste" class="form-control"
                                                value="{{$employee->caste}}" aria-label="" />
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label for="joinedDate" class="form-label">Date of joining</label>
                                            <input class="form-control" type="date" id="joinedDate" name="joinedDate"
                                                value="{{Carbon\Carbon::parse($employee->joinedDate)->toDateString() }}" />
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label" for="parish">Parish (If Christian)</label>
                                            <input type="text" name="parish" id="parish" class="form-control"
                                                value="{{$employee->parish}}" aria-label="" />
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label" for="diocese">Diocese (If Christian)</label>
                                            <input type="text" name="diocese" id="diocese" class="form-control"
                                                value="{{$employee->diocese}}" aria-label="" />
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label class="form-label" for="nationality">Nationality</label>
                                            <select id="nationality" class="select2Basic form-select"
                                                data-style="btn-transparent" data-icon-base="ti"
                                                data-tick-icon="ti-check text-white" name="nationality">
                                                <option value="" @if($employee->nationality == "") selected
                                                    @endif>-- Select --</option>
                                                <option value="Indian" @if($employee->nationality == "Indian") selected
                                                    @endif>Indian</option>
                                                <option value="Other" @if($employee->nationality == "Other") selected
                                                    @endif>Other</option>
                                            </select>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label" for="addressline1">House name / number</label>
                                            <input type="text" name="addressline1" id="addressline1"
                                                class="form-control" value="{{$employee->addressLine1}}"
                                                aria-label="" />
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label" for="addressline1">Post office</label>
                                            <input type="text" name="addressline2" id="addressline2"
                                                class="form-control" value="{{$employee->addressLine2}}"
                                                aria-label="" />
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label" for="city">District</label>
                                            <input type="text" name="city" id="city" class="form-control"
                                                value="{{$employee->city}}" aria-label="" />
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label" for="state">State</label>
                                            <select id="state" class="select2Basic form-select"
                                                data-style="btn-transparent" data-icon-base="ti"
                                                data-tick-icon="ti-check text-white" name="state">
                                                <option value="" @if($employee->state == "") selected @endif>-- Select --
                                                </option>
                                                @foreach($states as $state)
                                                <option value="{{$state->id}}" @if($employee->state == $state->id )
                                                    selected @endif>{{$state->title}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label for="zipCode" class="form-label">Pin Code</label>
                                            <input type="text" class="form-control" id="zipCode" name="zipCode"
                                                value="{{$employee->zipcode}}" maxlength="6" />
                                            @error('zipCode')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label for="code" class="form-label">Employment status </label>
                                            <select class="form-control select2Basic js-example-basic-single "
                                                name="empStatus_id" id="empStatus_id">
                                                <option value="0">-- Select --</option>

                                                @foreach($employmentStatus as $empStatus)
                                                <option value="{{$empStatus->id}}" @if($employee->emplymentStatus_id ==
                                                    $empStatus->id) selected @endif>{{$empStatus->title}}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('empStatus_id'))
                                            <span class="help-block">
                                                <small style="color: red;">{{ $errors->first('empStatus_id') }}</small>
                                            </span>
                                            @endif
                                        </div>

                                        <div class="mb-3 col-md-6">
                                            <label for="code" class="form-label">Employee Type </label>
                                            <select class="form-control select2 js-example-basic-single" name="empType_id" id="empType_id">
                                                <option value="">Select one</option>
                                                @foreach($employeeTypes as $employeeType)
                                                <option value="{{ $employeeType->id }}"
                                                    data-staff_type="{{ $employeeType->staff_type }}"
                                                    {{ old('employeeType_id', $employee->employeeType_id) == $employeeType->id ? 'selected' : '' }}>
                                                    {{ $employeeType->title }}
                                                </option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('empType_id'))
                                            <span class="help-block">
                                                <small style="color: red;">{{ $errors->first('empType_id') }}</small>
                                            </span>
                                            @endif
                                        </div>
                                        <div class="col-sm-6 mb-3 d-none" id="teachingLabDiv">
                                            <label class="form-label">Staff Category</label>
                                            <select name="staff_category" class="form-control">
                                                <option value="0">Select</option>
                                                <option value="1" {{ old('teacher_lab', $employee->teacher_lab) == 1 ? 'selected' : '' }}>Teaching Staff</option>
                                                <option value="2" {{ old('teacher_lab', $employee->teacher_lab) == 2 ? 'selected' : '' }}>Lab Staff</option>
                                            </select>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label for="code" class="form-label">Department </label>
                                            <select class="form-control select2Basic js-example-basic-single "
                                                name="department_id" id="department_id">
                                                <option value="0">-- Select --</option>

                                                @foreach($departments as $department)
                                                <option value="{{$department->id}}" @if($employee->department_id ==
                                                    $department->id) selected @endif>{{$department->title}}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('department_id'))
                                            <span class="help-block">
                                                <small style="color: red;">{{ $errors->first('department_id') }}</small>
                                            </span>
                                            @endif
                                        </div>
                                        <!-- <div class="mb-3 col-md-6">                       
                                                    <label for="alliedBranch">Allied branch if:</label>
                                                    <select id="alliedBranch" name="alliedBranchId" disabled class="form-control select2 js-example-basic-single ">
                                                        <option value="" selected disabled>Select Allied Branch</option>
                                                    </select>
                                                        @if ($errors->has('alliedBranchId'))
                                                        <span class="help-block">
                                                            <small style="color: red;">{{ $errors->first('alliedBranchId') }}</small>
                                                        </span>
                                                    @endif
                                                </div> -->
                                        <div class="mb-3 col-md-6">
                                            <label for="code" class="form-label">Designation </label>
                                            <select class="form-control select2Basic js-example-basic-single "
                                                name="designation_id" id="designation_id">
                                                <option value="0">-- Select --</option>

                                                @foreach($designations as $designation)
                                                <option value="{{$designation->id}}" @if($employee->designation_id ==
                                                    $designation->id) selected @endif>{{$designation->title}}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('designation_id'))
                                            <span class="help-block">
                                                <small
                                                    style="color: red;">{{ $errors->first('designation_id') }}</small>
                                            </span>
                                            @endif
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label class="form-label" for="ktu_id">KTU Id</label>
                                            <input type="text" name="ktu_id" id="ktu_id" class="form-control"
                                                value="{{$employee->ktu_id}}" aria-label="" />
                                        </div>


                                        <div class="mt-2">
                                            <button type="submit" class="btn btn-primary me-2">Save changes</button>

                                        </div>
                                </form>
                            </div>
                            <div class="card mt-3">
                                <h5 class="card-header">
                                    Family Details
                                    <a href="{{route('employee.personal',$employee->id)}}" class="btn btn-primary"
                                        style="float:right;">Add New
                                    </a>

                                </h5>

                                <div class="card-body">
                                    <div class="table-responsive text-nowrap">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Relation</th>
                                                    <th>Profession</th>
                                                    <th>Organization / Institution</th>
                                                    <th>Place</th>
                                                    <th>Contact details</th>
                                                    <th class="text-nowrap">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($details as $detail)
                                                <tr>
                                                    <td>{{$loop->index +1 }} </td>
                                                    <td>{{$detail->dependentName}}</td>
                                                    <td>{{$detail->relation}}</td>
                                                    <td>@if($detail->status == "studying") Studying @else
                                                        {{$detail->profession}} @endif
                                                    </td>
                                                    <td> {{$detail->organization}}
                                                        @if($detail->course) {{$detail->course}} @endif
                                                        @if($detail->institution) {{$detail->institution}} @endif
                                                    </td>
                                                    <td>{{$detail->place}}</td>
                                                    <td>{{$detail->phone}} / {{$detail->email}}</td>
                                                    <td>
                                                        <a href="{{route('employee.familyUpdate',$detail->id)}}"
                                                            class="btn btn-sm btn-warning m-1" style="float:right;">Edit
                                                        </a>
                                                        <form action="{{ route('employeePersonal.delete', $detail->id) }}" method="POST" style="float:right;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger m-1"
                                                                onclick="return confirm('Are you sure you want to delete this member?')">
                                                                Delete
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                                @empty
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="navs-pills-left-qualification" role="tabpanel">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-8">
                                <h5>Qualification Details</h5>
                            </div>
                            <div class="col-md-4">
                                <a class="btn btn-info text-white float-end" data-bs-toggle="offcanvas" data-bs-target="#addEmpQualificationCanvas">
                                    Add New
                                </a>
                            </div>
                        </div>

                    </div>
                    <div class="offcanvas offcanvas-end offcanvas-large {{ $errors->any() ? 'show' : '' }}" id="addEmpQualificationCanvas" tabindex="-1"
                        style="{{ $errors->any() ? 'visibility:visible;' : '' }}">
                        <div class="offcanvas-header border-bottom">
                            <h5 class="offcanvas-title">Add Qualification</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                        </div>

                        <div class="offcanvas-body">
                            <form action="{{ route('employeeQualification.store',$employee->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="row">
                                    <div class="col-sm-6 mb-3 form-group">
                                        <label for="qualification_id" class="form-label">Qualification <span class="text-danger">*</span></label>
                                        <select name="qualification_id" id="qualifications" class="form-control select2Basic" required>

                                            <option value="">-- Select --</option>
                                            @foreach ($qualifications as $qualification)
                                            <option value="{{ $qualification->id }}" {{ old('qualification_id') == $qualification->id ? 'selected' : '' }}>
                                                {{ $qualification->title }}
                                            </option>
                                            @endforeach
                                        </select>


                                    </div>
                                    <div class="col-sm-6 mb-3 form-group">
                                        <label for="degree_id" class="form-label">Degree <span class="text-danger">*</span></label>
                                        <select name="degree_id" id="degree" class="form-control select2Basic" required>
                                            <option value="">-- Select --</option>
                                        </select>
                                    </div>

                                    <div class="col-sm-6 mb-3">
                                        <label for="stream" class="form-label">Specializations<span class="text-danger"></span></label>
                                        <input type="text" class="form-control" id="stream" name="stream" value="{{$employee->stream}}" required>
                                        @error('stream')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <label for="institution" class="form-label">Institution<span class="text-danger"></span></label>
                                        <input type="text" class="form-control" id="institution" name="institution" required>
                                        @error('institution')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <label for="university" class="form-label">University<span class="text-danger"></span></label>
                                        <input type="text" class="form-control" id="university" name="university" required>
                                        @error('university')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <label for="grade" class="form-label">Grade / CGPA<span class="text-danger"></span></label>
                                        <input type="text" class="form-control" id="grade" name="grade" required>
                                        @error('grade')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <label for="percentage" class="form-label">Percentage<span class="text-danger"></span></label>
                                        <input type="text" class="form-control" id="percentage" name="percentage" required>
                                        @error('percentage')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>


                                    <div class="col-sm-6 mb-3">
                                        <label for="regYear" class="form-label"> Year of Registration<span class="text-danger">*</span></label>

                                        <select
                                            id="regYear" class="select2Basic form-select"
                                            data-style="btn-transparent"
                                            data-icon-base="ti"
                                            data-tick-icon="ti-check text-white"
                                            name="regYear" required>
                                            <option value="" @if(old('regYear')=="" ) selected @endif>-- Select --</option>
                                            @for($i = $startYear;$i <= Carbon\Carbon::now()->year;$i++ )
                                                <option value="{{$i}}" @if(old('regYear')==$i) selected @endif>{{$i}}</option>
                                                @endfor
                                        </select>
                                        @error('regYear')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <label for="passingYear" class="form-label"> Year of Passing<span class="text-danger">*</span></label>
                                        <select
                                            id="passingYear" class="select2Basic form-select"
                                            data-style="btn-transparent"
                                            data-icon-base="ti"
                                            data-tick-icon="ti-check text-white"
                                            name="passingYear" required>
                                            <option value="" @if(old('passingYear')=="" ) selected @endif>-- Select --</option>
                                            @for($i = $startYear;$i <= Carbon\Carbon::now()->year;$i++ )
                                                <option value="{{$i}}" @if(old('passingYear')==$i) selected @endif>{{$i}}</option>
                                                @endfor
                                        </select>
                                        @error('passingYear')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-sm-6 mb-3">
                                        <label class="form-label" for="priority">Priority</label>
                                        <input type="number" name="priority" id="priority" class="form-control" aria-label="" />
                                        @error('priority')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-sm-6 mb-3">
                                        <label class="form-label" for="remarks">Remarks</label>
                                        <textarea class="form-control" name="remarks" id="remarks"></textarea>
                                        @error('remarks')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <label class="form-label" for="certificate">Certificate</label>
                                        <input type="file" name="certificate" id="certificate" class="form-control" aria-label="" />
                                        @error('certificate')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>


                                </div>
                                <div class="d-flex justify-content-end gap-2 mt-3">
                                    <button type="button" data-bs-dismiss="offcanvas" class="btn btn-secondary">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>

                            </form>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="card-datatable table-responsive">
                            <table class="table table-bordered table-responsive" id="sortable-table"
                                data-model="EmployeeQualification" data-employee-id="{{ $employee->id }}">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Degree</th>
                                        <th>Stream</th>
                                        <th>University / Institution</th>
                                        <th>Percentage / CGPA</th>
                                        <th>From - To</th>
                                        <th> Certificate</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="sortable" data-model="EmployeeQualification"
                                    data-employee-id="{{ $employee->id }}">
                                    @forelse($empQualifications as $empQualification)
                                    <tr data-id="{{ $empQualification->id }}">
                                        <td>
                                            {{ $empQualification->priority }}
                                        </td>
                                        <td>
                                            {{ $empQualification->viewDegree?->title }}

                                        </td>
                                        <td>
                                            {{$empQualification->stream}}

                                        </td>
                                        <td>
                                            {{$empQualification->institution}} / {{$empQualification->university}}
                                        </td>
                                        <td>
                                            @if($empQualification->percentage)
                                            {{$empQualification->percentage}} %
                                            @endif
                                            /
                                            @if($empQualification->grade)
                                            {{$empQualification->grade}}
                                            @endif

                                        </td>
                                        <td>
                                            {{$empQualification->registrationYear}} - {{$empQualification->yearOfPassing}}
                                        </td>
                                        <td>
                                            @if($empQualification->certificate)
                                            <a href="{{ asset($empQualification->certificate) }}" target="_blank">
                                                <i class="icon-base ti tabler-file"></i> View
                                            </a>
                                            @else
                                            -
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{url('admin/employee/qualification/edit/'.$empQualification->id)}}"
                                                class="btn btn-warning btn-sm m-1">Edit</a>
                                            <form action="{{ route('employeeQualification.delete', $empQualification->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure you want to delete this qualification?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>


                                    </tr>
                                    @empty
                                    @endforelse

                                </tbody>
                            </table>
                            <!-- <div class="row" style="padding-top:5px;">
                                <div class="col-md-6">
                                </div>
                                <div class="col-md-6">
                                    <button id="save-order" class="btn btn-primary btn-sm" style="float: right;">Save
                                        Order</button>

                                </div>
                            </div> -->


                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="tab-pane fade" id="navs-pills-left-experience" role="tabpanel">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-8">
                                <h5>Experience Details</h5>
                            </div>
                            <div class="col-md-4">
                                <a class="btn btn-info text-white float-end" data-bs-toggle="offcanvas" data-bs-target="#addEmpExperienceCanvas">Add New</a>
                            </div>
                        </div>
                    </div>

                    <div class="offcanvas offcanvas-end offcanvas-large {{ $errors->any() ? 'show' : '' }}" id="addEmpExperienceCanvas" tabindex="-1"
                        style="{{ $errors->any() ? 'visibility:visible;' : '' }}">
                        <div class="offcanvas-header border-bottom">
                            <h5 class="offcanvas-title">Add Experience</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                        </div>

                        <div class="offcanvas-body">
                            <form method="POST" action="{{ route('employeeExperience.store') }}" enctype="multipart/form-data">
                                @csrf
                                <div id="dynamic-forms-container">
                                    <!-- Dynamic Forms -->
                                    <div class="form-session">
                                        <h4>Experience Session #<span class="form-count">1</span></h4>
                                        <div class="row">
                                            <div class="col-sm-6 mb-3">
                                                <input type="hidden" name="employeeId" value="{{$employee->id}}">
                                                <label for="organization_1" class="form-label">Organization</label>
                                                <input type="text" name="forms[0][organization]" id="organization_1" class="form-control">
                                                @error('forms.0.organization')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="job_position_1" class="form-label">Job Position</label>
                                                <input type="text" name="forms[0][job_position]" id="job_position_1" class="form-control">
                                                @error('forms.0.job_position')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="employment_nature_1" class="form-label">Employment Nature</label>
                                                <select name="forms[0][employment_nature]" id="employment_nature_1" class="form-select select2Basic">
                                                    <option value="" selected disabled>-- Select --</option>
                                                    <option value="Regular">Regular</option>
                                                    <option value="Contractual">Contractual</option>
                                                    <option value="Freelance">Freelance</option>
                                                    <option value="Stipend">Stipend</option>
                                                </select>
                                                @error('forms.0.employment_nature')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="duty_nature_1" class="form-label">Duty Nature</label>
                                                <select name="forms[0][duty_nature]" id="duty_nature_1" class="form-select select2Basic">
                                                    <option value="" selected disabled>-- Select --</option>
                                                    <option value="Administrative">Administrative</option>
                                                    <option value="Technical">Technical</option>
                                                    <option value="Supervisory">Supervisory</option>
                                                    <option value="Operational">Operational</option>
                                                    <option value="Teaching">Teaching</option>
                                                </select>
                                                @error('forms.0.duty_nature')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="period_from_1" class="form-label">Period From</label>
                                                <input type="date" name="forms[0][period_from]" id="period_from_1" class="form-control">
                                                @error('forms.0.period_from')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="period_to_1" class="form-label">Period To</label>
                                                <input type="date" name="forms[0][period_to]" id="period_to_1" class="form-control">
                                                @error('forms.0.period_to')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="status_1" class="form-label">Status</label>

                                                <select name="forms[0][status]" id="status_1" class="form-select select2Basic">
                                                    <option value="" selected disabled>-- Select --</option>
                                                    <option value="Ongoing">Ongoing</option>
                                                    <option value="Transferred">Transferred</option>

                                                </select>
                                                @error('forms.0.status')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="certificate_1" class="form-label">Certificate</label>
                                                <input type="file" name="forms[0][certificate]" id="certificate_1" class="form-control">

                                                @error('forms.0.certificate')
                                                <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-3">
                                    <button type="button" id="add-form" class="btn btn-info text-white float-end">Add New Form</button>
                                    <button type="submit" class="btn btn-success">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="card-datatable table-responsive">
                            <table class="table table-bordered table-responsive w-100" id="sortable-table"
                                data-model="EmployeeExperience" data-employee-id="{{ $employee->id }}">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Organization</th>
                                        <th>Designation </th>
                                        <th>Duty Nature </th>
                                        <th>Employment Nature</th>
                                        <th>From - To</th>
                                        <th>Status</th>
                                        <th>Certificate</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="sortable" data-model="EmployeeExperience"
                                    data-employee-id="{{ $employee->id }}">
                                    @forelse($empExperiences as $empExperience)
                                    <tr data-id="{{ $empExperience->id }}">
                                        <!-- <td>{{$loop->index +1 }} </td> -->
                                        <td>
                                            {{$loop->index +1 }}
                                            <!-- {{ $empExperience->priority }} -->
                                        </td>

                                        <td> {{$empExperience->organizationName}}

                                        </td>
                                        <td>
                                            {{$empExperience->designation}}

                                        </td>
                                        <td>
                                            {{$empExperience->dutyNature}}
                                        </td>
                                        <td>
                                            {{$empExperience->employmentNature}}
                                        </td>
                                        <td>
                                            {{ \Carbon\Carbon::parse($empExperience->fromDate)->format('d/m/Y') }} -

                                            @if($empExperience->status == 'Ongoing' && !$empExperience->toDate)
                                            Present
                                            @elseif($empExperience->toDate)
                                            {{ \Carbon\Carbon::parse($empExperience->toDate)->format('d/m/Y') }}
                                            @endif
                                        </td>
                                        <td>
                                            {{$empExperience->status}}
                                        </td>
                                        <td>
                                            @if($empExperience->certificate)
                                            <a href="{{asset($empExperience->certificate)}}" target="_blank"><i class="icon-base ti tabler-file"></i> View</a>
                                            @endif

                                        </td>
                                        <td>
                                            <a href="{{route('employeeExperience.edit',$empExperience->id)}}"
                                                class="btn btn-warning btn-sm m-1">Edit</a>
                                            <form action="{{ route('employeeExperience.delete', $empExperience->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm m-1"
                                                    onclick="return confirm('Are you sure you want to delete this experience?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    @endforelse

                                </tbody>
                            </table>
                            <!-- <div class="row" style="padding-top:5px;">
                                <div class="col-md-6">
                                </div>
                                <div class="col-md-6">
                                    <button id="save-order" class="btn btn-primary" style="float: right;">Save
                                        Order</button>

                                </div>
                            </div> -->


                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="tab-pane fade" id="navs-pills-left-publications" role="tabpanel">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-8">
                                <h5>Publications Details</h5>
                            </div>
                            <div class="col-md-4">
                                <a href="{{url('admin/employee/publications/create/'.$employee->id)}}"
                                    class="btn btn-info  text-white float-end ">Add New</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="card-datatable table-responsive">
                            <table class="table table-bordered table-responsive" id="sortable-table"
                                data-model="Publication" data-employee-id="{{ $employee->id }}">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Type</th>
                                        <th>Indexing</th>
                                        <th>Link</th>
                                        <th>Scholar link</th>
                                        <th>Year</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="sortable" data-model="Publication" data-employee-id="{{ $employee->id }}">
                                    @forelse($publications as $publication)
                                    <tr>
                                        <td>{{$loop->index +1 }} </td>
                                        <td>
                                            {{$publication->title}}
                                        </td>
                                        <td>
                                            {{$publication->type}}
                                        </td>
                                        <td>
                                            {{$publication->indexing}}
                                        </td>
                                        <td>
                                            <a href="{{$publication->scopus_link}}">{{$publication->scopus_link}}</a>
                                        </td>
                                        <td>
                                            <a href="{{$publication->scholar_link}}">{{$publication->scholar_link}}</a>
                                        </td>
                                        <td>
                                            {{$publication->year}}
                                        </td>
                                        <td>
                                            <a href="{{route('employeePublications.edit',$publication->id)}}"
                                                class="btn btn-warning btn-sm m-1">Edit</a>
                                            <form action="{{ route('employeePublications.destroy', $publication->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm m-1"
                                                    onclick="return confirm('Are you sure you want to delete this publication??')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    @endforelse
                                </tbody>
                            </table>
                            <!-- <div class="row" style="padding-top:5px;">
                                <div class="col-md-6">
                                </div>
                                <div class="col-md-6">
                                    <button id="save-order" class="btn btn-primary" style="float: right;">Save Order</button>
                                </div>
                            </div> -->


                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

@endsection
@section('custom-scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

<script>
    $(document).ready(function() {
        $('.select2Basic').select2({
            width: '100%'
        });
        document.addEventListener('shown.bs.offcanvas', function(event) {
            const offcanvas = event.target;

            $(offcanvas).find('.select2Basic').select2({
                width: '100%',
                dropdownParent: $(offcanvas),
                allowClear: true,
            });
        });
    });

    $(function() {
        // Make the table rows sortable
        $("#sortable").sortable({
            placeholder: "ui-state-highlight"
        });
        $("#sortable").disableSelection();

        // Save the new order
        $("#save-order").click(function() {
            let order = [];
            let model = $("#sortable").data("model"); // Fetch model name from the data attribute
            let employeeId = $("#sortable").data("employee-id");
            // alert(model)
            $("#sortable tr").each(function(index, element) {
                order.push($(element).data("id"));
            });

            $.ajax({
                url: "{{ route('records.reorder') }}",
                method: "POST",
                data: {
                    model: model,
                    ids: order,
                    employee_id: employeeId,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                    } else {
                        alert("An error occurred.");
                    }
                },
                error: function() {
                    alert("An error occurred while saving the order.");
                }
            });
        });
    });

    function getNew() {

        var status = document.getElementById('religion').value;

        if (status == "Other") {
            document.getElementById('otherReligion').style.display = 'block'; // Corrected
        } else {
            document.getElementById('otherReligion').style.display = 'none'; // Corrected
        }
    }

    $(document).ready(function() {
        // When the department_id dropdown changes
        $('#department_id').on('change', function() {
            var departmentId = $(this).val();

            // Check if a category was selected
            if (departmentId) {
                // Make an AJAX request to the server to get subcategories
                $.ajax({
                    url: '/admin/get-allied/' + departmentId, // URL for getting subcategories
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {

                        $('#alliedBranch').prop('disabled', false);
                        $('#alliedBranch').empty();
                        $('#alliedBranch').append(
                            '<option value="" disabled selected>Select Subcategory</option>'
                        );

                        $.each(data, function(key, subcategory) {
                            $('#alliedBranch').append('<option value="' + subcategory
                                .id + '">' + subcategory.title + '</option>');
                        });
                    }
                });
            } else {
                // If no category is selected, disable the subcategory dropdown
                $('#alliedBranch').prop('disabled', true);
                $('#alliedBranch').empty();
                $('#alliedBranch').append('<option value="" disabled selected>Select Subcategory</option>');
            }
        });
    });
</script>
<script>
    $(document).ready(function() {
        $('#qualifications').on('change', function() {
            var qualificationID = $(this).val();

            if (qualificationID) {
                $.ajax({
                    url: '{{ route("getDegrees", "") }}/' + qualificationID,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        $('#degree').empty(); // Clear the degree dropdown
                        $('#degree').append('<option value=""> -- Select --</option>'); // Default option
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
<script>
    $(document).ready(function() {

        // Save active tab when clicked
        $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
            localStorage.setItem('activeEmployeeTab', $(e.target).data('bs-target'));
        });

        // Load the saved tab after refresh
        let activeTab = localStorage.getItem('activeEmployeeTab');

        if (activeTab) {
            let tabTrigger = document.querySelector('[data-bs-target="' + activeTab + '"]');
            if (tabTrigger) {
                let tab = new bootstrap.Tab(tabTrigger);
                tab.show();
            }
        }

    });
    document.addEventListener("DOMContentLoaded", function() {

        @if($errors - > any())

        // Force open Qualification tab
        let tabTrigger = document.querySelector('[data-bs-target="#navs-pills-left-qualification"]');
        if (tabTrigger) {
            let tab = new bootstrap.Tab(tabTrigger);
            tab.show();
        }

        // Open offcanvas
        var offcanvasElement = document.getElementById('addEmpQualificationCanvas');
        var offcanvas = new bootstrap.Offcanvas(offcanvasElement);
        offcanvas.show();

        @endif

    });
</script>
<script>
    let formCount = 1;

    document.getElementById('add-form').addEventListener('click', () => {
        formCount++;
        const container = document.getElementById('dynamic-forms-container');
        const newForm = `
                <div class="form-session">
                    <h4>Experience Session #<span class="form-count">${formCount}</span></h4>
                     <div class="row">
                   
                    <div class="col-sm-6 mb-3">
                        <label for="organization_${formCount}" class="form-label">Organization</label>
                        <input type="text" name="forms[${formCount -1}][organization]" id="organization_${formCount}" class="form-control">
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="job_position_${formCount}" class="form-label">Job Position</label>
                        <input type="text" name="forms[${formCount - 1}][job_position]" id="job_position_${formCount}" class="form-control">
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="employment_nature_${formCount}" class="form-label">Employment Nature</label>
                         <select name="forms[${formCount - 1}][employment_nature]" id="employment_nature_${formCount}" class="form-select">
                            <option value="" selected disabled>Select Employment Nature</option>
                            <option value="Regular">Regular</option>
                            <option value="Contractual">Contractual</option>
                            <option value="Freelance">Freelance</option>
                            <option value="Stipend">Stipend</option>
                        </select>
                        </div>
                    <div class="col-sm-6 mb-3">
                        <label for="duty_nature_${formCount}" class="form-label">Duty Nature</label>
                        <select name="forms[${formCount - 1}][duty_nature]" id="duty_nature_${formCount}" class="form-select">
                            <option value="" selected disabled>Select Duty Nature</option>
                            <option value="Administrative">Administrative</option>
                            <option value="Technical">Technical</option>
                            <option value="Supervisory">Supervisory</option>
                            <option value="Operational">Operational</option>
                            <option value="Teaching">Teaching</option>
                        </select>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="period_from_${formCount}" class="form-label">Period From</label>
                        <input type="date" name="forms[${formCount - 1}][period_from]" id="period_from_${formCount}" class="form-control">
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="period_to_${formCount}" class="form-label">Period To</label>
                        <input type="date" name="forms[${formCount - 1}][period_to]" id="period_to_${formCount}" class="form-control">
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="status_${formCount}" class="form-label">Status</label>
                        <select name="forms[${formCount - 1}][status]" id="status_${formCount}" class="form-select">
                            <option value="" selected disabled>Select status</option>
                            <option value="Ongoing">Ongoing</option>
                            <option value="Transferred">Transferred</option>
                            
                        </select>
                        </div>
                    <div class="col-sm-6 mb-3">
                        <label for="certificate_${formCount}" class="form-label">Certificate</label>
                        <input type="file" name="forms[${formCount - 1}][certificate]" id="certificate_${formCount}" class="form-control">
                    </div>
                     </div>
                    <button type="button" class="btn btn-danger remove-form" id="remove_${formCount}">Remove</button>
                  

                </div>
            `;
        container.insertAdjacentHTML('beforeend', newForm);
        attachRemoveEvent();
    });
    // Function to attach remove event
    function attachRemoveEvent() {
        document.querySelectorAll('.remove-form').forEach(button => {
            button.addEventListener('click', function() {
                this.parentElement.remove();
            });
        });
    }

    // Attach the remove event to the initial form
    attachRemoveEvent();

    //teacher_lab div
    $(document).ready(function() {

        function toggleStaffCategory(isOnLoad = false) {

            let staffType = $('#empType_id option:selected').data('staff_type');
            let staffCategory = $('select[name="staff_category"]').val();

            staffCategory = staffCategory ? staffCategory.toString() : '';

            // ✅ On page load → show if already has value
            if (isOnLoad) {
                if (staffCategory === '1' || staffCategory === '2') {
                    $('#teachingLabDiv').removeClass('d-none');
                    return;
                }
            }

            // ✅ On change
            if (staffType === 'academic') {
                $('#teachingLabDiv').removeClass('d-none');
            } else {
                // ❌ Hide div
                $('#teachingLabDiv').addClass('d-none');

                // 🔥 Reset value to 0
                $('select[name="staff_category"]').val('0');
            }
        }

        // Page load
        toggleStaffCategory(true);

        // On change
        $('#empType_id').on('change', function() {
            toggleStaffCategory(false);
        });

    });
</script>
@endsection