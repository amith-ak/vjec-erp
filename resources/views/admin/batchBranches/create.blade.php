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
                        <a href="{{ route('batch-branches.index') }}">Batch Branches</a>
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
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Create Batch Branch</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('batch-branches.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row col-md-12 mb-4">
                    <div class="col-md-6 ">
                        <label class="form-label">Academic Batch<span class="text-danger">*</span></label>
                        <select name="academic_batch_id" id="academic_batch_id" class="form-select select2Basic"
                            required>
                            <option value="">-- Select Academic Batch --</option>

                            @foreach($academicBatches as $academicBatch)
                            <option value="{{ $academicBatch->id }}" data-start-date="{{ $academicBatch->startDate }}"
                                data-end-date="{{ $academicBatch->endDate }}">
                                {{ $academicBatch->title }}
                            </option>
                            @endforeach
                        </select>

                    </div>

                    <div class="col-md-6 ">
                        <label class="form-label">Branch<span class="text-danger">*</span></label>
                        <select name="branch_id" class="form-select select2Basic" required>
                            <option value="">-- Select Branch --</option>

                            @foreach($branches as $branch)
                            <option value="{{ $branch->id }}">
                                {{ $branch->title }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row col-md-12 mb-4">
                    <div class="col-md-6 ">
                        <label for="division" class="form-label">Division<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="division" name="division"
                            value="{{old('division')}}" required>
                    </div>

                    <div class="col-md-6 ">
                        <label for="sanctionedCount" class="form-label">Sanctioned Count<span
                                class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="sanctionedCount" name="sanctionedCount"
                            value="{{old('sanctionedCount')}}" required>

                    </div>
                </div>
                <div class="row col-md-12 mb-4">
                    <div class="col-md-6 ">
                        <label for="startYear" class="form-label">Start Year<span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="startYear" name="startYear"
                            value="{{ old('startYear') }}">

                    </div>
                    <div class="col-md-6 ">
                        <label for="endYear" class="form-label">End Year<span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('endYear') is-invalid @enderror" id="endYear"
                            name="endYear" value="{{ old('endYear') }}">
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="submit" class="btn btn-primary me-2">SAVE </button>
                    <a href="{{ route('batch-branches.index') }}" class="btn btn-secondary">Back</a>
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

    $('.select2Basic').select2({
        width: '100%',
        allowClear: true
    });

    $('#academic_batch_id').on('change', function() {

        const selected = $(this).find(':selected');

        const startDate = selected.data('start-date');
        const endDate = selected.data('end-date');

        if (!startDate || !endDate) {
            $('#startYear').val('');
            $('#endYear').val('');
            return;
        }

        const startYear = new Date(startDate).getFullYear();
        const endYear = new Date(endDate).getFullYear();

        $('#startYear').val(startYear);
        $('#endYear').val(endYear);
    });

});
</script>
@endsection