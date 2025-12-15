@extends('layouts.admin.app')

@section('content')
<div class="container my-5">
    <h1 class="mb-4 text-center">Educational Information for {{ $candidate->name }}</h1>

    @if(!$educationalData->isEmpty())
        @foreach($educationalData as $index => $data)
            <div class="mb-4 border p-4 rounded bg-white">
                <h4 class="mb-3">Educational Record #{{ $index + 1 }}</h4>
                <div class="row">
                    <!-- Institution -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Institution:</strong></label>
                        <input type="text" class="form-control" value="{{ $data->institution }}" readonly>
                    </div>

                    <!-- University -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>University:</strong></label>
                        <input type="text" class="form-control" value="{{ $data->university }}" readonly>
                    </div>

                    <!-- Degree -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Degree:</strong></label>
                        <input type="text" class="form-control" value="{{ $data->degree ?? 'N/A' }}" readonly>
                    </div>

                    <!-- Course / Specification -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Course / Specification:</strong></label>
                        <input type="text" class="form-control" value="{{ $data->course->title ?? 'Other' }}" readonly>
                    </div>

                    <!-- Grade -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Grade:</strong></label>
                        <input type="text" class="form-control" value="{{ $data->grade ?? 'N/A' }}" readonly>
                    </div>

                    <!-- Percentage -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Percentage:</strong></label>
                        <input type="text" class="form-control" value="{{ $data->percentage ?? 'N/A' }}" readonly>
                    </div>

                    <!-- Start Date -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Start Date:</strong></label>
                        <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($data->start_date)->format('d-m-Y') }}" readonly>
                    </div>

                    <!-- Completion Date -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Completion Date:</strong></label>
                        <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($data->complete_date)->format('d-m-Y') }}" readonly>
                    </div>

                    <!-- Certificate -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Certificate:</strong></label>
                        @if($data->certificate)
                            <a href="{{ asset('storage/' . $data->certificate) }}" target="_blank" class="btn btn-link p-0">
                                {{ basename($data->certificate) }}
                            </a>
                        @else
                            <input type="text" class="form-control text-muted" value="Not uploaded" readonly>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="alert alert-warning text-center">
            No educational records found.
        </div>
    @endif

    <div class="d-flex justify-content-between mt-4">
        <!-- Previous Button -->
        <a href="{{ route('candidates.showPage1', ['id' => $candidate->id]) }}" class="btn btn-primary">← Previous</a>
        
        <!-- Next Button -->
        <a href="{{ route('candidates.showPage3', ['id' => $candidate->id]) }}" class="btn btn-primary">Next →</a>
    </div>


</div>
@endsection
