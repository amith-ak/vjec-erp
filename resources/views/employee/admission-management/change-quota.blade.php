@extends('layouts.employee.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Admission / </span> Change Quota
    </h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            {{-- Student Details --}}
            <div class="mb-4">
                <p><strong>Student Name:</strong> {{ $admission->enquiry->name ?? 'N/A' }}</p>
                <p><strong>Application ID:</strong> {{ $admission->enquiry->applicantId ?? 'N/A' }}</p>
                <p><strong>Current Quota:</strong> {{ $admission->admission_category ?? 'N/A' }}</p>
            </div>

            {{-- Change Quota Form --}}
            <form action="{{ route('employee.admission-management.change-quota.update', $admission->admission_enquiree_id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="admission_category" class="form-label">Select New Quota</label>
                    <select name="admission_category" id="admission_category" class="form-select">
                        <option value="">-- Select Category --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->title }}"
                                {{ $category->title == $admission->admission_category ? 'selected' : '' }}>
                                {{ $category->title }}
                            </option>
                        @endforeach
                    </select>
                    @error('admission_category')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Update Quota</button>
                <a href="{{ route('employee.admission-management.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
