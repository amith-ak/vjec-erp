@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between mb-3">
        <h4>Measurements</h4>
        <a href="{{ route('measurements.create') }}" class="btn btn-primary">Add Measurement</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Code</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($measurements as $measurement)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $measurement->title }}</td>
                <td>{{ $measurement->code }}</td>
                <td>
                    <span class="badge bg-{{ $measurement->status == 'active' ? 'success' : 'secondary' }}">
                        {{ ucfirst($measurement->status) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('measurements.edit', $measurement->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('measurements.destroy', $measurement->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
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
