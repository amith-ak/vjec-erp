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
            <h5 class="card-title mb-0">Edit Batch Branch</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('batch-branches.update', $batchBranch->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row col-md-12 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Academic Batch </label>
                        <select name="academic_batch_id" class="form-select" id="academic_batch_id" required>
                            <option value="">-- Select Academic Batch --</option>
                            @foreach($academicBatches as $academicBatch)
                            <option value="{{ $academicBatch->id }}"
                                {{ old('academic_batch_id', $batchBranch->academic_batch_id) == $academicBatch->id ? 'selected' : '' }}>
                                {{ $academicBatch->title }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 ">
                        <label class="form-label">Branch </label>
                        <select name="branch_id" class="form-select" required>
                            <option value="">-- Select Branch --</option>
                            @foreach($branches as $branch)
                            <option value="{{ $branch->id }}"
                                {{ old('branch_id', $batchBranch->branch_id) == $branch->id ? 'selected' : '' }}>
                                {{ $branch->title }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row col-md-12 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Division </label>
                        <input type="text" name="division" class="form-control"
                            value="{{ old('division', $batchBranch->division) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Sanctioned Count </label>
                        <input type="number" name="sanctionedCount" class="form-control"
                            value="{{ old('sanctionedCount', $batchBranch->sanctionedCount) }}">
                    </div>
                </div>

                <div class="row col-md-12 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Start Year</label>
                        <input type="number" id="startYear" name="startYear" class="form-control"
                            value="{{ old('startYear', $batchBranch->startYear) }}">

                    </div>

                    <div class="col-md-6">
                        <label class="form-label">End Year </label>

                        <input type="number" id="endYear" name="endYear"
                            class="form-control @error('endYear') is-invalid @enderror"
                            value="{{ old('endYear', $batchBranch->endYear) }}">


                        @error('endYear')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="submit" class="btn btn-primary me-2">UPDATE</button>
                    <a href="{{ route('batch-branches.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('custom-scripts')
<script>
function fillYearsFromBatch() {

    const select = document.getElementById('academic_batch_id');
    if (!select.value) return;

    const text = select.options[select.selectedIndex].text;

    // Extract numbers (handles: 2026 - 2028, 2021-25, etc.)
    const numbers = text.match(/\d+/g);

    if (!numbers || numbers.length < 2) return;

    let startYear = numbers[0];
    let endYear = numbers[1];

    // Handle short year like "25" → "2025"
    if (endYear.length === 2) {
        endYear = startYear.substring(0, 2) + endYear;
    }

    document.getElementById('startYear').value = startYear;
    document.getElementById('endYear').value = endYear;
}

// On change
document.getElementById('academic_batch_id')
    .addEventListener('change', fillYearsFromBatch);

// On page load (EDIT case)
document.addEventListener('DOMContentLoaded', fillYearsFromBatch);
</script>
@endsection