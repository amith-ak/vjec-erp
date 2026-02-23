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
                        <a href="{{ route('batch-branch-semesters.index') }}">Batch Branch Semesters</a>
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
            <h5 class="card-title mb-0">Create Batch Branch Semester</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('batch-branch-semesters.store') }}" method="POST">
                @csrf

                <div class="row">

                    {{-- Batch Branch --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Batch <span class="text-danger">*</span></label>
                        <select name="academic_batch_id" id="academic_batch_id" class="form-select select2Basic">
                            <option value="">-- Select Academic Batch --</option>

                            @foreach($academicBatches as $batch)
                            <option value="{{ $batch->id }}"
                                {{ old('academic_batch_id') == $batch->id ? 'selected' : '' }}>
                                {{ $batch->title }}
                            </option>
                            @endforeach
                        </select>
                        @error('academic_batch_id')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Branch <span class="text-danger">*</span></label>
                        <select name="branch_id" id="branch_id" class="form-select select2Basic">
                            <option value="">-- Select Branch --</option>
                        </select>
                        @error('branch_id')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    {{-- Semester --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Semester <span class="text-danger">*</span></label>
                        <select name="semester_id" class="form-select">
                            <option value="">Select Semester</option>
                            @foreach($semesters as $semester)
                            <option value="{{ $semester->id }}"
                                {{ old('semester_id') == $semester->id ? 'selected' : '' }}>
                                {{ $semester->title }}
                            </option>
                            @endforeach
                        </select>
                        @error('semester_id')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- From Date --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">From Date <span class="text-danger">*</span></label>
                        <input type="date" name="from_date" class="form-control" value="{{ old('from_date') }}">
                        @error('from_date')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- To Date --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">To Date <span class="text-danger">*</span></label>
                        <input type="date" name="to_date" class="form-control" value="{{ old('to_date') }}">
                        @error('to_date')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button class="btn btn-primary">Save</button>
                    <a href="{{ route('batch-branch-semesters.index') }}" class="btn btn-secondary">Back</a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
<script>
$(document).ready(function() {

    $('.select2Basic').select2({
        width: '100%',
        allowClear: true
    });

    $('#academic_batch_id').on('change', function() {

        let batchId = $(this).val();
        let branchSelect = $('#branch_id');

        // reset branch dropdown
        branchSelect.empty().append('<option value="">-- Select Branch --</option>');

        if (!batchId) {
            branchSelect.trigger('change');
            return;
        }

        $.ajax({
            url: "{{ route('batch.branches', ':id') }}".replace(':id', batchId),
            type: 'GET',
            success: function(branches) {

                if (branches.length === 0) {
                    branchSelect.append('<option value="">No branches found</option>');
                }

                $.each(branches, function(i, branch) {
                    branchSelect.append(
                        `<option value="${branch.id}">${branch.title}</option>`
                    );
                });

                branchSelect.trigger('change');
            }
        });
    });

});
</script>
@endsection