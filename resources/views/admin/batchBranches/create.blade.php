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
                        <a href="javascript:void(0);">Create</a>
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
            <h5 class="card-title mb-0">Create Batch Branch</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('batch-branches.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row col-md-12 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Academic Batch<span class="text-danger">*</span></label>
                        <select name="academic_batch_id" class="form-select" required>
                            <option value="">-- Select Academic Batch --</option>

                            @foreach($batchBranch as $academicBatch)
                            <option value="{{ $academicBatch->id }}">
                                {{ $academicBatch->title }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 ">
                        <label class="form-label">Branch<span class="text-danger">*</span></label>
                        <select name="branch_id" class="form-select" required>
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
                            value="{{old('startYear')}}">
                      
                    </div>
                    <div class="col-md-6 ">
                        <label for="endYear" class="form-label">End Year<span class="text-danger">*</span></label>
                        <input type="number" name="endYear" class="form-control @error('endYear') is-invalid @enderror"
                            value="{{ old('endYear', $batchBranch->endYear ?? '') }}">

                        @error('endYear')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <button type="submit" class="btn btn-primary me-2">SAVE </button>
                <a href="{{ route('batch-branches.index') }}" class="btn btn-secondary">Back</a>


            </form>
        </div>
    </div>
</div>
@endsection