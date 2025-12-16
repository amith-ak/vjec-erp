@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <div class="card p-4">
        <h4 class="mb-4">Edit Purchase Record</h4>

        <form action="{{ route('purchases.update', $purchase->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Invoice No</label>
                    <input type="text" name="invoice_no" class="form-control" value="{{ old('invoice_no', $purchase->invoice_no) }}" required>
                </div>

                <div class="col-md-4">
                    <label>Supplier</label>
                    <select name="supplier_id" class="form-control" required>
                        <option value="">-- Select Supplier --</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ $supplier->id == $purchase->supplier_id ? 'selected' : '' }}>
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label>Purchase Date</label>
                    <input type="date" name="purchase_date" class="form-control" value="{{ old('purchase_date', $purchase->purchase_date) }}" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Amount</label>
                    <input type="number" name="total_amount" class="form-control" value="{{ old('total_amount', $purchase->total_amount) }}" required>
                </div>

                <div class="col-md-4">
                    <label>Upload Invoice (Optional)</label>
                    <input type="file" name="invoice_file" class="form-control">
                    @if($purchase->invoice_file)
                        <a href="{{ asset('storage/invoices/' . $purchase->invoice_file) }}" target="_blank" class="btn btn-link mt-1">View Current Invoice</a>
                    @endif
                </div>
            </div>

            <h5 class="mt-4">Items in this Purchase</h5>
                @foreach($purchase->purchaseItems as $index => $purchaseItem)
                    <div class="row mb-3 border rounded p-2">
                        <input type="hidden" name="items[{{ $index }}][item_id]" value="{{ $purchaseItem->item_id }}">

                        <div class="col-md-4">
                            <label>Item Name</label>
                            <input type="text" class="form-control" value="{{ $purchaseItem->item->item_name }}" disabled>
                        </div>

                        <div class="col-md-4">
                            <label>Quantity</label>
                            <input type="number" name="items[{{ $index }}][quantity]" class="form-control" value="{{ $purchaseItem->quantity }}" required>
                        </div>

                        <div class="col-md-4">
                            <label>Rate</label>
                            <input type="number" name="items[{{ $index }}][rate]" class="form-control" value="{{ $purchaseItem->rate }}" required>
                        </div>
                    </div>
                @endforeach


            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Update Purchase</button>
                <a href="{{ route('purchases.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
