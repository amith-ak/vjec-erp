@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-3">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ url('admin/configurations') }}">
                            <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
                    </li>

                    <li class="breadcrumb-item">
                        <a href="{{ route('batches.index') }}">Batches</a>
                    </li>

                    <li class="breadcrumb-item active" aria-current="page">
                        Edit
                    </li>
                </ol>
            </nav>
        </div>
        <div class="col-md-4 text-end">
            <a class="btn btn-info mb-2" href="{{ url('admin/configurations') }}">
                Configurations
            </a>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Edit Batch</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('batches.update', $batch->id) }}" method="POST" class="pt-0">
                @csrf
                @method('PUT')

                @if ($errors->any())
                <div class="alert alert-warning">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                {{-- Degree --}}
                <div class="mb-3"> <label class="form-label"> Degree <span class="text-danger">*</span> </label>
                    <select name="degree_id" id="degree_id" class="form-select select2Basic" required>
                        <option value="">-- Select Degree --</option>
                        @foreach($degrees as $degree)
                        <option value="{{ $degree->id }}"
                            {{ old('degree_id', $batch->scheme->degree_id) == $degree->id ? 'selected' : '' }}>
                            {{ $degree->title }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Scheme --}}
                <div class="mb-3">
                    <label class="form-label">
                        Scheme <span class="text-danger">*</span>
                    </label>
                    <select name="scheme_id" id="scheme_id" class="form-select select2Basic" required>
                        <option value="">-- Select Scheme --</option>
                    </select>
                </div>

                {{-- Title --}}
                <div class="mb-3">
                    <label class="form-label">
                        Title <span class="text-danger">*</span>
                    </label>

                    <input type="text" class="form-control" name="title" value="{{ old('title', $batch->title) }}"
                        required>
                </div>
                {{-- Dates --}}
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label">
                            Start Date <span class="text-danger">*</span>
                        </label>

                        <input type="date" class="form-control" name="startDate"
                            value="{{ old('startDate', \Carbon\Carbon::parse($batch->startDate)->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            End Date <span class="text-danger">*</span>
                        </label>

                        <input type="date" class="form-control" name="endDate"
                            value="{{ old('endDate', \Carbon\Carbon::parse($batch->endDate)->format('Y-m-d')) }}">
                    </div>
                </div>

                {{-- Actions --}}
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
$(document).ready(function () {

    // Init Degree select2 ONCE
    $('#degree_id').select2({ width: '100%' });

    const oldDegreeId = "{{ old('degree_id', optional($batch->scheme)->degree_id) }}";
    const oldSchemeId = "{{ old('scheme_id', $batch->scheme_id) }}";

    // Load schemes on page load
    if (oldDegreeId) {
        loadSchemes(oldDegreeId, oldSchemeId);
    }

    // Degree change
    $('#degree_id').on('change', function () {
        loadSchemes($(this).val(), null);
    });

    function loadSchemes(degreeId, selectedSchemeId) {

        const schemeSelect = $('#scheme_id');

        // 🔥 DESTROY select2 before modifying options
        if (schemeSelect.hasClass("select2-hidden-accessible")) {
            schemeSelect.select2('destroy');
        }

        schemeSelect.empty().append('<option value="">-- Select Scheme --</option>');

        if (!degreeId) {
            schemeSelect.select2({ width: '100%' });
            return;
        }

        $.ajax({
            url: "{{ route('admin.get.schemes', ':id') }}".replace(':id', degreeId),
            type: 'GET',
            success: function (data) {

                $.each(data, function (i, scheme) {
                    schemeSelect.append(
                        $('<option>', {
                            value: scheme.id,
                            text: scheme.title
                        })
                    );
                });

                // Re-init select2 AFTER options exist
                schemeSelect.select2({ width: '100%' });

                // Set old scheme
                if (selectedSchemeId) {
                    schemeSelect.val(selectedSchemeId).trigger('change');
                }
            },
            error: function () {
                schemeSelect.append('<option value="">No schemes found</option>');
                schemeSelect.select2({ width: '100%' });
            }
        });
    }
});
</script>
@endpush