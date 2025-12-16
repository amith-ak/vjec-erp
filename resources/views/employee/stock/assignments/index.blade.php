@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between mb-3">
        <h4>Item Assignments</h4>
        <a href="{{ route('assignments.create') }}" class="btn btn-primary">Assign New Item</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Category</th>
                <th>Item Name</th>
                <th>Assigned To (Department)</th>
                <th>Location</th>
                <th>Quantity Assigned</th>
                <th>Assigned At</th>
                <!-- <th>Actions</th> -->
            </tr>
        </thead>
        <tbody>
            @foreach($assignments as $assignment)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $assignment->category->name ?? '-' }}</td>
                <td>{{ $assignment->purchase->item_name ?? '-' }}</td>
                <td>{{ $assignment->department->title ?? '-' }}</td>
                <td>{{ $assignment->location->name ?? '-' }}</td>
                <td>{{ $assignment->quantity }}</td>
                <td>{{ \Carbon\Carbon::parse($assignment->created_at)->format('d-m-Y') }}</td>
                <!-- <td>
                    <a href="{{ route('assignments.edit', $assignment->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('assignments.destroy', $assignment->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure to delete this assignment?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td> -->
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
