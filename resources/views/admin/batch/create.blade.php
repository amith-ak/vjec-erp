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
                        <a href="{{ route('batches.index') }}">Academic Batches</a>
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

                <button type="submit" class="btn btn-primary me-2">SAVE </button>

                <a href="{{ route('batches.index') }}" class="btn btn-secondary">Back</a>

            </form>
        </div>
    </div>
</div>
@endsection