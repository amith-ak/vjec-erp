@extends('layouts.admin.app') 

@section('content') 
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Configuration /</span> Holidays / Create</h4>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Create Holiday</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('holiday.store') }}" method="POST">
                @csrf
                @if ($errors->any())
                    <div class="alert alert-warning" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row">
                    <!-- Title -->
                    <div class="col-md-6 mb-3">
                        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
                    </div>

                   
                    <div class="col-md-6 mb-3">
                        <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="end_date" class="form-label">End Date <span class="text-danger"></span></label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="{{ old('end_date') }}" >
                    </div>

                   
                    <div class="col-md-6 mb-3">
                        <label for="recurring" class="form-label">Recurring <span class="text-danger">*</span></label>
                        <select class="form-control" id="recurring" name="recurring" required>
                            <option value="1" {{ old('recurring') == '1' ? 'selected' : '' }}>Yes</option>
                            <option value="0" {{ old('recurring') == '0' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>

                    <!-- Type -->
                    <div class="col-md-6 mb-3">
                        <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                        <select class="form-control" id="type" name="type" required>
                            <option value="Public" {{ old('type') == 'Public' ? 'selected' : '' }}>Public</option>
                            <option value="Religious" {{ old('type') == 'Religious' ? 'selected' : '' }}>Religious</option>
                            <option value="Optional" {{ old('type') == 'Optional' ? 'selected' : '' }}>Optional</option>
                            <option value="Restricted" {{ old('type') == 'Restricted' ? 'selected' : '' }}>Restricted</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">SAVE</button>
            </form>
        </div>
    </div>
</div>
@endsection
