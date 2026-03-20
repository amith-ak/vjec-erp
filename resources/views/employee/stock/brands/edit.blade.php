@extends('layouts.stock.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header with Breadcrumb -->
    <div class="d-flex justify-content-between align-items-center py-3 mb-4">
        <div>
            <h4 class="fw-bold mb-0">Edit Brand</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('brands.index') }}">Brands</a>
                    </li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('brands.index') }}" class="btn btn-secondary">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back to List
        </a>
    </div>

    <!-- Form Card -->
    <div class="row">
        <div class="col-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Edit Brand</h5>
                </div>
                <div class="card-body">
                    <!-- Bootstrap Validation Form -->
                    <form class="needs-validation" action="{{ route('brands.update', $brand->id) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- Two Column Layout -->
                        <div class="row g-6">
                            <!-- Brand Name -->
                            <div class="col-md-6">
                                <label class="form-label" for="name">
                                    Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       placeholder="Enter brand name" 
                                       value="{{ old('name', $brand->name) }}"
                                       required />
                                
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please enter brand name.</div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="col-md-6">
                                <label class="form-label" for="status">Status</label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" 
                                        name="status">
                                    <option value="active" {{ old('status', $brand->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $brand->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Set active to make this brand available</small>
                            </div>

                            <!-- Description (Full Width) -->
                            <div class="col-12">
                                <label class="form-label" for="description">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" 
                                          name="description" 
                                          placeholder="Enter brand description" 
                                          rows="3">{{ old('description', $brand->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Optional: Provide additional details about the brand</small>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex gap-3 mt-6">
                            <button type="submit" class="btn btn-primary">
                                <i class="icon-base ti tabler-device-floppy me-1"></i> 
                                Update Brand
                            </button>
                            <a href="{{ route('brands.index') }}" class="btn btn-outline-secondary">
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