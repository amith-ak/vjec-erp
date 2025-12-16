@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between mb-3">
        <h4>Racks</h4>
        <a href="{{ route('racks.create') }}" class="btn btn-primary">Add Rack</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Position</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($racks as $rack)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $rack->title }}</td>
                <td>{{ $rack->position }}</td>
                <td>
                    <span class="badge bg-{{ $rack->status == 'active' ? 'success' : 'secondary' }}">
                        {{ ucfirst($rack->status) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('racks.edit', $rack->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('racks.destroy', $rack->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
