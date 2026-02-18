@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <h4>{{ isset($lab) ? 'Edit' : 'Add' }} Lab</h4>

    <form action="{{ isset($lab) ? route('labs.update', $lab->id) : route('labs.store') }}" method="POST">
        @csrf
        @if(isset($lab)) @method('PUT') @endif

        <div class="mb-3">
            <label>Lab Name</label>
            <input type="text" name="labName" class="form-control" value="{{ $lab->labName ?? old('labName') }}" required>
        </div>

        <div class="mb-3">
            <label>Department</label>
            <select name="department_id" class="form-select select2" required>
                <option value="">-- Select --</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ (isset($lab) && $lab->department_id == $dept->id) ? 'selected' : '' }}>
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
                    <option value="{{ $bld->id }}" {{ (isset($lab) && $lab->building_id == $bld->id) ? 'selected' : '' }}>
                        {{ $bld->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ $lab->description ?? '' }}</textarea>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="active" {{ (isset($lab) && $lab->status == 'active') ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ (isset($lab) && $lab->status == 'inactive') ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <button class="btn btn-primary">{{ isset($lab) ? 'Update' : 'Save' }}</button>
        <a href="{{ route('labs.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
