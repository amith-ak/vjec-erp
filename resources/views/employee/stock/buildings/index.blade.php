@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between mb-3">
        <h4>Buildings</h4>
        <a href="{{ route('buildings.create') }}" class="btn btn-primary">Add Building</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($buildings as $building)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $building->title }}</td>
                <td>
                    <span class="badge bg-{{ $building->status == 'active' ? 'success' : 'secondary' }}">
                        {{ ucfirst($building->status) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('buildings.edit', $building->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('buildings.destroy', $building->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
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
