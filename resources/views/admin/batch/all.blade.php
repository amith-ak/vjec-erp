@extends('layouts.admin.app')
@section('content')
<style>
.switch {
    cursor: pointer !important;
}

.switch-input {
    pointer-events: auto !important;
    cursor: pointer !important;
}

.switch-toggle-slider {
    pointer-events: none !important;
}
</style>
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
                    <select name="scheme_id" id="scheme_id" class="form-select select2Basic" required>
                        <option value="">-- Select Scheme --</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label">Title<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" value="{{old('title')}}" placeholder="eg: 2010-2014" required>
                </div>

                @error('title')
                <small class="text-danger">{{ $message }}</small>
                @enderror

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="startDate" class="form-label">
                            Start Date <span class="text-danger">*</span>
                        </label>
                        <input type="date" class="form-control" id="startDate" name="startDate"
                            value="{{ old('startDate') }}">
                    </div>

                    @error('startDate')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                    <div class="col-md-6">
                        <label for="endDate" class="form-label">
                            End Date <span class="text-danger">*</span>
                        </label>
                        <input type="date" class="form-control" id="endDate" name="endDate"
                            value="{{ old('endDate') }}">
                    </div>
                </div>
                
                    @error('endDate')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('batches.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save</button>


                </div>

            </form>
        </div>
    </div>

    <!-- customers List Table -->


    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('info'))
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        {{ session('info') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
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
                                        <div class="d-inline-flex">
                                            <label class="switch switch-success gap-2 mb-0">
                                                <input type="checkbox" class="switch-input batch-toggle"
                                                    data-id="{{ $batch->id }}" data-target="status-{{ $batch->id }}"
                                                    {{ $batch->status ? 'checked' : '' }}>

                                                <span class="switch-toggle-slider">
                                                    <span class="switch-on"></span>
                                                    <span class="switch-off"></span>
                                                </span>

                                                <span id="status-{{ $batch->id }}"
                                                    class="switch-label {{ $batch->status ? 'text-success' : 'text-warning' }}">
                                                    {{ $batch->status ? 'Active' : 'Inactive' }}
                                                </span>
                                            </label>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('batches.edit', $batch->id) }}"
                                            class="btn btn-primary btn-sm mb-1">Edit</a>
                                        <form action="{{ route('batch.semesters.addAll', $batch->id) }}" method="POST"
                                            style="display:inline;"
                                            onsubmit="return confirm('Add all semesters to all branches?')">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm mb-1">
                                                Add Semesters
                                            </button>
                                        </form>
                                        <a href="{{ route('batches.show', $batch->id) }}"
                                            class="btn btn-primary btn-sm mb-1"> View</a>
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

/* STOP DataTables from hijacking switch clicks */
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('batch-toggle')) {
        e.stopPropagation();
    }
});

/* Toggle status */
document.addEventListener('change', function(e) {

    if (!e.target.classList.contains('batch-toggle')) return;

    const toggle = e.target;
    const id = toggle.dataset.id;
    const status = toggle.checked ? 1 : 0;
    const label = document.getElementById(toggle.dataset.target);

    // optimistic UI
    label.textContent = status ? 'Active' : 'Inactive';
    label.classList.remove('text-success', 'text-warning');
    label.classList.add(status ? 'text-success' : 'text-warning');

    toggle.disabled = true;

    fetch("{{ route('batches.toggleStatus') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json", // ✅ CRITICAL
                "X-CSRF-TOKEN": document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute('content')
            },
            body: JSON.stringify({
                id,
                status
            })
        })
        .then(async res => {

            // 🛡️ avoid JSON crash
            const contentType = res.headers.get("content-type");
            let data = {};

            if (contentType && contentType.includes("application/json")) {
                data = await res.json();
            }

            if (!res.ok) {
                throw new Error(data.message || 'Status update failed');
            }

            return data;
        })
        .catch(err => {
            // rollback
            toggle.checked = !status;
            label.textContent = status ? 'Inactive' : 'Active';
            label.classList.remove('text-success', 'text-warning');
            label.classList.add(status ? 'text-warning' : 'text-success');

            Swal.fire({
                icon: 'error',
                title: 'Oops!',
                text: err.message || 'Something went wrong',
            });
        })
        .finally(() => toggle.disabled = false);
});
</script>
@endsection