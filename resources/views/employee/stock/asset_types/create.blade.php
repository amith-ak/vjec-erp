@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <h4>Add Asset Type</h4>

    <form action="{{ route('asset-types.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="active" selected>Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('asset-types.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
