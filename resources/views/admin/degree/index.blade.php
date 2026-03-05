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

/* Smooth arrow rotation */
.toggle-icon {
    transition: transform 0.25s ease, color 0.25s ease;
}

.toggle-icon.rotate {
    transform: rotate(90deg);
}

/* Child row animation wrapper */
.child-wrapper {
    overflow: hidden;
    display: none;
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
                    Degree
                </li>
            </ol>
        </nav>
        <a href="{{ url('admin/configurations') }}" class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i>Back
        </a>
    </div>
    <div class="row">
        <div class="col-md-12 m-1 ">
            <a class="btn btn-info text-white float-end" data-bs-toggle="offcanvas" data-bs-target="#addDegreeCanvas">
                Add New
            </a>
        </div>
    </div>
    <div class="offcanvas offcanvas-end {{ $errors->any() ? 'show' : '' }}" id="addDegreeCanvas" tabindex="-1"
        style="{{ $errors->any() ? 'visibility:visible;' : '' }}">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title">Add Degree</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">

            <form action="{{ route('degree.store') }}" method="POST" class="pt-0">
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
                    <label for="qualification_id" class="form-label">Qualification <span
                            class="text-danger">*</span></label>
                    <select name="qualification_id" id="qualification_id" class="form-control select2Basic" required>
                        <option value="">-- Select Qualification --</option>
                        @foreach ($qualifications as $type)
                        <option value="{{ $type->id }}" {{ old('qualification_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->title }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Policy Field -->
                <div class="mb-3">
                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
                </div>
                <div class="mb-3">
                    <label for="duration" class="form-label">Duration <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="duration" name="duration" value="{{ old('duration') }}"
                        required>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Back</button>
                    <button type="submit" class="btn btn-primary me-2">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Employee List Table -->
    <div class="card">
        <div class="card-datatable table-responsive">
            <table class="datatables-basic table border-top" id="degreesTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Qualification</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($degrees as $degree)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $degree->title }}</td>
                        <td>{{ $degree->qualification->title ?? 'N/A' }}</td>
                        <td>{{ $degree->duration }}</td>
                        <td>
                            <div class="d-inline-flex">
                                <label class="switch switch-success gap-2 mb-0">
                                    <input type="checkbox" class="switch-input degree-toggle"
                                        data-id="{{ $degree->id }}" data-target="status-{{ $degree->id }}"
                                        {{ $degree->status ? 'checked' : '' }}>

                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>

                                    <span id="status-{{ $degree->id }}"
                                        class="switch-label {{ $degree->status ? 'text-success' : 'text-warning' }}">
                                        {{ $degree->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </label>
                            </div>
                        </td>
                        <td>
                            <a href="{{ route('degree.edit', $degree->id) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('degree.destroy', $degree->id) }}" method="POST"
                                style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this degree?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach

                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
@section('scripts')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>

<script>
document.addEventListener('change', function(e) {

    if (!e.target.classList.contains('degree-toggle')) return;

    const toggle = e.target;
    const degreeId = toggle.dataset.id;
    const status = toggle.checked ? 1 : 0;
    const label = document.getElementById(toggle.dataset.target);

    // UI update
    label.textContent = status ? 'Active' : 'Inactive';
    label.classList.toggle('text-success', status === 1);
    label.classList.toggle('text-warning', status === 0);

    toggle.disabled = true;

    fetch("{{ route('degrees.toggleStatus') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute('content')
            },
            body: JSON.stringify({
                id: degreeId,
                status: status
            })
        })
        .then(res => {
            if (!res.ok) throw new Error();
        })
        .catch(() => {
            // rollback UI
            toggle.checked = !status;
            label.textContent = status ? 'Inactive' : 'Active';
            label.classList.toggle('text-success', status === 0);
            label.classList.toggle('text-warning', status === 1);
            alert('Status not saved in database');
        })
        .finally(() => toggle.disabled = false);

});

var table;

$(document).ready(function() {
    document.addEventListener('shown.bs.offcanvas', function(event) {
        const offcanvas = event.target;

        $(offcanvas).find('.select2Basic').select2({
            width: '100%',
            dropdownParent: $(offcanvas),
            allowClear: true,
        });
    });
    table = $('#degreesTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        lengthChange: true,
        info: false,
        pageLength: 20,
        lengthMenu: [10, 20, 50, 100],

        dom: "<'row mb-2'<'col-md-6'l><'col-md-6 d-flex justify-content-end'f>>" +
            "rt" +
            "<'row mt-2'<'col-md-6'i><'col-md-6 d-flex justify-content-end'p>>",
        columnDefs: [{
            targets: [0, 3],
            orderable: false
        }]
    });

});
</script>
@endsection