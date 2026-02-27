@extends('layouts.admin.app')

@section('content')
<style>
/* Fix blocked cursor & banned icon */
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
<div class="container-xxl container-p-y">
    <div class="row mb-3">
        <div class="col-md-12">
            <nav aria-label="breadcrumb">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ url('admin/configurations') }}">
                                <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
                        </li>

                        <li class="breadcrumb-item">
                            <a href="{{ route('batches.index') }}">AcademicBatches</a>
                        </li>

                        <li class="breadcrumb-item">
                            <a href="{{ route('batches.show', $batchBranch->academic_batch_id) }}"> BATCH :
                                {{$batchBranch->academicBatch->title}}</a>
                        </li>

                        <li class="breadcrumb-item active" aria-current="page">
                            Add Semester
                        </li>
                    </ol>
                </nav>

                <div class="row mb-2">
                    <div class="col-md-12">
                        <a class="btn btn-info float-end" href="{{ url('admin/configurations') }}">
                            Configurations
                        </a>
                    </div>
                </div>
        </div>

    </div>
    <div class="card-header border-0 position-relative bg-white p-4 mb-3 rounded-3 shadow-sm">

        {{-- Accent bar --}}
        <span class="position-absolute top-0 start-0 h-100 bg-primary rounded-start" style="width: 5px;"></span>

        <div class="d-flex justify-content-around align-items-center gap-5">

            {{-- Icon --}}
            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center"
                style="width:42px; height:42px;">
                <i class="icon-base ti tabler-school"></i>
            </div>

            {{-- Text --}}
            <div class="d-flex  align-items-center gap-4 w-100">

                <div class="d-flex flex-column gap-1 ps-5">
                    <small class="text-uppercase text-dark fw-semibold">Batch</small>
                    <h5 class="fw-bold mb-0">
                        {{ $batchBranch->academicBatch->title }}
                    </h5>
                </div>

                <div class="d-flex flex-column gap-1 ps-5">
                    <small class="text-uppercase text-dark fw-semibold">Branch</small>
                    <h5 class="fw-bold text-muted mb-0">
                        {{ $batchBranch->viewBranch->title }}
                    </h5>
                </div>

                <div class="d-flex flex-column gap-1 ps-5">
                    <small class="text-uppercase text-dark fw-semibold">Division</small>
                    <h5 class="fw-bold mb-0">
                        {{ $batchBranch->division }}
                    </h5>
                </div>

            </div>

        </div>
    </div>
    <div class="card mb-4">


        <div class="card-body">
            <form method="POST" action="{{ route('batch.semester.store', $batchBranch->id) }}">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Semester Name</label>
                        <select name="semester_id" class="form-control select2Basic" required>
                            <option value="">-- Select Semester --</option>
                            @foreach($allSemesters as $semester)
                            <option value="{{ $semester->id }}">
                                {{ $semester->title }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="fromDate" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">End Date</label>
                        <input type="date" name="toDate" class="form-control" required>
                    </div>
                </div>

                <button class="btn btn-primary">ADD SEMESTER</button>
                <a href="{{ route('batches.show', $batchBranch->academic_batch_id) }}"
                    class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>

    {{-- Semester List --}}
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0">Existing Semesters</h6>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered mb-0 table-responsive">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Semester</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($batchSemesters as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $item->semester->title }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($item->fromDate)->format('d M Y') }}
                            -
                            {{ \Carbon\Carbon::parse($item->toDate)->format('d M Y') }}
                        </td>
                        <td>
                            <div class="d-inline-flex">
                                <label class="switch switch-success gap-2 mb-0">
                                    <input type="checkbox" class="switch-input semester-toggle"
                                        data-id="{{ $item->id }}" data-target="status-{{ $item->id }}"
                                        {{ $item->status ? 'checked' : '' }}>

                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>

                                    <span id="status-{{ $item->id }}"
                                        class="switch-label {{ $item->status ? 'text-success' : 'text-warning' }}">
                                        {{ $item->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </label>
                            </div>
                        </td>
                        <td>
                            <input type="hidden" id="updateRoute" value="{{ route('batch.semester.update', ':id') }}">
                            <a href="#" class="btn btn-primary btn-sm edit-semester-btn mb-1" data-bs-toggle="modal"
                                data-bs-target="#basicModal" data-id="{{ $item->id }}"
                                data-semester="{{ $item->semester_id }}"
                                data-from="{{ $item->fromDate?->format('Y-m-d') }}"
                                data-to="{{ $item->toDate?->format('Y-m-d') }}">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('batch.semester.delete', $item->id) }}"
                                onsubmit="return confirm('Are you sure you want to delete this semester?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">No semesters added</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
<div class="modal fade" id="basicModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel1">Edit Semester</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" id="editSemesterForm">
                @csrf
                @method('PUT')

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Semester</label>
                        <select name="semester_id" id="edit_semester_id" class="form-control select2Basic2">
                            @foreach($allSemesters as $sem)
                            <option value="{{ $sem->id }}">{{ $sem->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="fromDate" id="edit_fromDate" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">End Date</label>
                            <input type="date" name="toDate" id="edit_toDate" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
@endsection
@section('custom-scripts')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>

<script>
$(document).ready(function() {
    // Normal page select2
    $('.select2Basic').select2({
        width: '100%',
        allowClear: true
    });

    // Modal select2 (IMPORTANT)
    $('#basicModal').on('shown.bs.modal', function() {
        $('.select2Basic2').select2({
            width: '100%',
            dropdownParent: $('#basicModal'),
            allowClear: true
        });
    });

});

/* STOP DataTables from hijacking switch clicks */
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('semester-toggle')) {
        e.stopPropagation();
    }
});

/* Toggle status */
document.addEventListener('change', function(e) {

    if (!e.target.classList.contains('semester-toggle')) return;

    e.stopPropagation();

    const toggle = e.target;
    const id = toggle.dataset.id;
    const status = toggle.checked ? 1 : 0;
    const label = document.getElementById(toggle.dataset.target);

    // UI update
    label.textContent = status ? 'Active' : 'Inactive';
    label.classList.remove('text-success', 'text-warning');
    label.classList.add(status ? 'text-success' : 'text-warning');

    toggle.disabled = true;

    fetch("{{ route('semesters.toggleStatus') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute('content')
            },
            body: JSON.stringify({
                id,
                status
            })
        })
        .then(res => {
            if (!res.ok) throw new Error();
        })
        .catch(() => {
            // rollback
            toggle.checked = !status;
            label.textContent = status ? 'Inactive' : 'Active';
            label.classList.remove('text-success', 'text-warning');
            label.classList.add(status ? 'text-warning' : 'text-success');
            alert('Status not saved in database');
        })
        .finally(() => toggle.disabled = false);

});

$(document).on('click', '.edit-semester-btn', function () {

    let id       = $(this).data('id');
    let semester = $(this).data('semester');
    let fromDate = $(this).data('from');
    let toDate   = $(this).data('to');

    $('#editSemesterForm').attr(
        'action',
        "{{ route('batch.semester.update', ':id') }}".replace(':id', id)
    );

    $('#edit_semester_id').val(semester).trigger('change');
    $('#edit_fromDate').val(fromDate);
    $('#edit_toDate').val(toDate);
});
</script>
@endsection