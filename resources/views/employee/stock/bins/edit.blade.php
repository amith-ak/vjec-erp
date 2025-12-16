@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <h4>Edit Bin</h4>

    <form action="{{ route('bins.update', $bin->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Rack</label>
            <select name="rack_id" class="form-control" required>
                <option value="">Select Rack</option>
                @foreach($racks as $rack)
                    <option value="{{ $rack->id }}" {{ $bin->rack_id == $rack->id ? 'selected' : '' }}>
                        {{ $rack->title }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Bin Title</label>
            <input type="text" name="title" class="form-control" value="{{ $bin->title }}" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="active" {{ $bin->status == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $bin->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('bins.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
