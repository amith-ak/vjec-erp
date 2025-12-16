@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">

        {{-- LEFT SIDE: Assigned Items --}}
        <div class="col-md-6">
            <h5>Purchased Items</h5>
            <ul class="list-group">
                @forelse($purchase->items as $item)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        {{ $item->item_name }}
                        <form action="{{ route('purchases.items.remove', [$purchase->id, $item->id]) }}" method="POST" onsubmit="return confirm('Remove this item?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">❌</button>
                        </form>
                    </li>
                @empty
                    <li class="list-group-item">No items assigned yet.</li>
                @endforelse
            </ul>
        </div>

        {{-- RIGHT SIDE: Assign New Item --}}
        <div class="col-md-6">
            <h5>Assign New Item</h5>
            <form action="{{ route('purchases.items.assign', $purchase->id) }}" method="POST">
                @csrf
                <div class="mb-3 d-flex align-items-center">
                    <select name="item_id" class="form-select me-2" required id="itemDropdown">
                        <option value="">-- Select Item --</option>
                        @foreach($availableItems as $item)
                            <option value="{{ $item->id }}">{{ $item->item_name }} ({{ $item->item_code }})</option>
                        @endforeach
                    </select>
                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addItemModal">➕</button>
                </div>
                <div class="mb-3">
                    <label>Quantity</label>
                    <input type="number" name="quantity" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Rate</label>
                    <input type="number" name="rate" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success">Assign Item</button>
            </form>
        </div>
    </div>
</div>

{{-- MODAL: Add New Item --}}
<div class="modal fade" id="addItemModal" tabindex="-1" aria-labelledby="addItemModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form action="{{ route('items.store.ajax') }}" method="POST" id="addItemForm">
        @csrf
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row">
                <div class="col-md-6 mb-3">
                    <label>Item Name</label>
                    <input type="text" name="item_name" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Item Code</label>
                    <input type="text" name="item_code" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Asset Type</label>
                    <select name="asset_type_id" class="form-select" required>
                        @foreach($assetTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Category</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Subcategory</label>
                    <select name="sub_category_id" class="form-select" required>
                        @foreach($subcategories as $sub)
                            <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Measurement</label>
                    <select name="measurement_id" class="form-select" required>
                        @foreach($measurements as $meas)
                            <option value="{{ $meas->id }}">{{ $meas->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Tax Title</label>
                    <select name="tax_id" class="form-select">
                        <option value="">None</option>
                        @foreach($taxes as $tax)
                            <option value="{{ $tax->id }}">{{ $tax->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Supplier</label>
                    <select name="supplier_id" class="form-select">
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Minimum Level</label>
                    <input type="number" name="minimum_level" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Current Stock Count</label>
                    <input type="number" name="current_stock_count" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Rack</label>
                    <select name="rack_id" class="form-select">
                        <option value="">None</option>
                        @foreach($racks as $rack)
                            <option value="{{ $rack->id }}">{{ $rack->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Model No</label>
                    <input type="text" name="model_no" class="form-control">
                </div>
                <div class="col-md-12 mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-success" type="submit">Save Item</button>
            </div>
        </div>
    </form>
  </div>
</div>
@endsection
@push('scripts')
<script>
$(document).ready(function () {
    console.log('AJAX Script Loaded'); // Debug

    $('#addItemForm').on('submit', function (e) {
        e.preventDefault();

        let form = $(this);
        let formData = form.serialize();

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                console.log('Item created:', response);

                $('#addItemModal').modal('hide');

                let newOption = new Option(response.item_name + ' (' + (response.item_code ?? 'No Code') + ')', response.id, true, true);
                $('#itemDropdown').append(newOption).trigger('change');

                Swal.fire({
                    icon: 'success',
                    title: 'Item Added',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 1500
                });
            },
            error: function (xhr) {
                alert('Failed to create item');
                console.error(xhr.responseText);
            }
        });
    });
});
</script>
@endpush
