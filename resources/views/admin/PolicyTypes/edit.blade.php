@extends('layouts.admin.app') 

@section('content')
    <div class="container">
        <h2>Edit Policy Type</h2>

        <!-- Display validation errors -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('policy-types.update', $policyType->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Title Field -->
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" name="title" id="title" value="{{ old('title', $policyType->title) }}" class="form-control" required>
            </div>

            <!-- Status Field (Optional, to allow changing status here) -->
            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status" class="form-control">
                    <option value="active" {{ $policyType->status == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $policyType->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-success">Update Policy Type</button>
            <a href="{{ route('policy-types.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
