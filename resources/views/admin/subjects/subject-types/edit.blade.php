@extends('layouts.admin.app')
@section('content')

<div class="container-xxl flex-grow-1 container-p-y">

    <!-- Breadcrumb -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">

                <li class="breadcrumb-item">
                    <a href="{{ url('admin/configurations') }}">
                        <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations
                    </a>
                </li>

                <li class="breadcrumb-item">
                    <a href="{{ route('admin.subject-types.index') }}">
                        Subject Types
                    </a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    Edit
                </li>
            </ol>
        </nav>

        <a href="{{ route('admin.subject-types.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i>Back
        </a>
    </div>

    <!-- Form Card -->
    <div class="card">
        <div class="card-body">

            <form action="{{ route('admin.subject-types.update', $subjectType->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text"
                               name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $subjectType->title) }}"
                               placeholder="Enter Subject Type Title">

                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="1" {{ $subjectType->status == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $subjectType->status == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                </div>

                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.subject-types.index') }}" 
                    class="btn btn-outline-secondary">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        Update
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>

@endsection