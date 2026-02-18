@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <!-- Breadcrumb -->
    <div class="row mb-3">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ url('admin/configurations') }}">
                            <i class="fa-solid fa-house-crack"></i> Dashboard
                        </a>
                    </li>
                    <li class="breadcrumb-item " aria-current="page">Schemes</li>
                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-4 text-end">
            <a class="btn btn-info mb-2" href="{{ url('admin/configurations') }}">
                Configurations
            </a>
        </div>
    </div>

    <!-- Card -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Edit Scheme</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('scheme.update', $scheme) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" class="form-control" name="title" value="{{ old('title', $scheme->title) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Effective Year</label>
                    <input type="text" class="form-control" name="effectiveYear"
                        value="{{ old('effectiveYear', $scheme->effectiveYear) }}">
                </div>

                <button type="submit" class="btn btn-primary">UPDATE</button>
                <a href="{{ route('scheme.index') }}" class="btn btn-secondary">Cancel</a>
            </form>

        </div>
    </div>

</div>
@endsection