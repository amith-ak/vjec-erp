@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <h4>Edit Rack</h4>

    <form action="{{ route('racks.update', $rack->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ $rack->title }}" required>
        </div>
        <div class="mb-3">
            <label>Position (optional)</label>
            <input type="number" name="position" class="form-control" value="{{ $rack->position }}">
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="active" {{ $rack->status == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $rack->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('racks.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
