@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between mb-3">
        <h4>Purchase Records</h4>
        <a href="{{ route('purchases.create') }}" class="btn btn-primary">Add Purchase</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Invoice No</th>
                    <!-- <th>Supplier</th> -->
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Invoice File</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($purchases as $purchase)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $purchase->invoice_no }}</td>
                        <!-- <td>{{ $purchase->supplier->name ?? 'N/A' }}</td> -->
                        <td>{{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d-m-Y') }}</td>
                        <td>₹{{ $purchase->total_amount }}</td>
                        <td>
                            @if($purchase->invoice_file)
                                <a href="{{ asset('storage/' . $purchase->invoice_file) }}" target="_blank">View</a>
                            @else
                                No File
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('purchases.edit', $purchase->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <a href="{{ route('purchases.show', $purchase->id) }}" class="btn btn-sm btn-info">View</a>
                            <form action="{{ route('purchases.destroy', $purchase->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure to delete this purchase?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No purchases found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
