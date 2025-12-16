@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <h4>Edit Measurement</h4>

    <form action="{{ route('measurements.update', $measurement->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ $measurement->title }}" required>
        </div>
        <div class="mb-3">
            <label>Code</label>
            <input type="text" name="code" class="form-control" value="{{ $measurement->code }}" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="active" {{ $measurement->status == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $measurement->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('measurements.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
