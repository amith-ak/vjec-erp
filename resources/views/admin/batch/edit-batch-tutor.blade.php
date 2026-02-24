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
                            <a href="javascript:void(0);">Edit Tutor</a>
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
                    <form class="pt-0" method="POST" action="{{ route('batch-tutor.update',$tutor->id) }}"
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

                        <!-- Course Dropdown -->
                        <div class="mb-3">
                            <label for="course" class="form-label">Course</label>
                            <select id="course" class="select2 form-select" name="course">
                                <option value="bTech" {{ $tutor->course == "bTech" ? 'selected' : '' }}>B.Tech</option>
                                <option value="mTech" {{ $tutor->course  == "mTech" ? 'selected' : '' }}>M.Tech</option>
                                <option value="mba" {{ $tutor->course  == "mba" ? 'selected' : '' }}>MBA</option>
                            </select>
                        </div>

                        <!-- Staff Dropdown -->
                        <div class="mb-3">
                            <label for="employee_id" class="form-label">Staff</label>
                            <select id="employee_id" class="select2 form-select" name="employee_id">
                                @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}"
                                    {{ $tutor->employee_id == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->prefix }}{{ $employee->firstName }} {{ $employee->middleName }}
                                    {{ $employee->lastName }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Branch Dropdown -->
                        <div class="mb-3">
                            <label for="branch_id" class="form-label">Branch</label>
                            <select id="branch_id" class="select2 form-select" name="branch_id">
                                @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    {{ $tutor->branch_id == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->title }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="department_id" class="form-label">Department</label>
                            <select id="department_id" class="select2 form-select" name="department_id">
                                @foreach ($departments as $department)
                                <option value="{{ $department->id }}"
                                    {{$tutor->department_id == $department->id ? 'selected' : '' }}>
                                    {{ $department->title }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Semester Dropdown -->
                        <div class="mb-3">
                            <label for="semester" class="form-label">Semester</label>
                            <select id="semester" class="select2 form-select" name="semester">
                                @for ($i = 1; $i <= 8; $i++) <option value="{{ $i }}"
                                    {{$tutor->semester == $i ? 'selected' : '' }}>
                                    Semester {{ $i }}
                                    </option>
                                    @endfor
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="startDate" class="form-label">From Date<span
                                    class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="startDate" name="startDate"
                                value="{{$tutor->fromDate}}">
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select id="tutorStatus" class="select2 form-select" name="status" onchange="toggleDiv()">
                                <option value="ongoing" {{ old('status') == "ongoing" ? 'selected' : '' }}>
                                    Ongoing
                                </option>
                                <option value="completed" {{ old('status') == "completed" ? 'selected' : '' }}>
                                    Completed
                                </option>

                            </select>
                        </div>
                        <div class="mb-3" id="toDateDiv" style="display:none;">
                            <label for="endDate" class="form-label">To Date<span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="endDate" name="endDate"
                                value="{{$tutor->toDate}}">
                        </div>

                        <!-- Submit Button -->
                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <a href="javascript:void(0)" class="btn btn-secondary" onclick="window.history.back()">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update</button>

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
$(document).ready(function() {
    $('.select2').select2();
});
</script>
<script>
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
@endsection