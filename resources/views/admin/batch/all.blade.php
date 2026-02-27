@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                {{-- <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}"><i class="icon-base ti tabler-home me-1"></i>Dashboard</a>
                </li> --}}

                <li class="breadcrumb-item">
                    <a href="{{ url('admin/configurations') }}">
                        <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    Academic Batches
                </li>
            </ol>
        </nav>
        <a href="{{ url('admin/configurations') }}" class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i>Back
        </a>
    </div>

    <div class="row">
        <div class="col-md-12 m-1 ">
            <a class="btn btn-info text-white float-end" data-bs-toggle="offcanvas" data-bs-target="#addBatchCanvas">
                Add New
            </a>
        </div>
    </div>
    <div class="offcanvas offcanvas-end {{ $errors->any() ? 'show' : '' }}" id="addBatchCanvas" tabindex="-1"
        style="{{ $errors->any() ? 'visibility:visible;' : '' }}">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title">Add Batch</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">

            <form action="{{ route('batches.store') }}" method="POST" class="pt-0">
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
                <div class="mb-3">
                    <label class="form-label">Degree<span class="text-danger">*</span></label>
                    <select name="degree_id" id="degree_id" class="form-select select2Basic" required>
                        <option value="">-- Select Degree --</option>

                        @foreach($degrees as $degree)
                        <option value="{{ $degree->id }}">
                            {{ $degree->title }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Scheme <span class="text-danger">*</span></label>
                    <select name="scheme_id" id="scheme_id" class="form-select" required>
                        <option value="">-- Select Scheme --</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label">Title<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" value="{{old('title')}}" required>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="startDate" class="form-label">
                            Start Date <span class="text-danger">*</span>
                        </label>
                        <input type="date" class="form-control" id="startDate" name="startDate"
                            value="{{ old('startDate') }}">
                    </div>

                    <div class="col-md-6">
                        <label for="endDate" class="form-label">
                            End Date <span class="text-danger">*</span>
                        </label>
                        <input type="date" class="form-control" id="endDate" name="endDate"
                            value="{{ old('endDate') }}">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('batches.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save</button>


                </div>

            </form>
        </div>
    </div>

    <!-- customers List Table -->
    <div class="row">
        <div class="col-xl-12 ">
            <div class="card">
                <div class="card-body">
                    <div class="card-datatable table-responsive pt-0">
                        <table class="datatables-basic table border-top" id="batchTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Batch</th>
                                    <th>Scheme</th>
                                    <th>Degree</th>
                                    <th>Start date </th>
                                    <th>end date </th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($batches as $batch)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $batch->title }}</td>
                                    <!-- <td> <span class="badge bg-success-label me-1">{{ $batch->scheme->title ?? 'N/A' }}</span></td> -->
                                    <td>
                                        <span class="badge bg-label-primary">
                                            {{ optional($batch->scheme)->title ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ optional(optional($batch->scheme)->degree)->title ?? 'N/A' }}
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($batch->startDate)->format('d-m-Y') }}
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($batch->endDate)->format('d-m-Y') }}
                                    </td>

                                    <td>
                                        @if($batch->status == 1)
                                        <span class="badge bg-label-success me-1">Active</span>
                                        @else
                                        <span class="badge bg-label-warning me-1">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('batches.edit', $batch->id) }}"
                                            class="btn btn-primary btn-sm mb-1">Edit</a>
                                        <a href="{{ route('batches.show', $batch->id) }}"
                                            class="btn btn-primary btn-sm mb-1">View Batch</a>
                                        <a href="{{ route('batches.tutors', $batch->id) }}"
                                            class="btn btn-primary btn-sm mb-1">Tutors</a>
                                        <form action="{{ route('batches.destroy', $batch->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger mb-1"
                                                onclick="return confirm('Are you sure you want to delete this Batch?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
@section('scripts')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>

<script>
$(document).ready(function() {
    document.addEventListener('shown.bs.offcanvas', function(event) {
        const offcanvas = event.target;

        $(offcanvas).find('.select2Basic').select2({
            width: '100%',
            dropdownParent: $(offcanvas),
            allowClear: true,
        });
    });
    $('#batchTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        info: true,
        pageLength: 20,
        lengthMenu: [10, 20, 50, 100], // 👈 IMPORTANT
        dom: "<'row mb-2'<'col-md-6'l><'col-md-6 d-flex justify-content-end'f>>" +
            "rt" +
            "<'row mt-2'<'col-md-6'i><'col-md-6 d-flex justify-content-end'p>>",
        columnDefs: [{
            targets: [0, 3],
            orderable: false
        }]
    });
});
// Dynamic scheme loading based on degree selection
$(document).on('change', '#degree_id', function() {
    let degreeId = $(this).val();
    let schemeSelect = $('#scheme_id');

    schemeSelect.html('<option value="">Loading...</option>');

    if (degreeId) {
        $.ajax({
            url: "{{ route('admin.get.schemes', ':id') }}".replace(':id', degreeId),
            type: 'GET',
            success: function(data) {
                schemeSelect.empty();
                schemeSelect.append('<option value="">-- Select Scheme --</option>');

                $.each(data, function(index, scheme) {
                    schemeSelect.append(
                        `<option value="${scheme.id}">${scheme.title}</option>`
                    );
                });
            },
            error: function() {
                schemeSelect.html('<option value="">No schemes found</option>');
            }
        });
    } else {
        schemeSelect.html('<option value="">-- Select Scheme --</option>');
    }
});
</script>
@endsection