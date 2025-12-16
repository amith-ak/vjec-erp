@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between mb-3">
        <h4>Tax Titles</h4>
        <a href="{{ route('tax-titles.create') }}" class="btn btn-primary">Add Tax Title</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Percentage (%)</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($taxes as $tax)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $tax->title }}</td>
                <td>{{ $tax->percentage }}</td>
                <td>
                    <span class="badge bg-{{ $tax->status == 'active' ? 'success' : 'secondary' }}">
                        {{ ucfirst($tax->status) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('tax-titles.edit', $tax->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('tax-titles.destroy', $tax->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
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
