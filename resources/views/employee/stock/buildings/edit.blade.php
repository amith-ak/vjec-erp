@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <h4>Edit Building</h4>

    <form action="{{ route('buildings.update', $building->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ $building->title }}" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="active" {{ $building->status == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $building->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('buildings.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
