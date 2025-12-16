@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <h4>Add New Purchase</h4>

    <form action="{{ route('purchases.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row mb-4">
            <div class="col-md-4">
                <label class="form-label">Invoice No</label>
                <input type="text" name="invoice_no" class="form-control" required>
            </div>

            <!-- <div class="col-md-4">
                <label class="form-label">Supplier</label>
                <select name="supplier_id" class="form-select" required>
                    <option value="">-- Select Supplier --</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div> -->

            <div class="col-md-4">
                <label class="form-label">Purchase Date</label>
                <input type="date" name="purchase_date" class="form-control" required>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <label class="form-label">Total Amount</label>
                <input type="number" name="total_amount" class="form-control" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Invoice File</label>
                <input type="file" name="invoice_file" class="form-control" accept=".pdf,.jpg,.png">
            </div>
        </div>

        <h5 class="mt-4">Select Items</h5>

        <div class="row mb-4">
            
                <div id="items-wrapper">
                    <div class="row item-row mb-2">
                        <div class="col-md-5">
                            <label>Item</label>
                            <select name="items[0][item_id]" class="form-select" required>
                                <option value="">Select Item</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}">{{ $item->item_name }} ({{ $item->item_code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Quantity</label>
                            <input type="number" name="items[0][quantity]" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label>Rate</label>
                            <input type="number" name="items[0][rate]" class="form-control" required>
                        </div>
                       
                    </div>
                </div>

            
            </div>
        </div>

        <div class="text-end">
            <button type="submit" class="btn btn-primary">Save Purchase</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    let itemIndex = 1;

    $('#add-item').on('click', function () {
        const newRow = `
            <div class="row item-row mb-2">
                <div class="col-md-5">
                    <select name="items[${itemIndex}][item_id]" class="form-select" required>
                        <option value="">Select Item</option>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}">{{ $item->item_name }} ({{ $item->item_code }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number" name="items[${itemIndex}][quantity]" class="form-control" required placeholder="Quantity">
                </div>
                <div class="col-md-3">
                    <input type="number" name="items[${itemIndex}][rate]" class="form-control" required placeholder="Rate">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-danger btn-sm remove-item">&times;</button>
                </div>
            </div>`;
        $('#items-wrapper').append(newRow);
        itemIndex++;
    });

    $(document).on('click', '.remove-item', function () {
        $(this).closest('.item-row').remove();
    });
</script>
@endpush

