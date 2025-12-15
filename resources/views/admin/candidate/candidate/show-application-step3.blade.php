@extends('layouts.admin.app')

@section('content')
<div class="container my-5">
    <h1 class="mb-4 text-center">Work Experience for {{ $candidate->name }}</h1>

    @if(!$workExperienceData->isEmpty())
        @foreach($workExperienceData as $index => $experience)
            <div class="mb-4 border p-4 rounded bg-white">
                <h4 class="mb-3">Work Experience #{{ $index + 1 }}</h4>
                <div class="row">
                    <!-- Organization -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Organization:</strong></label>
                        <input type="text" class="form-control" value="{{ $experience->organization }}" readonly>
                    </div>

                    <!-- Job Position -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Job Position:</strong></label>
                        <input type="text" class="form-control" value="{{ $experience->job_position }}" readonly>
                    </div>

                    <!-- Period From -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Period From:</strong></label>
                        <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($experience->period_from)->format('d-m-Y') }}" readonly>
                    </div>

                    <!-- Period To -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Period To:</strong></label>
                        <input type="text" class="form-control" value="{{ $experience->periodTo ? \Carbon\Carbon::parse($experience->periodTo)->format('d-m-Y') : 'Ongoing' }}" readonly>
                    </div>

                   <!--  Status -->
                    <!-- <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Status:</strong></label>
                        <input type="text" class="form-control" value="{{ ucfirst($experience->status) }}" readonly>
                    </div> -->

                    <!-- Certificate -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Certificate:</strong></label>
                        @if($experience->certificate)
                            <a href="{{ asset('storage/' . $experience->certificate) }}" target="_blank" class="btn btn-link p-0">
                                {{ basename($experience->certificate) }}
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
            No work experience records found.
        </div>
    @endif

    <div class="d-flex justify-content-between mt-4">
        <!-- Previous Button -->
        <a href="{{ route('candidates.showPage2', ['id' => $candidate->id]) }}" class="btn btn-primary">← Previous</a>
        
        <!-- Next Button -->
        <a href="{{ route('candidates.showPage4', ['id' => $candidate->id]) }}" class="btn btn-primary">Next →</a>
    </div>

</div>
@endsection
