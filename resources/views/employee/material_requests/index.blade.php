@extends('layouts.employee.app')

@section('content')
<div class="container py-4">
    <h4>My Material Requests</h4>
    <a href="{{ route('material-requests.create') }}" class="btn btn-primary mb-3">New Request</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th><th>Request Type</th><th>Item</th><th>Qty</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($requests as $req)
                <tr>
                    <td>{{ $req->id }}</td>
                    <td>{{ $req->requestType->name }}</td>
                    <td>{{ $req->item_id ?? '-' }}</td>
                    <td>{{ $req->quantity }}</td>
                    <td>{{ ucfirst($req->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
