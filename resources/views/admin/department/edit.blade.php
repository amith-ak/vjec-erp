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

                    <li class="breadcrumb-item">
                        <a href="{{ route('department.index') }}">Department</a>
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
            <h5 class="card-title mb-0">Update Department</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('department.update',$department->id) }}" method="POST">
                @csrf
                <input name="_method" type="hidden" value="PUT">
                <div class="mb-3">
                    <label for="title" class="form-label">Title<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" value="{{$department->title}}"
                        required>
                    @error('title')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="row ">

                    <div class="col-md-6">
                        <label for="code" class="form-label">Branch Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="code" name="code" value="{{ $department->code }}"
                            required>

                        @error('code')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="branch_id" class="form-label">Branch</label>

                            <select class="form-control select2Basic" name="branch_id" id="branch_id">
                                <option value="">Select one</option>

                                @foreach($branches as $branch)
                                <option value="{{ $branch->id }}"
                                    {{ $department->branch_id == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->title }}
                                </option>
                                @endforeach
                            </select>

                            @error('branch_id')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>
                    </div>
                </div>
                <div class="row ">

                    <div class="col-md-6">
                        <label for="branch" class="form-label">Established date<span
                                class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="establishedDate" name="establishedDate"
                            value="{{$department->establishedDate}}">
                        @error('establishedDate')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="location" class="form-label">Location<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="location" name="location"
                                value="{{$department->location}}">
                            @error('location')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('department.index') }}" class="btn btn-secondary">Cancel</a>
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
    $('#branch_id').select2({
        width: '100%'
    });
});
</script>
@endsection