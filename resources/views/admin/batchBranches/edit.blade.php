@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <div class="row mb-3">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-custom-icon">
                    <li class="breadcrumb-item">
                        <a href="{{ url('admin/configurations') }}">Dashboard</a>
                        <i class="breadcrumb-icon icon-base ti tabler-chevron-right align-middle icon-xs"></i>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('batch-branches.index') }}">Batch Branches</a>
                        <i class="breadcrumb-icon icon-base ti tabler-chevron-right align-middle icon-xs"></i>
                    </li>
                    <li class="breadcrumb-item active">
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
            <h5 class="card-title mb-0">Edit Batch Branch</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('batch-branches.update', $batchBranch->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row col-md-12 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Academic Batch </label>
                        <select name="academic_batch_id" class="form-select" required>
                            <option value="">-- Select Academic Batch --</option>
                            @foreach($academicBatches as $academicBatch)
                            <option value="{{ $academicBatch->id }}"
                                {{ old('academic_batch_id', $batchBranch->academic_batch_id) == $academicBatch->id ? 'selected' : '' }}>
                                {{ $academicBatch->title }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Branch --}}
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
                {{-- Division --}}
                <div class="row col-md-12 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Division </label>
                        <input type="text" name="division" class="form-control"
                            value="{{ old('division', $batchBranch->division) }}">
                    </div>
                    {{-- Sanctioned Count --}}
                    <div class="col-md-6">
                        <label class="form-label">Sanctioned Count </label>
                        <input type="number" name="sanctionedCount" class="form-control"
                            value="{{ old('sanctionedCount', $batchBranch->sanctionedCount) }}">
                    </div>
                </div>

                {{-- Start Year --}}
                <div class="row col-md-12 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Start Year</label>
                        <input type="number" name="startYear" class="form-control"
                            value="{{ old('startYear', $batchBranch->startYear) }}">
                    </div>

                    {{-- End Year --}}
                    <div class="col-md-6">
                        <label class="form-label">End Year </label>

                        <input type="number" name="endYear" class="form-control @error('endYear') is-invalid @enderror"
                            value="{{ old('endYear', $batchBranch->endYear) }}">

                        @error('endYear')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>



                <button type="submit" class="btn btn-primary me-2">UPDATE</button>
                <a href="{{ route('batch-branches.index') }}" class="btn btn-secondary">Back</a>

            </form>
        </div>
    </div>
</div>
@endsection