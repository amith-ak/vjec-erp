@extends('layouts.employee.app')

@section('content')
<div class="container mt-4">
    <h4 class="mb-4">Assign Your Fingerprint Number</h4>

    @if (session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <form action="{{ route('employee.fingerprint.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="fingerprint_data" class="form-label">Fingerprint Number</label>
            <input type="text" class="form-control" name="fingerprint_data" id="fingerprint_data"
                   placeholder="Enter fingerprint number (e.g., 1012)"
                   value="{{ $fingerprint->fingerprint_data ?? '' }}" required>
        </div>

        <button type="submit" class="btn btn-primary">
            {{ $fingerprint ? 'Update' : 'Assign' }}
        </button>
    </form>
</div>
@endsection
