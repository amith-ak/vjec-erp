@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <h4>Edit Tax Title</h4>

    <form action="{{ route('tax-titles.update', $taxTitle->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ $taxTitle->title }}" required>
        </div>
        <div class="mb-3">
            <label>Percentage (%)</label>
            <input type="number" step="0.01" name="percentage" class="form-control" value="{{ $taxTitle->percentage }}" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="active" {{ $taxTitle->status == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $taxTitle->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('tax-titles.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
