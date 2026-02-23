@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-3">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">

                    <li class="breadcrumb-item">
                        <a href="{{ url('admin/configurations') }}">
                            <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
                    </li>

                    <li class="breadcrumb-item" aria-current="page">
                        <a href="{{ route('branches.index') }}"> Branches</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Add New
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
            <h5 class="card-title mb-0">Create Branch</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('branches.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Degree<span class="text-danger">*</span></label>
                    <select name="degree_id" class="form-select" required>
                        <option value="">-- Select Degree --</option>

                        @foreach($degrees as $degree)
                        <option value="{{ $degree->id }}">
                            {{ $degree->title }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="title" class="form-label">Title<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" value="{{old('title')}}" required>
                </div>
                <div class="mb-3">
                    <label for="code" class="form-label">Branch code<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="code" name="code" value="{{old('code')}}" required>
                </div>
                <div class="mb-4">
                    <label for="branch" class="form-label">Established date<span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="establishedDate" name="establishedDate"
                        value="{{old('establishedDate')}}">
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="submit" class="btn btn-primary me-2">SAVE </button>
                    <a href="{{ route('branches.index') }}" class="btn btn-secondary">Back</a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection