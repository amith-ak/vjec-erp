@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Item Details</h5>
                <div>
                    <a href="{{ route('items.edit', $item->id) }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-edit me-2"></i>Edit Item
                    </a>
                    <a href="{{ route('items.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-2"></i>Back to List
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <!-- Status Badge -->
            <div class="mb-4">
                @if($item->status == 'active')
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-danger">Inactive</span>
                @endif
            </div>

            <!-- Item Information -->
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 200px; background-color: #f8f9fa;">Item Name</th>
                            <td>{{ $item->item_name }}</td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Item Code</th>
                            <td>{{ $item->item_code ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Model No.</th>
                            <td>{{ $item->model_no }}</td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Current Stock</th>
                            <td>
                                <span class="badge bg-info">{{ $item->current_stock_count }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Minimum Level</th>
                            <td>
                                <span class="badge bg-warning">{{ $item->minimum_level ?? 'Not Set' }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Asset Type</th>
                            <td>{{ $item->assetType->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Category</th>
                            <td>{{ $item->category->name ?? 'N/A' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 200px; background-color: #f8f9fa;">Sub Category</th>
                            <td>{{ $item->subCategory->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Measurement Unit</th>
                            <td>{{ $item->measurement->title ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Supplier</th>
                            <td>{{ $item->supplier->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Tax</th>
                            <td>{{ $item->tax->title ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Rack Location</th>
                            <td>
                                @if($item->rack)
                                    {{ $item->rack->title }}
                                @else
                                    N/A
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Bin Location</th>
                            <td>
                                @if($item->bin)
                                    {{ $item->bin->title }}
                                @else
                                    N/A
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Created At</th>
                            <td>{{ $item->created_at ? $item->created_at->format('d M Y, h:i A') : 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th style="background-color: #f8f9fa;">Last Updated</th>
                            <td>{{ $item->updated_at ? $item->updated_at->format('d M Y, h:i A') : 'N/A' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Description -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">Description</h6>
                        </div>
                        <div class="card-body">
                            <p class="mb-0">{{ $item->description ?? 'No description provided.' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="row mt-4">
                <div class="col-12">
                    <hr>
                    <div class="d-flex justify-content-start gap-2">
                        @if($item->status == 'active')
                        <form action="{{ route('items.toggle-status', $item->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-warning" onclick="return confirm('Are you sure you want to deactivate this item?')">
                                <i class="fas fa-ban me-2"></i>Deactivate Item
                            </button>
                        </form>
                        @else
                        <form action="{{ route('items.toggle-status', $item->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success" onclick="return confirm('Are you sure you want to activate this item?')">
                                <i class="fas fa-check-circle me-2"></i>Activate Item
                            </button>
                        </form>
                        @endif
                        
                        <form action="{{ route('items.destroy', $item->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this item? This action cannot be undone.')">
                                <i class="fas fa-trash me-2"></i>Delete Item
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .table th {
        font-weight: 600;
        color: #344767;
    }
    
    .table td {
        color: #2d3748;
    }
    
    .badge {
        font-size: 0.85rem;
        padding: 0.5rem 0.75rem;
    }
    
    .card-header.bg-light {
        background-color: #f8f9fa !important;
        border-bottom: 1px solid #e9ecef;
    }
    
    .card-header h6 {
        margin: 0;
        font-weight: 600;
        color: #2d3748;
    }
    
    .gap-2 {
        gap: 0.75rem;
    }
    
    .btn-sm {
        padding: 0.4rem 1rem;
    }
</style>
@endpush