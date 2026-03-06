@extends('layouts.stock.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header with Breadcrumb -->
    <div class="d-flex justify-content-between align-items-center py-3 mb-4">
        <div>
            <h4 class="fw-bold mb-0">{{ isset($supplier) ? 'Edit Supplier' : 'Add Supplier' }}</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('suppliers.index') }}">Suppliers</a>
                    </li>
                    <li class="breadcrumb-item active">{{ isset($supplier) ? 'Edit' : 'Add New' }}</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back to List
        </a>
    </div>

    <!-- Form Card -->
    <div class="row">
        <div class="col-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ isset($supplier) ? 'Edit Supplier' : 'Add New Supplier' }}</h5>
                </div>
                <div class="card-body">
                    <!-- Bootstrap Validation Form -->
                    <form class="needs-validation" 
                          action="{{ isset($supplier) ? route('suppliers.update', $supplier->id) : route('suppliers.store') }}" 
                          method="POST" 
                          novalidate>
                        @csrf
                        @if(isset($supplier)) @method('PUT') @endif

                        <!-- Two Column Layout -->
                        <div class="row g-6">
                            <!-- Name -->
                            <div class="col-md-6">
                                <label class="form-label" for="name">
                                    Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       name="name" 
                                       id="name"
                                       class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name', $supplier->name ?? '') }}" 
                                       placeholder="Enter supplier name" 
                                       required />
                                
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please enter supplier name.</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label class="form-label" for="email">Email</label>
                                <input type="email" 
                                       name="email" 
                                       id="email"
                                       class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email', $supplier->email ?? '') }}" 
                                       placeholder="Enter email address" />
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Optional: Enter a valid email address</small>
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6">
                                <label class="form-label" for="phone">Phone</label>
                                <input type="text" 
                                       name="phone" 
                                       id="phone"
                                       class="form-control @error('phone') is-invalid @enderror" 
                                       value="{{ old('phone', $supplier->phone ?? '') }}" 
                                       placeholder="Enter phone number" />
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Optional: Enter contact phone number</small>
                            </div>

                            <!-- Tax ID -->
                            <div class="col-md-6">
                                <label class="form-label" for="tax_id">Tax ID</label>
                                <input type="text" 
                                       name="tax_id" 
                                       id="tax_id"
                                       class="form-control @error('tax_id') is-invalid @enderror" 
                                       value="{{ old('tax_id', $supplier->tax_id ?? '') }}" 
                                       placeholder="Enter tax ID" />
                                @error('tax_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Optional: Enter tax identification number</small>
                            </div>

                            <!-- Website -->
                            <div class="col-md-6">
                                <label class="form-label" for="website">Website</label>
                                <input type="url" 
                                       name="website" 
                                       id="website"
                                       class="form-control @error('website') is-invalid @enderror" 
                                       value="{{ old('website', $supplier->website ?? '') }}" 
                                       placeholder="https://example.com" />
                                @error('website')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Optional: Enter website URL</small>
                            </div>

                            <!-- Status -->
                            <div class="col-md-6">
                                <label class="form-label" for="status">Status</label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" 
                                        name="status">
                                    <option value="active" {{ old('status', $supplier->status ?? 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $supplier->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Set active to make this supplier available</small>
                            </div>

                            <!-- Address (Full Width) -->
                            <div class="col-12">
                                <label class="form-label" for="address">Address</label>
                                <textarea class="form-control @error('address') is-invalid @enderror" 
                                          id="address" 
                                          name="address" 
                                          rows="3" 
                                          placeholder="Enter supplier address">{{ old('address', $supplier->address ?? '') }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Optional: Enter physical address</small>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex gap-3 mt-6">
                            <button type="submit" class="btn btn-primary">
                                <i class="icon-base ti tabler-device-floppy me-1"></i> 
                                {{ isset($supplier) ? 'Update Supplier' : 'Save Supplier' }}
                            </button>
                            <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary">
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