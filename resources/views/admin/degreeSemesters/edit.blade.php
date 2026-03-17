@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <!-- Breadcrumb -->
    <div class="row mb-3">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">

                    <li class="breadcrumb-item">
                        <a href="{{ url('admin/configurations') }}">
                            <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
                    </li>

                    <li class="breadcrumb-item" aria-current="page">
                        <a href="{{ route('degree-semesters.index') }}"> Degree Semesters</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Update
                    </li>
                </ol>
            </nav>
        </div>
        <div class="col-md-4 text-end">
            <a class="btn btn-info mb-2" href="{{ url('admin/configurations') }}">
                Configurations
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Update Degree Semester</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('degree-semesters.update', $degreeSemester->id) }}" method="POST">
                @csrf
                @method('PUT')

                @if ($errors->any())
                <div class="alert alert-warning">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- Degree -->
                <div class="mb-3">
                    <label class="form-label">Degree <span class="text-danger">*</span></label>
                    <select name="degree_id" id="degree_id" class="form-select" required>
                        <option value="">-- Select Degree --</option>
                        @foreach($degrees as $degree)
                        <option value="{{ $degree->id }}"
                            {{ $degreeSemester->degree_id == $degree->id ? 'selected' : '' }}>
                            {{ $degree->title }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Semester -->
                <div class="mb-3">
                    <label class="form-label">Semester <span class="text-danger">*</span></label>
                    <select name="semester_id" id="semester_id" class="form-select" required>
                        <option value="">-- Select Semester --</option>
                        @foreach($semesters as $semester)
                        <option value="{{ $semester->id }}"
                            {{ $degreeSemester->semester_id == $semester->id ? 'selected' : '' }}>
                            {{ $semester->title }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('degree-semesters.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">UPDATE</button>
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
    $('#degree_id').select2({
        width: '100%'
    });
    $('#semester_id').select2({
        width: '100%'
    });
});
</script>
@endsection