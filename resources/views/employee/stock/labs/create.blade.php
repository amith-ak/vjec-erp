@extends('layouts.stock.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header with Breadcrumb -->
    <div class="d-flex justify-content-between align-items-center py-3 mb-4">
        <div>
            <h4 class="fw-bold mb-0">{{ isset($lab) ? 'Edit Lab' : 'Add Lab' }}</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('labs.index') }}">Labs</a>
                    </li>
                    <li class="breadcrumb-item active">{{ isset($lab) ? 'Edit' : 'Add New' }}</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('labs.index') }}" class="btn btn-secondary">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back to List
        </a>
    </div>

    <!-- Form Card -->
    <div class="row">
        <div class="col-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ isset($lab) ? 'Edit Lab' : 'Add New Lab' }}</h5>
                </div>
                <div class="card-body">
                    <!-- Bootstrap Validation Form -->
                    <form class="needs-validation" 
                          action="{{ isset($lab) ? route('labs.update', $lab->id) : route('labs.store') }}" 
                          method="POST" 
                          novalidate>
                        @csrf
                        @if(isset($lab)) @method('PUT') @endif

                        <!-- Two Column Layout -->
                        <div class="row g-6">
                            <!-- Lab Name -->
                            <div class="col-md-6">
                                <label class="form-label" for="labName">
                                    Lab Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       name="labName" 
                                       id="labName"
                                       class="form-control @error('labName') is-invalid @enderror" 
                                       value="{{ old('labName', $lab->labName ?? '') }}" 
                                       placeholder="Enter lab name" 
                                       required />
                                
                                @error('labName')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please enter lab name.</div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="col-md-6">
                                <label class="form-label" for="status">Status</label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" 
                                        name="status">
                                    <option value="active" {{ old('status', $lab->status ?? 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $lab->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Set active to make this lab available</small>
                            </div>

                            <!-- Department -->
                            <div class="col-md-6">
                                <label class="form-label" for="department_id">
                                    Department <span class="text-danger">*</span>
                                </label>
                                <select name="department_id" 
                                        id="department_id"
                                        class="form-select select2 @error('department_id') is-invalid @enderror" 
                                        required>
                                    <option value="">-- Select Department --</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ old('department_id', $lab->department_id ?? '') == $dept->id ? 'selected' : '' }}>
                                            {{ $dept->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('department_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please select a department.</div>
                                @enderror
                            </div>

                            <!-- Building -->
                            <div class="col-md-6">
                                <label class="form-label" for="building_id">
                                    Building <span class="text-danger">*</span>
                                </label>
                                <select name="building_id" 
                                        id="building_id"
                                        class="form-select select2 @error('building_id') is-invalid @enderror" 
                                        required>
                                    <option value="">-- Select Building --</option>
                                    @foreach($buildings as $bld)
                                        <option value="{{ $bld->id }}" {{ old('building_id', $lab->building_id ?? '') == $bld->id ? 'selected' : '' }}>
                                            {{ $bld->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('building_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please select a building.</div>
                                @enderror
                            </div>

                            <!-- Description (Full Width) -->
                            <div class="col-12">
                                <label class="form-label" for="description">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" 
                                          name="description" 
                                          rows="4" 
                                          placeholder="Enter lab description">{{ old('description', $lab->description ?? '') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Optional: Add any additional details about this lab</small>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex gap-3 mt-6">
                            <button type="submit" class="btn btn-primary">
                                <i class="icon-base ti tabler-device-floppy me-1"></i> 
                                {{ isset($lab) ? 'Update Lab' : 'Save Lab' }}
                            </button>
                            <a href="{{ route('labs.index') }}" class="btn btn-outline-secondary">
                                <i class="icon-base ti tabler-x me-1"></i> 
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Simple custom styles */
    .form-label {
        font-weight: 500;
    }
    .text-danger {
        font-size: 1.1em;
    }
    .g-6 {
        --bs-gutter-x: 1.5rem;
        --bs-gutter-y: 1.5rem;
    }
    .mt-6 {
        margin-top: 1.5rem;
    }
    
    .select2-container--default .select2-selection--single {
        height: 38px;
        border: 1px solid #d2d6da;
        border-radius: 0.5rem;
    }
</style>
@endpush

@push('scripts')
<script>
(function() {
    'use strict';
    
    // Get the form
    var form = document.querySelector('.needs-validation');
    
    // Prevent submission if invalid
    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add('was-validated');
    }, false);
})();
</script>
@endpush