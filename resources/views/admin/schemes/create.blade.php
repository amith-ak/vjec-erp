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
                    <a href="{{ route('scheme.index') }}">Schemes</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    Add New
                </li>
            </ol>
        </nav>
        <a href="{{ route('scheme.index') }}" 
            class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i>
            <span class="text-muted">Back</span>
        </a>

    </div>
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Create Scheme</h5>
        </div>
        <div class="card-body">
            <form action="{{ url('admin/scheme/store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label">Title<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>
                <div class="mb-4">
                    <label for="effectiveYear" class="form-label">Effective Year<span
                            class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="effectiveYear" name="effectiveYear" required>
                </div>
                <button type="submit" class="btn btn-primary me-2">Save</button>
                <a href="{{ route('scheme.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection