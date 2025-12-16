@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
    <h4  >Asset Types</h4>
    <a href="{{ route('asset-types.create') }}" class="btn btn-primary mb-3">Add New</a>
</div>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Asset Type</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assetTypes as $type)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $type->name }}</td>
                <td>
                    <span class="badge bg-{{ $type->status == 'active' ? 'success' : 'secondary' }}">
                        {{ ucfirst($type->status) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('asset-types.edit', $type->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('asset-types.destroy', $type->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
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
