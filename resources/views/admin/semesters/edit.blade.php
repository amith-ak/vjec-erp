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

                    <li class="breadcrumb-item">
                        <a href="{{ route('semesters.index') }}">Semesters</a>
                    </li>

                    <li class="breadcrumb-item active" aria-current="page">
                        Edit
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

    <!-- Card -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Edit Semester</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('semesters.update', $semester->id) }}" method="POST">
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
                <div class="row">
                    <div class="col-md-6">

                        <label for="title" class="form-label">
                            Title
                        </label>
                        <input type="text" class="form-control" id="title" name="title"
                            value="{{ old('title', $semester->title) }}" required>
                    </div>
                    <div class="col-md-6">

                        <div class="mb-4">
                            <label for="code" class="form-label">
                                Code
                            </label>
                            <input type="text" class="form-control" id="code" name="code"
                                value="{{ old('code', $semester->code) }}" required>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">


                    <a href="{{ route('semesters.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="btn btn-primary me-2">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection