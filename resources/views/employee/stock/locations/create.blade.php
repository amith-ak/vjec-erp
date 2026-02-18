@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <h4>{{ isset($location) ? 'Edit' : 'Add' }} Location</h4>

    <form action="{{ isset($location) ? route('locations.update', $location->id) : route('locations.store') }}" method="POST">
        @csrf
        @if(isset($location)) @method('PUT') @endif

        <div class="mb-3">
            <label>Name (Room/Floor)</label>
            <input type="text" name="name" class="form-control" value="{{ $location->name ?? old('name') }}" required>
        </div>

        <div class="mb-3">
            <label>Department</label>
            <select name="department_id" class="form-select select2" required>
                <option value="">-- Select --</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ (isset($location) && $location->department_id == $dept->id) ? 'selected' : '' }}>
                        {{ $dept->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Building</label>
            <select name="building_id" class="form-select select2" required>
                <option value="">-- Select --</option>
                @foreach($buildings as $bld)
                    <option value="{{ $bld->id }}" {{ (isset($location) && $location->building_id == $bld->id) ? 'selected' : '' }}>
                        {{ $bld->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="active" {{ (isset($location) && $location->status == 'active') ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ (isset($location) && $location->status == 'inactive') ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <button class="btn btn-primary">{{ isset($location) ? 'Update' : 'Save' }}</button>
        <a href="{{ route('locations.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
