@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <!-- Breadcrumb -->
    <div class="row mb-3">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-custom-icon">
                    <li class="breadcrumb-item">
                        <a href="{{ url('admin/configurations') }}">Dashboard</a>
                        <i class="breadcrumb-icon icon-base ti tabler-chevron-right align-middle icon-xs"></i>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('degree-semesters.index') }}">Degree Semesters</a>
                        <i class="breadcrumb-icon icon-base ti tabler-chevron-right align-middle icon-xs"></i>

                    </li>
                    <li class="breadcrumb-item active">
                        <a href="javascript:void(0);">Create</a>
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
            <h5 class="card-title mb-0">Create Degree Semester</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('degree-semesters.store') }}" method="POST" enctype="multipart/form-data">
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

                <div class="col-md-12 mb-3">
                    <label class="form-label">Degree</label>
                    <select name="degree_id" class="form-select" required>
                        <option value="">-- Select Degree --</option>
                        @foreach($degrees as $degree)
                        <option value="{{ $degree->id }}">{{ $degree->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12 mb-4">
                    <label class="form-label">Semester</label>
                    <select name="semester_id" class="form-select" required>
                        <option value="">-- Select Semester --</option>
                        @foreach($semesters as $semester)
                        <option value="{{ $semester->id }}">{{ $semester->title }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">SAVE </button>

                <a href="{{ route('degree-semesters.index') }}" class="btn btn-secondary">Back</a>

            </form>
        </div>
    </div>
</div>
@endsection