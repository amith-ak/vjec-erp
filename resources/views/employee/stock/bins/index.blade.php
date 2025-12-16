@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between mb-3">
        <h4>Bins</h4>
        <a href="{{ route('bins.create') }}" class="btn btn-primary">Add Bin</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Bin</th>
                <th>Rack</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bins as $bin)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $bin->title }}</td>
                <td>{{ $bin->rack->title ?? 'N/A' }}</td>
                <td>
                    <span class="badge bg-{{ $bin->status == 'active' ? 'success' : 'secondary' }}">
                        {{ ucfirst($bin->status) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('bins.edit', $bin->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('bins.destroy', $bin->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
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
