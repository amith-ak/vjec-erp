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
                    <a href="{{ route('admin.subject-categories.index') }}">
                        Subject Categories
                    </a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    Create
                </li>

            </ol>
        </nav>

        <a href="{{ route('admin.subject-categories.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i>Back
        </a>
    </div>

    <!-- Card -->
    <div class="card">
        <div class="card-body">

            <form action="{{ route('admin.subject-categories.store') }}" method="POST">
                @csrf

                <div class="row">

                    <div class="col-md-12">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text"
                               name="title"
                               value="{{ old('title') }}"
                               class="form-control @error('title') is-invalid @enderror"
                               placeholder="Enter Subject Category Title">

                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="mt-4 d-flex justify-content-end gap-2">

                    <a href="{{ route('admin.subject-categories.index') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary px-4">
                        Save
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection