@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    {{-- Breadcrumb --}}
    <div class="row mb-3">
        <div class="col-md-8">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ url('admin/configurations') }}">Configurations</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('batches.index') }}">Batches</a>
                </li>
                
                <li class="breadcrumb-item">
                    <a href="{{ route('batches.index') }}">{{$batch -> title}}</a>
                </li>
                <li class="breadcrumb-item active">Update</li>
            </ol>
        </div>
    </div>

    {{-- Card --}}
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Update Batch</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('batches.update', $batch->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Degree</label>
                    <select name="degree_id" id="degree_id" class="form-select select2Basic" required>
                        <option value="">-- Select Degree --</option>
                        @foreach ($degrees as $degree)
                        <option value="{{ $degree->id }}"
                            {{ old('degree_id', $batch->scheme->degree_id) == $degree->id ? 'selected' : '' }}>
                            {{ $degree->title }}
                        </option>
                        @endforeach
                    </select>
                    @error('degree_id')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Scheme
                    </label>

                    <select name="scheme_id" id="scheme_id" class="form-select select2Basic" required>
                        <option value="{{ $batch->scheme->id }}" selected>
                            {{ $batch->scheme->title }}
                        </option>
                    </select>
                    @error('scheme_id')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Title </label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $batch->title) }}"
                        required>
                    @error('title')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="startDate" class="form-control"
                            value="{{ old('startDate', \Carbon\Carbon::parse($batch->startDate)->format('Y-m-d')) }}">
                        @error('startDate')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">End Date</label>
                        <input type="date" name="endDate" class="form-control"
                            value="{{ old('endDate', \Carbon\Carbon::parse($batch->endDate)->format('Y-m-d')) }}">
                        @error('endDate')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('batches.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>

<script>
$(document).ready(function() {

    $('#degree_id').select2({
        width: '100%'
    });
    $('#scheme_id').select2({
        width: '100%'
    });

    $(document).on('change.select2', '#degree_id', function() {

        let degreeId = $(this).val();
        let schemeSelect = $('#scheme_id');

        schemeSelect.select2('destroy');
        schemeSelect.empty().append('<option value="">-- Select Scheme --</option>');

        if (!degreeId) {
            schemeSelect.select2({
                width: '100%'
            });
            return;
        }

        $.get("{{ route('admin.get.schemes', ':degree') }}".replace(':degree', degreeId),
            function(schemes) {

                console.log('Schemes:', schemes);

                $.each(schemes, function(i, scheme) {
                    schemeSelect.append(
                        `<option value="${scheme.id}">${scheme.title}</option>`
                    );
                });

                schemeSelect.select2({
                    width: '100%'
                });
            }
        );
    });

});
</script>
@endpush