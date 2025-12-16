@extends('layouts.employee.app')

@section('content')
<div class="container py-4">
    <h4>My Purchase Requests</h4>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Item Name</th>
                <th>Qty</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($requests as $req)
                <tr>
                    <td>{{ $req->id }}</td>
                    <td>{{ $req->item_name }}</td>
                    <td>{{ $req->quantity }}</td>
                    <td>{{ ucfirst($req->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="d-flex gap-2 mt-3">
        <!-- New Purchase Request Button -->
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#purchaseRequestModal">
            New Purchase Request
        </button>

        <!-- Back Button -->
        <a href="{{ url('employee') }}" class="btn btn-secondary">
            ← Back
        </a>
    </div>
</div>
@endsection
