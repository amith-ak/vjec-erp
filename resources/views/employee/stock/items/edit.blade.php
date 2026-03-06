@extends('layouts.stock.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header with Breadcrumb -->
    <div class="d-flex justify-content-between align-items-center py-3 mb-4">
        <div>
            <h4 class="fw-bold mb-0">Edit Item</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('items.index') }}">Items</a>
                    </li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('items.index') }}" class="btn btn-secondary">
            <i class="icon-base ti tabler-arrow-left me-1"></i> Back to List
        </a>
    </div>

    <!-- Form Card -->
    <div class="row">
        <div class="col-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Edit Item</h5>
                </div>
                <div class="card-body">
                    <!-- Bootstrap Validation Form -->
                    <form class="needs-validation" action="{{ route('items.update', $item->id) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- Row 1: Name and Code -->
                        <div class="row g-6">
                            <div class="col-md-6">
                                <label class="form-label" for="itemName">
                                    Item Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       name="itemName" 
                                       id="itemName"
                                       class="form-control @error('itemName') is-invalid @enderror" 
                                       value="{{ old('itemName', $item->item_name) }}" 
                                       placeholder="Enter item name" 
                                       required />
                                @error('itemName')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please enter item name.</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="itemCode">Item Code</label>
                                <input type="text" 
                                       name="itemCode" 
                                       id="itemCode"
                                       class="form-control @error('itemCode') is-invalid @enderror" 
                                       value="{{ old('itemCode', $item->item_code) }}" 
                                       placeholder="Enter item code" />
                                @error('itemCode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Optional: Enter a unique item code</small>
                            </div>
                        </div>

                        <!-- Row 2: Model No and Current Stock Count -->
                        <div class="row g-6 mt-3">
                            <div class="col-md-6">
                                <label class="form-label" for="model_no">
                                    Model No. <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       name="model_no" 
                                       id="model_no"
                                       class="form-control @error('model_no') is-invalid @enderror" 
                                       value="{{ old('model_no', $item->model_no) }}" 
                                       placeholder="Enter model number" 
                                       required />
                                @error('model_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please enter model number.</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="no_of_items">
                                    Current Stock Count <span class="text-danger">*</span>
                                </label>
                                <input type="number" 
                                       name="no_of_items" 
                                       id="no_of_items"
                                       class="form-control @error('no_of_items') is-invalid @enderror" 
                                       value="{{ old('no_of_items', $item->current_stock_count) }}" 
                                       min="0" 
                                       step="1" 
                                       placeholder="Enter quantity" 
                                       required />
                                @error('no_of_items')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please enter current stock count.</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Row 3: Asset Type and Category -->
                        <div class="row g-6 mt-3">
                            <div class="col-md-6">
                                <label class="form-label" for="asset_type_id">
                                    Asset Type <span class="text-danger">*</span>
                                </label>
                                <select name="asset_type_id" 
                                        id="asset_type_id"
                                        class="form-select select2 @error('asset_type_id') is-invalid @enderror" 
                                        required>
                                    <option value="">-- Select Asset Type --</option>
                                    @foreach($assetTypes as $assetType)
                                        <option value="{{ $assetType->id }}" {{ old('asset_type_id', $item->asset_type_id) == $assetType->id ? 'selected' : '' }}>
                                            {{ $assetType->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('asset_type_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please select an asset type.</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="sub_category_id">
                                    Category <span class="text-danger">*</span>
                                </label>
                                <select name="sub_category_id" 
                                        id="sub_category_id"
                                        class="form-select select2 @error('sub_category_id') is-invalid @enderror" 
                                        required>
                                    <option value="">-- Select Category --</option>
                                    @foreach($SubCategories as $category)
                                        <option value="{{ $category->id }}" {{ old('sub_category_id', $item->sub_category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('sub_category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please select a category.</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Row 4: Measurement Unit and Supplier -->
                        <div class="row g-6 mt-3">
                            <div class="col-md-6">
                                <label class="form-label" for="measurement_id">
                                    Measurement Unit <span class="text-danger">*</span>
                                </label>
                                <select name="measurement_id" 
                                        id="measurement_id"
                                        class="form-select select2 @error('measurement_id') is-invalid @enderror" 
                                        required>
                                    <option value="">-- Select Measurement Unit --</option>
                                    @foreach($mesurements as $mesurement)
                                        <option value="{{ $mesurement->id }}" {{ old('measurement_id', $item->measurement_id) == $mesurement->id ? 'selected' : '' }}>
                                            {{ $mesurement->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('measurement_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please select a measurement unit.</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="supplier_id">
                                    Supplier <span class="text-danger">*</span>
                                </label>
                                <select name="supplier_id" 
                                        id="supplier_id"
                                        class="form-select select2 @error('supplier_id') is-invalid @enderror" 
                                        required>
                                    <option value="">-- Select Supplier --</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" {{ old('supplier_id', $item->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('supplier_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please select a supplier.</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Row 5: Tax and Bin -->
                        <div class="row g-6 mt-3">
                            <div class="col-md-6">
                                <label class="form-label" for="tax_id">
                                    Tax <span class="text-danger">*</span>
                                </label>
                                <select name="tax_id" 
                                        id="tax_id"
                                        class="form-select select2 @error('tax_id') is-invalid @enderror" 
                                        required>
                                    <option value="">-- Select Tax --</option>
                                    @foreach($taxes as $tax)
                                        <option value="{{ $tax->id }}" {{ old('tax_id', $item->tax_id) == $tax->id ? 'selected' : '' }}>
                                            {{ $tax->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('tax_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please select a tax.</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="bin_id">
                                    Bin Location <span class="text-danger">*</span>
                                </label>
                                <select name="bin_id" 
                                        id="bin_id"
                                        class="form-select select2 @error('bin_id') is-invalid @enderror" 
                                        required>
                                    <option value="">-- Select Bin --</option>
                                    @foreach($bins as $bin)
                                        <option value="{{ $bin->id }}" {{ old('bin_id', $item->bin_id) == $bin->id ? 'selected' : '' }}>
                                            {{ $bin->title }} ({{ $bin->rack->title ?? 'No Rack' }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('bin_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please select a bin location.</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Row 6: Status and Brand -->
                        <div class="row g-6 mt-3">
                            <div class="col-md-6">
                                <label class="form-label" for="status">
                                    Status <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status"
                                        name="status" 
                                        required>
                                    <option value="active" {{ old('status', $item->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $item->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please select a status.</div>
                                @enderror
                                <small class="text-muted">Set active to make this item available</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="brand_id">Brand</label>
                                <select name="brand_id" 
                                        id="brand_id"
                                        class="form-select select2 @error('brand_id') is-invalid @enderror">
                                    <option value="">-- Select Brand --</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" {{ old('brand_id', $item->brand_id) == $brand->id ? 'selected' : '' }}>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('brand_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Optional: Select a brand</small>
                            </div>
                        </div>

                        <!-- Row 7: Description (Full Width) -->
                        <div class="row g-6 mt-3">
                            <div class="col-12">
                                <label for="description" class="form-label">
                                    Description <span class="text-danger">*</span>
                                </label>
                                <textarea name="description" 
                                          id="description" 
                                          class="form-control @error('description') is-invalid @enderror" 
                                          rows="4" 
                                          placeholder="Enter detailed description of the item..."
                                          required>{{ old('description', $item->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="valid-feedback">Looks good!</div>
                                    <div class="invalid-feedback">Please enter a description.</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex gap-3 mt-6">
                            <button type="submit" class="btn btn-primary">
                                <i class="icon-base ti tabler-device-floppy me-1"></i> 
                                Update Item
                            </button>
                            <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">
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
    
    .card {
        border: none;
        box-shadow: 0 0 20px rgba(0,0,0,0.08);
    }
    
    .card-header {
        background-color: white;
        border-bottom: 1px solid #e9ecef;
    }
    
    .card-header h5 {
        margin: 0;
        font-weight: 600;
        color: #2d3748;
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