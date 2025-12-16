@extends('layouts.employee.app')

@section('content')
<div class="container mt-4">
    <h4>Assign Fingerprint Number</h4>

    @if (session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <form action="{{ route('employee.fingerprint.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="fingerprint_number" class="form-label">Fingerprint Number</label>
            <input type="number" class="form-control" id="fingerprint_number" name="fingerprint_number"
                   value="{{ old('fingerprint_number', $fingerprint->fingerprint_number ?? '') }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Assign</button>
    </form>
</div>
@endsection
