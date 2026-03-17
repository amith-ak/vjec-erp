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
                    <a href="{{ route('department.index') }}">
                        Department
                    </a>
                </li>

                <li class="breadcrumb-item">
                    <a href="{{ route('department.index') }}">
                        {{$department->title}}
                    </a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    Department Details
                </li>

            </ol>
        </nav>
        <a class="btn btn-info mb-2" href="{{ url('admin/configurations') }}">
            Configurations
        </a>

    </div>
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-6">
                <div class="user-profile-header d-flex flex-column flex-lg-row text-sm-start text-center mb-5">

                    <div class="flex-grow-1 ">
                        <div
                            class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-5 flex-md-row flex-column gap-4">
                            <div class="user-profile-info">
                                <h4 class="mb-2 mt-lg-6"> {{$department->title}}</h4>
                                <ul
                                    class="list-inline mb-0 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-4 my-2">

                                    <li class="list-inline-item d-flex gap-2 align-items-center">
                                        <i class="icon-base ti tabler-map-pin  icon-lg"></i><span
                                            class="fw-medium">{{$department->location}}</span>
                                    </li>
                                    <li class="list-inline-item d-flex gap-2 align-items-center">
                                        <i class="icon-base ti tabler-calendar  icon-lg"></i><span
                                            class="fw-medium">Established:
                                            {{ Carbon\Carbon::parse($department->establishedDate)->format('F j, Y') }}</span>
                                    </li>
                                </ul>
                            </div>
                            <a href="javascript:void(0)" class="btn btn-primary mb-1">Dept. Code:
                                {{$department->code}}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/ Header -->

    <!-- Navbar pills -->
    <div class="row">
        <div class="col-md-12">
            <div class="nav-align-top">
               <ul class="nav nav-pills me-3" role="tablist">

                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profileTab" type="button">
                            <i class="icon-base ti tabler-user-check icon-sm me-1_5"></i>
                            Profile
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#teamsTab" type="button">
                            <i class="icon-base ti tabler-users icon-sm me-1_5"></i>
                            Teams
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#studentsTab" type="button">
                            <i class="icon-base ti tabler-layout-grid icon-sm me-1_5"></i>
                            Students
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#conTab" type="button">
                            <i class="icon-base ti tabler-link icon-sm me-1_5"></i>
                            Connections
                        </button>
                    </li>

                </ul>
            </div>
        </div>
    </div>
    <!--/ Navbar pills -->

    <!-- User Profile Content -->
    <div class="tab-content">
        <div class="tab-pane fade show active" id="profileTab">
            <div class="row">
                <div class="col-xl-4 col-lg-5 col-md-5">
                    <!-- Customer-detail Card -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="customer-avatar-section">
                                <div class="d-flex align-items-center flex-column">
                                    @if($hod)
                                    <img class="img-fluid rounded my-3" src="{{asset($hod->viewEmployee->image)}}"
                                        height="110" width="110" alt="User avatar" />
                                    <div class="customer-info text-center">
                                        <h4 class="mb-1">
                                            {{$hod->viewEmployee->prefix}} {{$hod->viewEmployee->firstName}}
                                            {{$hod->viewEmployee->middleName}} {{$hod->viewEmployee->lastName}}
                                        </h4>
                                        <h5 class="mb-1">Head of the Department</h5>
                                        <span class="badge bg-label-dark mt-1" style="white-space: normal;">
                                            {{$hod->viewEmployee->staffId_prefix}}-{{$hod->viewEmployee->staffId}}
                                        </span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @if($hod)
                            <div class="info-container">
                                <small
                                    class="d-block pt-4 border-top fw-normal text-uppercase text-muted my-3">DETAILS</small>

                                <ul class="list-unstyled">

                                    <li class="mb-3">
                                        <span class="fw-medium me-2"><b>Qualifications:</b></span>
                                        <span>
                                            @foreach($hod->viewEmployee->viewQualifications as $qualification)
                                            {{$qualification->viewQualification->title}} in {{$qualification->stream}}
                                            <br>
                                            @endforeach
                                        </span>
                                    </li>

                                    <li class="mb-3">
                                        <span class="fw-medium me-2"><b>Phone:</b></span>
                                        <span>{{$hod->viewEmployee->phone}}</span>
                                    </li>

                                    <li class="mb-3">
                                        <span class="fw-medium me-2"><b>Email:</b></span>
                                        <span>{{$hod->viewEmployee->email}}</span>
                                    </li>

                                    <li class="mb-3">
                                        <span class="fw-medium me-2"><b>Appointment Date:</b></span>
                                        <span>{{ \Carbon\Carbon::parse($hod->fromDate)->format('d-m-Y') }}</span>
                                    </li>

                                    <li class="mb-3">
                                        <span class="fw-medium me-2"><b>Status:</b></span>
                                        <span class="badge bg-label-success">Active</span>
                                    </li>

                                </ul>

                                <div class="d-flex justify-content-center">
                                    <a href="javascript:void(0)" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#updateHeadModal">
                                        Edit Details of HOD
                                    </a>
                                </div>
                            </div>
                            @else

                            <div class="alert alert-warning text-center mt-3">
                                No Head of Department has been assigned yet.
                                <br>
                                <a href="{{ route('department.head',$department->id) }}"
                                    class="btn btn-primary btn-sm mt-2">
                                    Assign Head
                                </a>
                            </div>

                            @endif
                        </div>
                    </div>
                    @if($hod)
                    <div class="modal fade" id="updateHeadModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form action="{{ route('department.saveUpdatedHead', $hod->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title">Update Details of HOD</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">

                                        <div class="mb-3">
                                            <label class="form-label">Employee</label>
                                            <select class="form-select select2Basic" name="departmentHead"
                                                id="departmentHead" required>
                                                <option value="">-- Select Employee --</option>
                                                @foreach($departmentHeads as $departmentHead)

                                                <option value="{{$departmentHead->id}}"
                                                    {{ old('departmentHead', $hod->employee_id ?? '') == $departmentHead->id ? 'selected' : '' }}>

                                                    {{$departmentHead->prefix}}
                                                    {{$departmentHead->firstName}}
                                                    {{$departmentHead->middleName}}
                                                    {{$departmentHead->lastName}}
                                                    ({{$department->title}})

                                                </option>

                                                @endforeach

                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">From Date</label>
                                            <input type="date" class="form-control" name="fromDate"
                                                value="{{ old('fromDate', \Carbon\Carbon::parse($hod->fromDate)->format('Y-m-d')) }}">
                                            @error('fromDate')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Status</label>
                                            <select class="form-select" name="status" id="status"
                                                onchange="toggleDiv()">
                                                <option value="ongoing"
                                                    {{ old('status', $hod->status) == 'ongoing' ? 'selected' : '' }}>
                                                    Ongoing
                                                </option>
                                                <option value="completed"
                                                    {{ old('status', $hod->status) == 'completed' ? 'selected' : '' }}>
                                                    Completed
                                                </option>
                                            </select>
                                        </div>

                                        <div class="mb-3" id="toDateDiv"
                                            style="display: {{ old('status', $hod->status) == 'completed' ? 'block' : 'none' }};">
                                            <label class="form-label">To Date</label>
                                            <input type="date" class="form-control" id="toDate" name="toDate"
                                                value="{{ old('toDate', $hod->toDate) }}">
                                            @error('toDate')
                                            <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif
                    <!-- /Customer-detail Card -->
                    <!-- Plan Card -->

                    <div class="card mb-4 ">
                        <div class="card-header">
                            <h5>Department Details</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>

                                        <td>Phone:</td>

                                        <td>@if($deptDetail) {{$deptDetail->phone}} @else -- @endif</td>
                                    </tr>
                                    <tr>

                                        <td>Address:</td>

                                        <td>@if($deptDetail) {{$deptDetail->address}} @endif</td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="d-flex justify-content-center">
                                <a href="javascript:void(0)" class="btn btn-primary mt-2" data-bs-toggle="modal"
                                    data-bs-target="#updateDeptModal">
                                    Edit Department Details
                                </a>
                            </div>
                            @if($department)
                            <div class="modal fade" id="updateDeptModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <form action="{{ route('department.details',$department->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Update Department Details</h5>
                                                <button type="button" class="btn-close"
                                                    data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">

                                                <div class="mb-3">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label for="title" class="form-label">Address for
                                                                Communication<span class="text-danger">*</span></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="text" class="form-control" id="address"
                                                                name="address"
                                                                value="{{ old('address', $deptDetail->address ?? '') }}"
                                                                required>
                                                            @error('address')
                                                            <small class="text-danger">{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label for="phone" class="form-label"
                                                                style="padding-left: 124px;">Phone<span
                                                                    class="text-danger">*</span></label>

                                                        </div>
                                                        <div class="col-md-8">
                                                            <input type="text" class="form-control" id="phone"
                                                                name="phone"
                                                                value="{{ old('phone', $deptDetail->phone ?? '') }}"
                                                                required>
                                                            @error('phone')
                                                            <small class="text-danger">{{ $message }}</small>
                                                            @enderror

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label for="vision" class="form-label"
                                                                style="padding-left: 124px;">Vision<span
                                                                    class="text-danger">*</span></label>

                                                        </div>
                                                        <div class="col-md-8">
                                                            <textarea class="form-control"
                                                                name="vision">{{ old('vision', $deptDetail->vision ?? '') }}</textarea>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="mb-3">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label for="mission" class="form-label"
                                                                style="padding-left: 124px;">Mission<span
                                                                    class="text-danger">*</span></label>

                                                        </div>
                                                        <div class="col-md-8">
                                                            <textarea class="form-control"
                                                                name="mission">{{ old('mission', $deptDetail->mission ?? '') }}</textarea>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="mb-3">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label for="longGolas" class="form-label"
                                                                style="padding-left: 75px;">Long Term Goals<span
                                                                    class="text-danger">*</span></label>

                                                        </div>
                                                        <div class="col-8">
                                                            <textarea id="summernote"
                                                                name="longGoals">{{ old('longGoals', $deptDetail->longGoals ?? '') }}</textarea>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="mb-3">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label for="shortGoals" class="form-label"
                                                                style="padding-left: 80px;">Short Term Goals<span
                                                                    class="text-danger">*</span></label>

                                                        </div>
                                                        <div class="col-8">
                                                            <textarea id="summernote1"
                                                                name="shortGoals">{{ old('shortGoals', $deptDetail->shortGoals ?? '') }}</textarea>
                                                        </div>
                                                    </div>

                                                </div>

                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endif

                        </div>

                    </div>


                    <!-- /Plan Card -->
                </div>
                <div class="col-xl-8 col-lg-7 col-md-7">
                    <div class="card h-100">
                        <div class="card-header">
                            <div class="d-flex justify-content-between mb-3">
                                <h3 class="card-title mb-0"> Mission , Vision and Goals</h3>

                            </div>
                        </div>
                        @if($deptDetail->vision)
                        <div class="card-body">
                            <div class="row mb-5">
                                <div class="col-md-6 d-flex">
                                    <div class="card text-center mb-3 w-100">
                                        <div class="card-header fw-bold">Vision</div>
                                        <div class="card-body">
                                            <p class="card-text text-start">{!! $deptDetail->vision !!}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 d-flex">
                                    <div class="card text-center mb-3 w-100">
                                        <div class="card-header fw-bold">Mission</div>
                                        <div class="card-body">
                                            <p class="card-text text-start">{!! $deptDetail->mission !!}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if($deptDetail->longGoals)
                            <div class="row mb-5">
                                <div class="col-md-12 col-lg-12">
                                    <div class="card mb-3 ">
                                        <div class="card-header text-center fw-bold">
                                            Long Term Goals
                                        </div>
                                        <div class="card-body">

                                            <p class="card-text text-start">{!!$deptDetail->longGoals!!}</p>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @if($deptDetail->shortGoals)
                            <div class="row mb-5">
                                <div class="col-md-12 col-lg-12">
                                    <div class="card mb-3">
                                        <div class="card-header text-center fw-bold">
                                            Short Term Goals
                                        </div>

                                        <div class="card-body">
                                            <p class="card-text text-start">
                                                {!! $deptDetail->shortGoals !!}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="teamsTab">
            <div class="row">
                <div class="col-12">

                    <div class="card">
                        <div class="card-header">
                            <h5>Department Team Members</h5>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                @foreach($teamMembers as $member)

                                <div class="col-md-3 mb-4 d-flex">
                                    <div class="card text-center border">
                                        <div class="card-body">

                                            <img src="{{ asset($member->image ?? 'https://via.placeholder.com/80') }}"
                                                class="rounded-circle mb-2" width="80">

                                            <h6 class="mb-0">
                                                {{$member->prefix}} {{$member->firstName}} {{$member->middleName}} {{$member->lastName}}
                                            </h6>

                                            <small class="text-muted">
                                                {{$member->viewDesignation->title ?? 'Staff'}}
                                            </small>

                                            <div class="mt-2">
                                                <span class="badge bg-label-primary">
                                                    {{$member->staffId_prefix}}-{{$member->staffId}}
                                                </span>
                                            </div>
                                               <div class="mt-2 text-black">
                                                    {{$member->email}}
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                @endforeach


                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!--/ User Profile Content -->
</div>
@endsection
@section('custom-scripts')
<!-- 1️⃣ jQuery FIRST -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- 2️⃣ Select2 CSS -->
<link href="{{ asset('assets/vendor/libs/select2/select2.css') }}" rel="stylesheet">

<!-- 3️⃣ Select2 JS -->
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.css" rel="stylesheet">

<!-- Include Summernote JS -->
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.js"></script>


<script>
$(document).ready(function() {

    $('#updateDeptModal').on('shown.bs.modal', function() {

        if ($('#summernote').next('.note-editor').length == 0) {
            $('#summernote').summernote({
                height: 300,
                placeholder: 'Write your text here...',
                dialogsInBody: true,
                dialogsFade: true,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview']]
                ]
            });
        }

        if ($('#summernote1').next('.note-editor').length == 0) {
            $('#summernote1').summernote({
                height: 300,
                placeholder: 'Write your text here...',
                dialogsInBody: true,
                dialogsFade: true,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview']]
                ]
            });
        }

    });

    $('#updateHeadModal').on('shown.bs.modal', function() {

        $('#departmentHead').select2({
            dropdownParent: $('#updateHeadModal'),
            width: '100%'
        });

    });

});

function toggleDiv() {
    const status = document.getElementById('status').value;
    const div = document.getElementById('toDateDiv');

    if (status === 'completed') {
        div.style.display = 'block';
    } else {
        div.style.display = 'none';
        document.getElementById('toDate').value = '';
    }
}

document.addEventListener("DOMContentLoaded", function() {

    @if($errors -> has('address') || $errors -> has('phone') || $errors -> has('vision') || $errors -> has(
        'mission') || $errors -> has('longGoals') || $errors -> has('shortGoals'))

    var deptModal = new bootstrap.Modal(document.getElementById('updateDeptModal'));
    deptModal.show();

    @elseif($errors -> has('departmentHead') || $errors -> has('fromDate') || $errors -> has('toDate'))

    var headModal = new bootstrap.Modal(document.getElementById('updateHeadModal'));
    headModal.show();

    @endif

});
</script>
@endsection