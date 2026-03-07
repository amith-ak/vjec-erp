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
                        <a href="{{ route('degree.index') }}">Degree</a>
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

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Edit Degree</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('degree.update',$degree->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input name="_method" type="hidden" value="PUT">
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
                    <label for="qualification_id" class="form-label">Qualification <span
                            class="text-danger">*</span></label>
                    <select name="qualification_id" id="qualification_id" class="form-control" required>
                        @foreach ($qualifications as $type)
                        <option value="{{ $type->id }}" {{ $degree->qualification_id == $type->id ? 'selected' : '' }}>
                            {{ $type->title }}
                        </option>
                        @endforeach
                    </select>
                </div>


                <div class="mb-3">
                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ $degree->title }}">
                    @error('title')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="duration" class="form-label">Duration <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="duration" name="duration"
                        value="{{ $degree->duration }}">
                    @error('duration')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label d-flex align-items-center gap-2">
                        Degree Structure <span class="text-danger">*</span>

                        <i class="ti tabler-info-circle text-primary fs-5" role="button" tabindex="0"
                            data-bs-toggle="popover" data-bs-trigger="focus" data-bs-placement="right"
                            data-bs-html="true" title="Degree Structure" data-bs-content="
                <strong>Has Branches:</strong> Degree contains multiple branches (e.g., BTech, MTech).<br>
                <strong>Has Specializations:</strong> Degree contains specializations instead of branches (e.g., PhD, PDF).
               ">
                        </i>
                    </label>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="degree_type_flag" id="degreeHasBranches"
                            value="1" {{ old('degree_type_flag', $degree->degree_type_flag) == 1 ? 'checked' : '' }}>
                        <label class="form-check-label" for="degreeHasBranches">
                            Has Branches
                        </label>
                    </div>

                    <div class="form-check mt-1">
                        <input class="form-check-input" type="radio" name="degree_type_flag"
                            id="degreeHasSpecializations" value="0"
                            {{ old('degree_type_flag', $degree->degree_type_flag) == 0 ? 'checked' : '' }}>
                        <label class="form-check-label" for="degreeHasSpecializations">
                            Has Specializations
                        </label>
                    </div>

                    @error('degree_type_flag')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>


                <div class="d-flex justify-content-end gap-2 mt-3">

                    <a href="{{ route('degree.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary me-2">UPDATE</button>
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
    $('#qualification_id').select2({
        width: '100%'
    });
});

    //info 
    document.addEventListener('DOMContentLoaded', function() {
        const popoverTriggerList = [].slice.call(
            document.querySelectorAll('[data-bs-toggle="popover"]')
        );

        popoverTriggerList.map(function(popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl);
        });
    });
</script>
@endsection