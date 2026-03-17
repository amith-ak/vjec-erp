@extends('layouts.admin.app')
@section('content')
<style>
    .select2-container .select2-selection--single {
        height: 38px !important;
        display: flex !important;
        align-items: center !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: normal !important;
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
                    Assign Department Head and Details
                </li>

            </ol>
        </nav>
        <a class="btn btn-info mb-2" href="{{ url('admin/configurations') }}">
            Configurations
        </a>

    </div>
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="card text-center mb-3">
                <div class="card-header pt-1">
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item">
                            <button type="button"
                                class="nav-link {{ session('activeTab') != 'navs-tab-details' ? 'active' : '' }}"
                                data-bs-toggle="tab" data-bs-target="#navs-tab-home">
                                Department Head
                            </button>
                        </li>

                        <li class="nav-item">
                            <button type="button"
                                class="nav-link {{ session('activeTab') == 'navs-tab-details' ? 'active' : '' }}"
                                data-bs-toggle="tab" data-bs-target="#navs-tab-details">
                                Details
                            </button>
                        </li>

                    </ul>
                </div>
                <div class="card-body pt-3">
                    <div class="tab-content p-0">
                        <div class="tab-pane fade {{ session('activeTab') != 'navs-tab-details' ? 'show active' : '' }}"
                            id="navs-tab-home" role="tabpanel">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Assign Head to the Department</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row col-md-10">
                                        <form action="{{ route('assignedHead.store',$department->id) }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="mb-3">
                                                <div class="row mb-3 align-items-start">
                                                    <div class="col-md-3">
                                                        <label for="departmentHead" class="form-label">
                                                            Employee
                                                        </label>
                                                    </div>

                                                    <div class="col-md-9">
                                                        <select class="form-select select2Basic" name="departmentHead"
                                                            id="departmentHead">

                                                            <option value="">
                                                                {{ $assignedHead 
                                                                ? optional($assignedHead->employee)->prefix.' '.optional($assignedHead->employee)->firstName.' '.optional($assignedHead->employee)->lastName.'-- Select Employee --'
                                                                : '-- Select Employee --' }}
                                                            </option>

                                                            @foreach($departmentHeads as $departmentHead)

                                                            <option value="{{$departmentHead->id}}"
                                                                {{ old('departmentHead', $assignedHead->employee_id ?? '') == $departmentHead->id ? 'selected' : '' }}>

                                                                {{$departmentHead->prefix}}
                                                                {{$departmentHead->firstName}}
                                                                {{$departmentHead->middleName}}
                                                                {{$departmentHead->lastName}}
                                                                ({{$department->title}})

                                                            </option>

                                                            @endforeach

                                                        </select>

                                                        @error('departmentHead')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>

                                                </div>

                                            </div>
                                            <div class="mb-3">
                                                <div class="row mb-3 align-items-start">
                                                    <div class="col-md-3">
                                                        <label for="fromDate" class="form-label">From date<span
                                                                class="text-danger"></span></label>
                                                    </div>
                                                    <div class="col-md-9">
                                                        <input type="date" class="form-control" id="fromDate"
                                                            name="fromDate"
                                                            value="{{ old('fromDate', isset($assignedHead->fromDate) ? \Carbon\Carbon::parse($assignedHead->fromDate)->format('Y-m-d') : '') }}">

                                                        @error('fromDate')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <div class="row mb-3 align-items-start">
                                                    <div class="col-md-3">
                                                        <label for="status" class="form-label">Status</label>
                                                    </div>

                                                    <div class="col-md-9">
                                                        <select id="status" class="select2Basic form-select"
                                                            name="status" onchange="toggleDiv()">

                                                            <option value="ongoing"
                                                                {{ old('status', $assignedHead->status ?? '') == "ongoing" ? 'selected' : '' }}>
                                                                Ongoing
                                                            </option>

                                                            <option value="completed"
                                                                {{ old('status', $assignedHead->status ?? '') == "completed" ? 'selected' : '' }}>
                                                                Completed
                                                            </option>

                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-3" id="toDateDiv"
                                                style="display: {{ old('status', $assignedHead->status ?? '') == 'completed' ? 'block' : 'none' }};">

                                                <div class="row mb-3 align-items-start">
                                                    <div class="col-md-3">
                                                        <label for="toDate" class="form-label">To date</label>
                                                    </div>

                                                    <div class="col-md-9">
                                                        <input type="date" class="form-control" id="toDate"
                                                            name="toDate"
                                                            value="{{ old('toDate', $assignedHead->toDate ?? '') }}">

                                                        @error('toDate')
                                                        <small class="text-danger">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="d-flex justify-content-end gap-2 mt-3">
                                                <a href="{{ route('department.index') }}"
                                                    class="btn btn-secondary">Cancel</a>
                                                <button type="submit" class="btn btn-primary">Save</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade {{ session('activeTab') == 'navs-tab-details' ? 'show active' : '' }}"
                            id="navs-tab-details" role="tabpanel">
                            <div class="row mb-5">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>
                                                Department Details
                                            </h4>
                                        </div>
                                        <div class="card-body">
                                            <form action="{{ route('department.details',$department->id) }}"
                                                method="POST" enctype="multipart/form-data">
                                                @csrf
                                                @if ($errors->any())
                                                <div class="alert alert-warning" role="alert">
                                                    <ul>
                                                        @foreach($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                                @endif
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
                                                            <textarea id="summernote" name="longGoals"> {{ old('longGoals', $deptDetail->longGoals ?? '') }} </textarea>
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
                                                            <textarea id="summernote1" name="shortGoals">{{ old('shortGoals', $deptDetail->shortGoals ?? '') }}</textarea>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="d-flex justify-content-end gap-2 mt-3">
                                                    <a href="{{ route('department.index') }}"
                                                        class="btn btn-secondary">Cancel</a>
                                                    <button type="submit" class="btn btn-primary">Save</button>
                                                </div>
                                            </form>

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
<!-- Include jQuery (required for Summernote) -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-lite.min.css" rel="stylesheet">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Include Summernote JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-lite.min.js"></script>
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
<script>
    $(document).ready(function() {
        $('.select2Basic').select2({
            width: '100%'
        });
    })
</script>
<script>
    // Initialize Summernote editor
    $(document).ready(function() {
        $('#summernote').summernote({
            height: 300, // Set the height of the editor
            placeholder: 'Write your text here...',
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
        $('#summernote1').summernote({
            height: 300, // Set the height of the editor
            placeholder: 'Write your text here...',
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
    });
    // toggle button
    function toggleDiv() {
        const status = document.getElementById('status').value;
        const div = document.getElementById('toDateDiv');

        if (status === 'completed') {
            div.style.display = 'block';
        } else {
            div.style.display = 'none';
        }
    }
   
</script>

@endsection