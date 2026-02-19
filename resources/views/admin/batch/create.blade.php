@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <!-- Breadcrumb -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                {{-- <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}"><i class="icon-base ti tabler-home me-1"></i>Dashboard</a>
                </li> --}}

                <li class="breadcrumb-item">
                    <a href="{{ url('admin/configurations') }}">
                        <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
                </li>

                <li class="breadcrumb-item">
                    <a href="{{ route('batches.index') }}">Academic Batches</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    Add New
                </li>
            </ol>
        </nav>
        <a href="{{ route('batches.index') }}" 
            class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i>
            <span class="text-muted">Back</span>
        </a>

    </div>
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Create Batch</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('batches.store') }}" method="POST" enctype="multipart/form-data">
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
                <div class="mb-3">
                    <label class="form-label">Scheme<span class="text-danger">*</span></label>
                    <select name="scheme_id" class="form-select" required>
                        <option value="">-- Select Scheme --</option>

                        @foreach($schemes as $scheme)
                        <option value="{{ $scheme->id }}">
                            {{ $scheme->title }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label">Title<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" value="{{old('title')}}"
                        required>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="startDate" class="form-label">
                            Start Date <span class="text-danger">*</span>
                        </label>
                        <input type="date" class="form-control" id="startDate" name="startDate"
                            value="{{ old('startDate') }}">
                    </div>

                    <div class="col-md-6">
                        <label for="endDate" class="form-label">
                            End Date <span class="text-danger">*</span>
                        </label>
                        <input type="date" class="form-control" id="endDate" name="endDate"
                            value="{{ old('endDate') }}">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('batches.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save</button>

                    
                </div>

            </form>
        </div>
    </div>
</div>
@endsection