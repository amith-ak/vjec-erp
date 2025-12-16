@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <h4>Edit Asset Type</h4>

    <form action="{{ route('asset-types.update', $assetType->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ $assetType->name }}" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="active" {{ $assetType->status == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $assetType->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('asset-types.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
