@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <h4>Add Tax Title</h4>

    <form action="{{ route('tax-titles.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Percentage (%)</label>
            <input type="number" step="0.01" name="percentage" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="active" selected>Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('tax-titles.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
