@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-3">
        <div class="col-md-12">
            <nav aria-label="breadcrumb">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-custom-icon">
                        <li class="breadcrumb-item">
                            <a href="{{ url('admin/configurations') }}">Dashboard</a>
                            <i class="breadcrumb-icon icon-base ti tabler-chevron-right align-middle icon-xs"></i>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('batches.index') }}"> Academic Batches</a>
                            <i class="breadcrumb-icon icon-base ti tabler-chevron-right align-middle icon-xs"></i>
                        </li>

                        <li class="breadcrumb-item">
                            <a href="{{ route('batches.index') }}"> BATCH: {{$batch->title}}</a>
                            <i class="breadcrumb-icon icon-base ti tabler-chevron-right align-middle icon-xs"></i>

                        </li>
                        <li class="breadcrumb-item active">
                            <a href="javascript:void(0);">Tutor Details</a>
                        </li>

                        <li class="ms-auto">
                            <a href="javascript:history.back()" class="btn btn-sm btn-outline-secondary">
                                <i class="icon-base ti tabler-arrow-left me-1"></i> Back
                            </a>
                        </li>
                    </ol>
                </nav>

                <div class="row mb-2">
                    <div class="col-md-12">
                        <a class="btn btn-info float-end" href="{{ url('admin/configurations') }}">
                            Configurations
                        </a>
                    </div>
                </div>
        </div>

    </div>

    <div class="row">
        <!-- Tutor Details -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <b>Tutor Details</b>
                        <a class="btn btn-info text-white float-end" data-bs-toggle="offcanvas"
                            data-bs-target="#assignstaffCanvas">
                            Assign Staff
                        </a>
                    </h5>
                    <!-- Offcanvas start -->
                    <div class="offcanvas offcanvas-end {{ $errors->any() ? 'show' : '' }}" id="assignstaffCanvas"
                        tabindex="-1" style="{{ $errors->any() ? 'visibility:visible;' : '' }}">
                        <div class="offcanvas-header border-bottom">
                            <h5 class="offcanvas-title">Assign Staff</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                        </div>

                        <div class="offcanvas-body">
                            <form class="pt-0" method="POST" action="{{ route('batch-tutor.store',$batch->id) }}"
                                enctype="multipart/form-data">
                                @csrf

                                @if ($errors->any())
                                <div class="alert alert-warning">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endif
                                <input type="hidden" value="{{(($batch->scheme)->degree)->title }}" name="course">
                                <!-- Staff Dropdown -->
                                <div class="mb-3">
                                    <label for="employee_id" class="form-label">Staff</label>
                                    <select id="employee_id" class="select2Basic form-select" name="employee_id"
                                        required>
                                        <option value="">--Select Staff--</option>
                                        @foreach ($employees as $employee)
                                        @unless(App\Models\Tutor::where('employee_id', $employee->id)->exists())
                                        <option value="{{ $employee->id }}"
                                            {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->prefix }}{{ $employee->firstName }}
                                            {{ $employee->middleName }}
                                            {{ $employee->lastName }}
                                        </option>
                                        @endunless
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Branch Dropdown -->
                                <div class="mb-3">
                                    <label for="branch_id" class="form-label">Branch</label>
                                    <select id="branch_id" class="select2Basic form-select" name="branch_id" required>
                                        <option value="">--Select Branch--</option>
                                        @foreach ($branches as $branch)
                                        <option value="{{ $branch->id }}"
                                            {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                            {{ $branch->title }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="department_id" class="form-label">Department</label>
                                    <select id="department_id" class="select2Basic form-select" name="department_id"
                                        required>
                                        <option value="">--Select Department--</option>
                                    </select>
                                </div>
                                <input type="hidden" id="batch_id" value="{{ $batch->id }}">
                                <!-- Semester Dropdown -->
                                <div class="mb-3">
                                    <label for="semester" class="form-label">Semester</label>
                                    <select id="semester" class="select2Basic form-select" name="semester" required>
                                        <option value="">--Select Semester--</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="tutor_type" class="form-label">Tutor Type</label>
                                    <select id="tutor_type" class="select2Basic form-select" name="tutor_type" required>
                                        <option value="">--Select Tutor Type--</option>
                                        <option value="main">Main</option>
                                        <option value="sub">Sub</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="startDate" class="form-label">From Date<span
                                            class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="startDate" name="startDate"
                                        value="{{old('startDate')}}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select id="tutorStatus" class="select2Basic form-select" name="status"
                                        onchange="toggleDiv()">
                                        <option value="ongoing" {{ old('status') == "ongoing" ? 'selected' : '' }}>
                                            Ongoing
                                        </option>
                                        <option value="completed" {{ old('status') == "completed" ? 'selected' : '' }}>
                                            Completed
                                        </option>

                                    </select>
                                </div>
                                <div class="mb-3" id="toDateDiv" style="display:none;">
                                    <label for="endDate" class="form-label">To Date<span
                                            class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="endDate" name="endDate"
                                        value="{{old('endDate')}}">
                                </div>

                                <!-- Submit Button -->

                                <div class="col-sm-12 d-flex justify-content-end">
                                    <button type="button" data-bs-dismiss="offcanvas"
                                        class="btn btn-secondary ">Cancel</button>
                                    <button class="btn btn-primary ms-2" type="submit">ASSIGN</button>

                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Offcanvas end -->
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-12">

                            <div class="nav-align-top nav-tabs-shadow mb-4">
                                <ul class="nav nav-tabs" role="tablist">
                                    <li class="nav-item" style="padding-left: 26px;">
                                        <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
                                            data-bs-target="#navs-top-home" aria-controls="navs-top-home"
                                            aria-selected="true">
                                            Current
                                        </button>
                                    </li>
                                    <li class="nav-item">
                                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                                            data-bs-target="#navs-top-profile" aria-controls="navs-top-profile"
                                            aria-selected="false">
                                            Previous
                                        </button>
                                    </li>

                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="navs-top-home" role="tabpanel">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <th>#</th>
                                                    <th>Staff</th>
                                                    <th>Branch / Department</th>
                                                    <th>Contact Details</th>
                                                    <th>Duration</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </thead>
                                                @foreach($tutors as $key=>$tutor)
                                                <tr>
                                                    <td>{{$key+1}}</td>
                                                    <td>
                                                        {{$tutor->viewEmployee->prefix}}{{$tutor->viewEmployee->firstName}}&nbsp;{{$tutor->viewEmployee->middleName}}&nbsp;{{$tutor->viewEmployee->lastName}}
                                                    </td>
                                                    <td>
                                                        {{$tutor->viewBranch->code}} / {{$tutor->viewDepartment->title}}
                                                    </td>
                                                    <td>
                                                        {{$tutor->viewEmployee->phone}} /
                                                        {{$tutor->viewEmployee->email}}
                                                    </td>
                                                    <td>
                                                        {{$tutor->fromDate}} - @if($tutor->status != "ongoing")
                                                        {{$tutor->fromDate}} @else <strong>
                                                            Continuing

                                                        </strong> @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-success">Ongoing</span>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('employees.show', $tutor->viewEmployee->id) }}"
                                                            class="btn btn-sm btn-primary m-1">
                                                            View
                                                        </a>
                                                        <a href="{{url('admin/batch/tutor/edit/'.$tutor->id)}}"
                                                            class="btn btn-info btn-sm m-1">Edit</a>
                                                        <form action="{{ route('batch-tutor.delete', $tutor->id) }}"
                                                            method="POST" style="display:inline">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit" class="btn btn-sm btn-danger m-1"
                                                                onclick="return confirm('Are you sure you want to delete this tutor?')">
                                                                Delete
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="navs-top-profile" role="tabpanel">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <th>#</th>
                                                    <th>Staff</th>
                                                    <th>Branch / Department</th>
                                                    <th>Contact Details</th>
                                                    <th>Duration</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </thead>
                                                @foreach($prev_tutors as $key=>$prev_tutor)
                                                <tr>
                                                    <td>{{$key+1}}</td>
                                                    <td>
                                                        {{$prev_tutor->viewEmployee->prefix}}{{$prev_tutor->viewEmployee->firstName}}&nbsp;{{$prev_tutor->viewEmployee->middleName}}&nbsp;{{$prev_tutor->viewEmployee->lastName}}
                                                    </td>
                                                    <td>
                                                        {{$prev_tutor->viewBranch->code}} /
                                                        {{$prev_tutor->viewDepartment->title}}
                                                    </td>
                                                    <td>
                                                        {{$prev_tutor->viewEmployee->phone}} /
                                                        {{$prev_tutor->viewEmployee->email}}
                                                    </td>
                                                    <td>
                                                        {{ Carbon\Carbon::parse($prev_tutor->fromDate)->toDateString() }}
                                                        -
                                                        @if($prev_tutor->status != "ongoing")
                                                        {{ Carbon\Carbon::parse($prev_tutor->toDate)->toDateString() }}
                                                        @else
                                                        <strong>Ongoing</strong>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-danger">Completed</span>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('employees.show', $prev_tutor->viewEmployee->id) }}"
                                                            class="btn btn-sm btn-primary">
                                                            View
                                                        </a>
                                                    </td>
                                                </tr>
                                                @endforeach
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


    </div>
</div>
@endsection

@section('custom-scripts')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>

<script>
$(document).ready(function() {
    document.addEventListener('shown.bs.offcanvas', function(event) {
        const offcanvas = event.target;

        $(offcanvas).find('.select2Basic').select2({
            width: '100%',
            dropdownParent: $(offcanvas),
            allowClear: true,
        });
    });


});
    // toggle button
    function toggleDiv() {
        var selectedValue = document.getElementById("tutorStatus").value;
        var div = document.getElementById("toDateDiv");

        if (selectedValue === "completed") {
            div.style.display = "block"; // Show div
        } else {
            div.style.display = "none"; // Hide div
        }
    }
</script>
<script>
$('#branch_id').change(function() {

    let branch_id = $(this).val();

    $.ajax({

        url: "/admin/departments-by-branch/" + branch_id,
        type: "GET",

        success: function(data) {


            $('#department_id').html('<option value="">--Select Department--</option>');

            data.forEach(function(department) {

                $('#department_id').append(
                    `<option value="${department.id}">${department.title}</option>`
                );

            });

        }

    });

});

$('#branch_id').change(function() {

    let branch_id = $(this).val();
    let batch_id = $('#batch_id').val();

    if (branch_id) {

        $.ajax({

            url: "/admin/semesters-by-branch/" + batch_id + "/" + branch_id,
            type: "GET",

            success: function(data) {
                $('#semester').html('<option value="">--Select Semester--</option>');

                data.forEach(function(item) {

                    $('#semester').append(
                        `<option value="${item.id}">${item.title}</option>`
                    );

                });

            }

        });

    }

});
</script>

@endsection