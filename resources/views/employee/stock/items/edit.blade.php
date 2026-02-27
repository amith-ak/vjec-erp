@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Edit Item</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('items.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Row 1: Name and Code -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Item Name <span class="text-danger">*</span></label>
                        <input type="text" name="itemName" class="form-control @error('itemName') is-invalid @enderror" 
                               value="{{ old('itemName', $item->item_name) }}" placeholder="Enter item name" required>
                        @error('itemName')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Item Code</label>
                        <input type="text" name="itemCode" class="form-control @error('itemCode') is-invalid @enderror" 
                               value="{{ old('itemCode', $item->item_code) }}" placeholder="Enter item code">
                        @error('itemCode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Model No. <span class="text-danger">*</span></label>
                        <input type="text" name="model_no" class="form-control @error('model_no') is-invalid @enderror" 
                               value="{{ old('model_no', $item->model_no) }}" placeholder="Enter model number" required>
                        @error('model_no')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                     <div class="col-md-6 mb-3">
                        <label class="form-label">Current Stock Count <span class="text-danger">*</span></label>
                        <input type="number" name="no_of_items" class="form-control @error('no_of_items') is-invalid @enderror" 
                               value="{{ old('no_of_items', $item->current_stock_count) }}" min="0" step="1" placeholder="Enter quantity" required>
                        @error('no_of_items')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Row 2: Asset Type and Category -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Asset Type <span class="text-danger">*</span></label>
                        <select name="asset_type_id" class="form-control select2 @error('asset_type_id') is-invalid @enderror" required>
                            <option value="">-- Select Asset Type --</option>
                            @foreach($assetTypes as $assetType)
                                <option value="{{ $assetType->id }}" {{ old('asset_type_id', $item->asset_type_id) == $assetType->id ? 'selected' : '' }}>
                                    {{ $assetType->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('asset_type_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Sub Category <span class="text-danger">*</span></label>
                        <select name="sub_category_id" class="form-control select2 @error('sub_category_id') is-invalid @enderror" required>
                            <option value="">-- Select Sub Category --</option>
                            @foreach($SubCategories as $category)
                                <option value="{{ $category->id }}" {{ old('sub_category_id', $item->sub_category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('sub_category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Row 3: Measurement Unit and Supplier -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Measurement Unit <span class="text-danger">*</span></label>
                        <select name="measurement_id" class="form-control select2 @error('measurement_id') is-invalid @enderror" required>
                            <option value="">-- Select Measurement Unit --</option>
                            @foreach($mesurements as $mesurement)
                                <option value="{{ $mesurement->id }}" {{ old('measurement_id', $item->measurement_id) == $mesurement->id ? 'selected' : '' }}>
                                    {{ $mesurement->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('measurement_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Supplier <span class="text-danger">*</span></label>
                        <select name="supplier_id" class="form-control select2 @error('supplier_id') is-invalid @enderror" required>
                            <option value="">-- Select Supplier --</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ old('supplier_id', $item->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('supplier_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Row 4: Tax and Bin -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tax <span class="text-danger">*</span></label>
                        <select name="tax_id" class="form-control select2 @error('tax_id') is-invalid @enderror" required>
                            <option value="">-- Select Tax --</option>
                            @foreach($taxes as $tax)
                                <option value="{{ $tax->id }}" {{ old('tax_id', $item->tax_id) == $tax->id ? 'selected' : '' }}>
                                    {{ $tax->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('tax_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Bin Location <span class="text-danger">*</span></label>
                        <select name="bin_id" class="form-control select2 @error('bin_id') is-invalid @enderror" required>
                            <option value="">-- Select Bin --</option>
                            @foreach($bins as $bin)
                                <option value="{{ $bin->id }}" {{ old('bin_id', $item->bin_id) == $bin->id ? 'selected' : '' }}>
                                    {{ $bin->title }} ({{ $bin->rack->title ?? 'No Rack' }})
                                </option>
                            @endforeach
                        </select>
                        @error('bin_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Row 5: Status -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('status') is-invalid @enderror" name="status" required>
                            <option value="active" {{ old('status', $item->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $item->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <!-- Row 6: Description (Full Width) -->
                <div class="row">
                    <div class="col-12 mb-3">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea name="description" id="description" 
                                  class="form-control @error('description') is-invalid @enderror" 
                                  rows="4" 
                                  placeholder="Enter detailed description of the item..."
                                  required>{{ old('description', $item->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="row mt-4">
                    <div class="col-12">
                        <hr>
                        <div class="d-flex justify-content-start gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Item
                            </button>
                            <a href="{{ route('items.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to List
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .form-label {
        font-weight: 500;
        color: #344767;
        margin-bottom: 0.5rem;
    }
    
    .text-danger {
        font-size: 1.1rem;
        line-height: 1;
    }
    
    .card {
        border: none;
        box-shadow: 0 0 20px rgba(0,0,0,0.08);
    }
    
    .card-header {
        background-color: white;
        border-bottom: 1px solid #e9ecef;
        padding: 1.5rem;
    }
    
    .card-header h5 {
        margin: 0;
        font-weight: 600;
        color: #2d3748;
    }
    
    .card-body {
        padding: 2rem;
    }
    
    .select2-container--default .select2-selection--single {
        height: 38px;
        border: 1px solid #d2d6da;
        border-radius: 0.5rem;
    }
    
    .gap-2 {
        gap: 0.75rem;
    }
</style>
@endpush