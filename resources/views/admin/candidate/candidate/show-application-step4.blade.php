@extends('layouts.admin.app')

@section('content')
<div class="container my-5">
    <h1 class="mb-4 text-center">Publications</h1>

    @if($publications->isNotEmpty())
        @foreach($publications as $index => $publication)
            <div class="mb-4 border p-4 rounded bg-white">
                <h4 class="mb-3">Publication #{{ $index + 1 }}</h4>
                <div class="row">
                    <!-- Title -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Title:</strong></label>
                        <input type="text" class="form-control" value="{{ $publication->title }}" readonly>
                    </div>

                    <!-- Type -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Type:</strong></label>
                        <input type="text" class="form-control" value="{{ $publication->type }}" readonly>
                    </div>

                    <!-- Indexing -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Indexing:</strong></label>
                        <input type="text" class="form-control" value="{{ $publication->indexing }}" readonly>
                    </div>

                    <!-- Scopus Link -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Scopus Link:</strong></label>
                        <input type="text" class="form-control" value="{{ $publication->scopus_link }}" readonly>
                    </div>

                    <!-- Scholar Link -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Scholar Link:</strong></label>
                        <input type="text" class="form-control" value="{{ $publication->scholar_link }}" readonly>
                    </div>

                    <!-- Year -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Year:</strong></label>
                        <input type="text" class="form-control" value="{{ $publication->year }}" readonly>
                    </div>

                    <!-- Status (Display as 'Published' or 'Draft') -->
                    <!-- <div class="col-md-6 mb-3">
                        <label class="form-label"><strong>Status:</strong></label>
                        <input type="text" class="form-control" value="{{ $publication->status ? 'Published' : 'Draft' }}" readonly>
                    </div> -->
                </div>
            </div>
        @endforeach
    @else
        <div class="alert alert-warning text-center">
            No publications found.
        </div>
    @endif

    <div class="d-flex justify-content-between mt-4">
        <!-- Previous Button -->
        <a href="{{ route('candidates.showPage3', ['id' => $candidate->id]) }}" class="btn btn-primary">← Previous</a>
        
    </div>

</div>
@endsection
