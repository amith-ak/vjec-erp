@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between mb-3">
        <h4>Labs</h4>
        <a href="{{ route('labs.create') }}" class="btn btn-primary">Add Lab</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Lab Name</th>
                <th>Department</th>
                <th>Building</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($labs as $lab)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $lab->labName }}</td>
                <td>{{ $lab->department->title ?? '-' }}</td>
                <td>{{ $lab->building->title ?? '-' }}</td>
                <td>
                    <span class="badge bg-{{ $lab->status == 'active' ? 'success' : 'secondary' }}">
                        {{ ucfirst($lab->status) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('labs.edit', $lab->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('labs.destroy', $lab->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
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
