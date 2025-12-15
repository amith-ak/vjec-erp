@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8">
            <h4 class="py-3 mb-2"><span class="fw-light">Holidays /</span> Edit Holiday</h4>
        </div>
        <div class="col-md-4">
            <a class="btn btn-info" href="{{ route('holiday.index') }}" style="float:right;"> Back to List </a>
        </div>
    </div>

    <!-- Holiday Edit Form -->
    <div class="card">
        <div class="card-body">
            <form action="{{ route('holiday.update', $holiday->id) }}" method="POST">
                @csrf
                @method('PUT') <!-- Method spoofing for PUT request -->
                
                <div class="form-group">
                    <label for="title">Holiday Title</label>
                    <input type="text" class="form-control" name="title" id="title" value="{{ old('title', $holiday->title) }}" placeholder="Holiday Title" required>
                </div>

                <div class="form-group">
                    <label for="date">Holiday Date</label>
                    <input type="date" class="form-control" name="date" id="date" value="{{ old('date', $holiday->date) }}" required>
                </div>

                <div class="form-group">
                    <label for="recurring">Recurring</label>
                    <select class="form-control" name="recurring" id="recurring" required>
                        <option value="1" {{ old('recurring', $holiday->recurring) == 1 ? 'selected' : '' }}>Yes</option>
                        <option value="0" {{ old('recurring', $holiday->recurring) == 0 ? 'selected' : '' }}>No</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="type" class="form-label">Holiday Type <span class="text-danger">*</span></label>
                    <select class="form-control" id="type" name="type" required>
                        <option value="Public" {{ old('type', $holiday->type) == 'Public' ? 'selected' : '' }}>Public</option>
                        <option value="Religious" {{ old('type', $holiday->type) == 'Religious' ? 'selected' : '' }}>Religious</option>
                        <option value="Optional" {{ old('type', $holiday->type) == 'Optional' ? 'selected' : '' }}>Optional</option>
                        <option value="Restricted" {{ old('type', $holiday->type) == 'Restricted' ? 'selected' : '' }}>Restricted</option>
                    </select>
                </div>


                <!-- <div class="form-group">
                    <label for="status">Status</label>
                    <select class="form-control" name="status" id="status" required>
                        <option value="1" {{ old('status', $holiday->status) == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('status', $holiday->status) == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div> -->
                <br>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Update Holiday</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
