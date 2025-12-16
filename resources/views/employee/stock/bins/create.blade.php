@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <h4>Add New</h4>

    <form action="{{ route('bins.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Rack</label>
            <select name="rack_id" class="form-control" required>
                <option value="">Select Rack</option>
                @foreach($racks as $rack)
                    <option value="{{ $rack->id }}">{{ $rack->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Bin Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="active" selected>Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('bins.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
