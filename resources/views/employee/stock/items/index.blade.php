@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between mb-3">
        <h4>Items Management</h4>
        <a href="{{ route('items.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add New Item
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="fas fa-filter me-2"></i>Filter Items
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('items.index') }}" id="filterForm">
                <div class="row g-3">
                    <!-- Search by Name/Code/Model -->
                    <div class="col-md-4">
                        <label class="form-label">Search</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" 
                                   name="search" 
                                   class="form-control" 
                                   placeholder="Name, Code, Model..."
                                   value="{{ request('search') }}">
                        </div>
                    </div>

                    <!-- Asset Type Filter -->
                    <div class="col-md-3">
                        <label class="form-label">Asset Type</label>
                        <select name="asset_type" class="form-select select2-filter">
                            <option value="">All Asset Types</option>
                            @foreach($assetTypes as $type)
                                <option value="{{ $type->id }}" {{ request('asset_type') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Category Filter -->
                    <div class="col-md-3">
                        <label class="form-label">Sub-Category</label>
                        <select name="Subcategory" class="form-select select2-filter">
                            <option value="">All Categories</option>
                            @foreach($SubCategories as $category)
                                <option value="{{ $category->id }}" {{ request('Subcategory') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Filter -->
                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <!-- Supplier Filter -->
                    <div class="col-md-4">
                        <label class="form-label">Supplier</label>
                        <select name="supplier" class="form-select select2-filter">
                            <option value="">All Suppliers</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ request('supplier') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filter Actions -->
                    <div class="col-12 mt-3">
                        <hr class="my-3">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter me-2"></i>Apply Filters
                            </button>
                            <a href="{{ route('items.index') }}" class="btn btn-secondary">
                                <i class="fas fa-undo me-2"></i>Reset Filters
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Active Filters -->
    @if(request()->anyFilled(['search', 'asset_type', 'Subcategory', 'status', 'min_stock', 'max_stock', 'supplier', 'date_from', 'date_to']))
    <div class="mb-3">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="text-muted">Active Filters:</span>
            @if(request('search'))
                <span class="badge bg-info text-white">Search: {{ request('search') }}</span>
            @endif
            @if(request('asset_type'))
                <span class="badge bg-info text-white">Asset Type: {{ $assetTypes->find(request('asset_type'))->name ?? '' }}</span>
            @endif
            @if(request('Subcategory'))
                <span class="badge bg-info text-white">Sub-Category: {{ $SubCategories->find(request('Subcategory'))->name ?? '' }}</span>
            @endif
            @if(request('status'))
                <span class="badge bg-info text-white">Status: {{ ucfirst(request('status')) }}</span>
            @endif
            @if(request('min_stock'))
                <span class="badge bg-info text-white">Min Stock: {{ request('min_stock') }}</span>
            @endif
            @if(request('max_stock'))
                <span class="badge bg-info text-white">Max Stock: {{ request('max_stock') }}</span>
            @endif
            @if(request('supplier'))
                <span class="badge bg-info text-white">Supplier: {{ $suppliers->find(request('supplier'))->name ?? '' }}</span>
            @endif
            @if(request('date_from'))
                <span class="badge bg-info text-white">From: {{ request('date_from') }}</span>
            @endif
            @if(request('date_to'))
                <span class="badge bg-info text-white">To: {{ request('date_to') }}</span>
            @endif
            <a href="{{ route('items.index') }}" class="text-danger">
                <i class="fas fa-times-circle"></i> Clear all
            </a>
        </div>
    </div>
    @endif

    <!-- Items Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th width="50">#</th>
                            <th>Item Name</th>
                            <th>Model No.</th>
                            <th>Item Code</th>
                            <th>Asset Type</th>
                            <th>Sub-Category</th>
                            <th class="text-center">Stock Count</th>
                            <th class="text-center">Status</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $lab)
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td>
                                <strong>{{ $lab->item_name }}</strong>
                                @if($lab->description)
                                    <br><small class="text-muted">{{ Str::limit($lab->description, 50) }}</small>
                                @endif
                            </td>
                            <td>{{ $lab->model_no ?? '-' }}</td>
                            <td>
                                {{ $lab->item_code ?? '-' }}
                            </td>
                            <td>
                                <span class="badge bg-light text-dark">{{ $lab->assetType->name ?? '-' }}</span>
                            </td>
                            <td>{{ $lab->subCategory->name ?? '-' }}</td>
                            <td class="text-center">
                                @php
                                    $stockClass = $lab->current_stock_count <= 5 ? 'danger' : ($lab->current_stock_count <= 10 ? 'warning' : 'success');
                                @endphp
                                <span class="badge bg-{{ $stockClass }} text-white">
                                    {{ $lab->current_stock_count }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-{{ $lab->status == 'active' ? 'success' : 'secondary' }} px-3 py-2">
                                    <i class="fas fa-{{ $lab->status == 'active' ? 'check-circle' : 'minus-circle' }} me-1"></i>
                                    {{ ucfirst($lab->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('items.edit', $lab->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('items.show', $lab->id) }}" class="btn btn-sm btn-info" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form action="{{ route('items.destroy', $lab->id) }}" method="POST" class="d-inline" 
                                          onsubmit="return confirm('Are you sure you want to delete this item?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No items found</h5>
                                <p class="text-muted">Try adjusting your filters or add a new item.</p>
                                <a href="{{ route('items.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Add New Item
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .table th {
        font-weight: 600;
        color: #344767;
    }
    
    .table td {
        vertical-align: middle;
    }
    
    .btn-group .btn {
        margin-right: 2px;
        border-radius: 4px !important;
    }
    
    .btn-group .btn:last-child {
        margin-right: 0;
    }
    
    .card-header {
        border-bottom: 1px solid #e9ecef;
    }
    
    .form-label {
        font-weight: 500;
        color: #344767;
        font-size: 0.85rem;
        margin-bottom: 0.25rem;
    }
    
    .input-group-text {
        border-right: none;
    }
    
    .input-group .form-control {
        border-left: none;
    }
    
    .input-group .form-control:focus {
        border-left: none;
    }
    
    .badge {
        font-weight: 500;
    }
    
    .pagination {
        margin-bottom: 0;
    }
    
    .select2-container--default .select2-selection--single {
        height: 38px;
        border: 1px solid #d2d6da;
        border-radius: 0.5rem;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px;
    }
</style>
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize Select2 for filters
        $('.select2-filter').select2({
            width: '100%',
            allowClear: true,
            placeholder: 'All',
            minimumResultsForSearch: 8
        });

        // Auto-submit filters on change (optional - uncomment if needed)
        // $('.select2-filter, select[name="status"]').on('change', function() {
        //     $('#filterForm').submit();
        // });
    });


    // Keyboard shortcut for search focus
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey && e.key === '/') {
            e.preventDefault();
            document.querySelector('input[name="search"]').focus();
        }
    });
</script>
@endpush