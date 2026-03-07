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
                        <li class="breadcrumb-item ">
                            <a href="{{ route('batches.tutors',$batch->id) }}">Tutor Details</a>
                            <i class="breadcrumb-icon icon-base ti tabler-chevron-right align-middle icon-xs"></i>
                        </li>
                        <li class="breadcrumb-item active">
                            <a href="javascript:void(0);">Update Tutor</a>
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


        <!-- Assign Staff -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Update Tutor </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('batch-tutor.update',$tutor->id) }}">
                        @csrf

                        <input type="hidden" id="batch_id" value="{{ $batch->id }}">

                        <!-- Staff -->
                        <div class="mb-3">
                            <label class="form-label">Staff</label>
                            <select class="form-select" name="employee_id" id="employee_id">
                                <option value="">--Select Staff--</option>

                                @foreach ($employees as $employee)
                                @if(
                                !App\Models\Tutor::where('employee_id', $employee->id)->exists()
                                || $tutor->employee_id == $employee->id
                                )
                                <option value="{{ $employee->id }}"
                                    {{ $tutor->employee_id == $employee->id ? 'selected' : '' }}>

                                    {{ $employee->prefix }} {{ $employee->firstName }}
                                    {{ $employee->middleName }} {{ $employee->lastName }}

                                </option>
                                @endif
                                @endforeach
                            </select>
                        </div>


                        <!-- Branch -->
                        <div class="mb-3">
                            <label class="form-label">Branch</label>

                            <select id="branch_id" class="form-select select2Basic" name="branch_id">

                                <option value="">--Select Branch--</option>

                                @foreach ($branches as $branch)

                                <option value="{{ $branch->id }}"
                                    {{ $tutor->branch_id == $branch->id ? 'selected' : '' }}>

                                    {{ $branch->title }}

                                </option>

                                @endforeach

                            </select>

                        </div>


                        <!-- Department -->
                        <input type="hidden" id="selected_department" value="{{ $tutor->department_id }}">
                        <div class="mb-3">

                            <label class="form-label">Department</label>

                            <select id="department_id" class="form-select select2Basic" name="department_id">

                                <option value="{{ $tutor->department_id }}">
                                    {{ $tutor->viewDepartment->title }}
                                </option>

                            </select>

                        </div>

                        <input type="hidden" id="selected_semester" value="{{ $tutor->semester_id }}">
                        <!-- Semester -->
                        <div class="mb-3">
                            <label class="form-label">Semester</label>

                            <select id="semester" class="form-select select2Basic" name="semester_id">
                                <option value="">--Select Semester--</option>
                            </select>

                        </div>

                        <!-- Tutor Type -->
                        <div class="mb-3">

                            <label class="form-label">Tutor Type</label>

                            <select name="tutor_type" class="form-select select2Basic" id="tutor_type">

                                <option value="main" {{ $tutor->tutor_type == 'main' ? 'selected' : '' }}>
                                    Main
                                </option>

                                <option value="sub" {{ $tutor->tutor_type == 'sub' ? 'selected' : '' }}>
                                    Sub
                                </option>

                            </select>

                        </div>


                        <!-- From Date -->
                        <div class="mb-3">

                            <label class="form-label">From Date</label>

                            <input type="date" class="form-control" name="startDate" value="{{ $tutor->fromDate }}">

                        </div>


                        <!-- Status -->
                        <div class="mb-3">

                            <label class="form-label">Status</label>

                            <select id="tutorStatus" name="status" class="form-select select2Basic">

                                <option value="ongoing" {{ $tutor->status == 'ongoing' ? 'selected' : '' }}>
                                    Ongoing
                                </option>

                                <option value="completed" {{ $tutor->status == 'completed' ? 'selected' : '' }}>
                                    Completed
                                </option>

                            </select>

                        </div>


                        <!-- To Date -->
                        <div class="mb-3" id="toDateDiv"
                            style="{{ $tutor->status == 'completed' ? '' : 'display:none' }}">

                            <label class="form-label">To Date</label>

                            <input type="date" class="form-control" name="endDate" value="{{ $tutor->toDate }}">

                        </div>


                        <button class="btn btn-primary">
                            Update Tutor
                        </button>

                    </form>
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
    $('#employee_id').select2({
        width: '100%'
    });
    $('#branch_id').select2({
        width: '100%'
    });
    $('#department_id').select2({
        width: '100%'
    });
    $('#semester').select2({
        width: '100%'
    });
    $('#tutor_type').select2({
        width: '100%'
    });
    $('#tutorStatus').select2({
        width: '100%'
    });

});
</script>
<script>
$('#tutorStatus').change(function() {

    if ($(this).val() == 'completed') {

        $('#toDateDiv').show();

    } else {

        $('#toDateDiv').hide();

    }

});
</script>
<script>
$(document).ready(function() {

    let branch_id = $('#branch_id').val();
    let batch_id = $('#batch_id').val();
    let selected_semester = $('#selected_semester').val();

    if (branch_id) {

        loadSemesters(branch_id, batch_id, selected_semester);

    }

});


$('#branch_id').change(function() {

    let branch_id = $(this).val();
    let batch_id = $('#batch_id').val();

    loadSemesters(branch_id, batch_id, null);

});


function loadSemesters(branch_id, batch_id, selected_semester) {

    $.ajax({

        url: "/admin/semesters-by-branch/" + batch_id + "/" + branch_id,
        type: "GET",

        success: function(data) {

            $('#semester').html('<option value="">--Select Semester--</option>');

            data.forEach(function(item) {

                let selected = (item.id == selected_semester) ? "selected" : "";

                $('#semester').append(

                    `<option value="${item.id}" ${selected}>${item.title}</option>`

                );

            });

        }

    });

}
</script>
<script>
$(document).ready(function() {

    let branch_id = $('#branch_id').val();
    let batch_id = $('#batch_id').val();
    let selected_department = $('#selected_department').val();
    let selected_semester = $('#selected_semester').val();

    if (branch_id) {

        loadDepartments(branch_id, selected_department);
        loadSemesters(branch_id, batch_id, selected_semester);

    }

});


$('#branch_id').change(function() {

    let branch_id = $(this).val();
    let batch_id = $('#batch_id').val();

    loadDepartments(branch_id, null);
    loadSemesters(branch_id, batch_id, null);

});


function loadDepartments(branch_id, selected_department) {

    $.ajax({

        url: "/admin/departments-by-branch/" + branch_id,
        type: "GET",

        success: function(data) {

            $('#department_id').html('<option value="">--Select Department--</option>');

            data.forEach(function(item) {

                let selected = (item.id == selected_department) ? "selected" : "";

                $('#department_id').append(

                    `<option value="${item.id}" ${selected}>${item.title}</option>`

                );

            });

        }

    });

}
</script>
@endsection