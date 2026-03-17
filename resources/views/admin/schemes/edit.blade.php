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
                        <a href="{{ route('scheme.index') }}">Schemes</a>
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



    <!-- Card -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Update Scheme</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('scheme.update', $scheme) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="degree_id" class="form-label">Degree<span class="text-danger">*</span></label>
                    <select name="degree_id" id="degree_id" class="form-select select2Basic" required>
                        <option value="">-- Select Degree --</option>
                        @foreach($degrees as $degree)
                            <option value="{{ $degree->id }}" {{ old('degree_id', $scheme->degree_id) == $degree->id ? 'selected' : '' }}>
                                {{ $degree->title }}
                            </option>
                        @endforeach
                    </select>
                    @error('degree_id')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" class="form-control" name="title" placeholder="eg: 2012 Scheme" value="{{ old('title', $scheme->title) }}">
                </div>
               
                    @error('title')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror

                <div class="mb-4">
                    <label class="form-label">Effective Year</label>
                    <input type="number" class="form-control" name="effectiveYear"
                        value="{{ old('effectiveYear', $scheme->effectiveYear) }}">
                    @error('effectiveYear')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">

                    <a href="{{ route('scheme.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary me-2">UPDATE</button>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection
@section('scripts')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
<script>
    $(document).ready(function(){
            $('#degree_id').select2({
        width: '100%'
    });
    })
</script>
@endsection