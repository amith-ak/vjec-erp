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

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <!-- <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}"><i class="icon-base ti tabler-home me-1"></i>Dashboard</a>
                </li>  -->

                <li class="breadcrumb-item">
                    <a href="{{ url('admin/configurations') }}">
                        <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    Qualifications
                </li>
            </ol>
        </nav>
        <a href="{{ url('admin/configurations') }}" class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i>Back
        </a>
    </div>
    <div class="row">
        <div class="col-md-12 m-1 ">
            <!-- <a class="btn btn-info" href="{{ route('scheme.create') }}" style="float:right;">  </a> -->
            <a class="btn btn-info text-white float-end" data-bs-toggle="offcanvas"
                data-bs-target="#addQualificationCanvas">
                Add New
            </a>
        </div>


    </div>
    <div class="offcanvas offcanvas-end {{ $errors->createQualification->any() ? 'show' : '' }}"
        id="addQualificationCanvas" tabindex="-1" style="{{ $errors->any() ? 'visibility:visible;' : '' }}">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title">Add Qualification</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">

            <form action="{{ route('qualifications.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label"> Title<span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('title','createQualification') is-invalid @enderror"
                        id="title" name="title" value="{{ old('title') }}" required>

                    @error('title','createQualification')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Back</button>
                    <button type="submit" class="btn btn-primary me-2">Save</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Hidden update route template -->
    <input type="hidden" id="qualificationUpdateRoute" value="{{ route('qualifications.update', ':id') }}">

    <div class="row">
        <div class="col-xl-12 ">
            <div class="card">
                <div class="card-body">
                    <div class="card-datatable table-responsive pt-0">
                        <table id="qualificationTable" class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($qualifications as $qualification)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $qualification->title }}</td>

                                    <td> <label class="switch switch-success d-flex align-items-center gap-2">
                                            <input type="checkbox" class="switch-input qualification-toggle"
                                                data-id="{{ $qualification->id }}"
                                                data-target="status-{{ $qualification->id }}"
                                                {{ $qualification->status ? 'checked' : '' }} />
                                            <span class="switch-toggle-slider">
                                                <span class="switch-on"></span>
                                                <span class="switch-off"> </span>
                                            </span>
                                            <span id="status-{{ $qualification->id }}"
                                                class="switch-label {{ $qualification->status ? 'text-success' : 'text-warning' }}">
                                                {{ $qualification->status ? 'Active' : 'Inactive' }} </span>
                                        </label>
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-primary edit-qualification-btn"
                                            data-bs-toggle="modal" data-bs-target="#editQualificationModal"
                                            data-id="{{ $qualification->id }}" data-title="{{ $qualification->title }}">
                                            Edit
                                        </a>

                                        <form action="{{ route('qualifications.destroy', $qualification->id) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger"
                                                onclick="return confirm('Delete this qualification?')">
                                                Delete
                                            </button>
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


    <!-- ✅ SINGLE EDIT MODAL (ONLY ONCE) -->
    <div class="modal fade" id="editQualificationModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <form id="editQualificationForm" method="POST">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="id" id="edit_id">

                    <div class="modal-header">
                        <h5 class="modal-title">Update Qualification</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" id="edit_title"
                                class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}"
                                required>

                            @error('title')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>

                    <div class="modal-footer">
                        <a href="" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</a>
                        <button class="btn btn-primary">Update</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    @endsection

    @section('scripts')
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>

    <script>
    $(document).ready(function() {
        $('#qualificationTable').DataTable({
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

    document.addEventListener('change', function(e) {

        if (!e.target.classList.contains('qualification-toggle')) return;

        const toggle = e.target;
        const schemeId = toggle.dataset.id;
        const status = toggle.checked ? 1 : 0;
        const label = document.getElementById(toggle.dataset.target);

        // Optimistic UI update
        label.textContent = status ? 'Active' : 'Inactive';
        label.classList.toggle('text-success', status === 1);
        label.classList.toggle('text-warning', status === 0);

        toggle.disabled = true;

        fetch("{{ route('qualifications.toggleStatus') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute('content')
                },
                body: JSON.stringify({
                    id: schemeId,
                    status: status
                })
            })
            .then(async res => {
                const data = await res.json();

                if (!res.ok) {
                    throw new Error(data.message || 'Status update failed');
                }

                // ✅ Success SweetAlert (optional)
                Swal.fire({
                    icon: 'success',
                    title: 'Updated',
                    text: data.message || 'Status updated successfully',
                    timer: 1500,
                    showConfirmButton: false
                });

            })
            .catch(err => {

                // Rollback UI
                toggle.checked = !status;
                label.textContent = status ? 'Inactive' : 'Active';
                label.classList.toggle('text-success', status === 0);
                label.classList.toggle('text-warning', status === 1);

                //  Error SweetAlert
                Swal.fire({
                    icon: 'warning',
                    title: 'Action Blocked',
                    text: err.message,
                    confirmButtonText: 'OK'
                });
            })
            .finally(() => {
                toggle.disabled = false;
            });
    });
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {

        document.querySelectorAll('.edit-qualification-btn').forEach(button => {

            button.addEventListener('click', function() {

                let id = this.dataset.id;
                let title = this.dataset.title;

                document.getElementById('edit_title').value = title;
                document.getElementById('edit_id').value = id;

                let routeTemplate = document.getElementById('qualificationUpdateRoute').value;

                document.getElementById('editQualificationForm').action =
                    routeTemplate.replace(':id', id);

            });

        });

    });
    </script>
    @if ($errors->any())
    <script>
    document.addEventListener("DOMContentLoaded", function() {

        var modal = new bootstrap.Modal(document.getElementById('editQualificationModal'));
        modal.show();

        let id = "{{ old('id') }}";

        if (id) {
            let routeTemplate = document.getElementById('qualificationUpdateRoute').value;
            document.getElementById('editQualificationForm').action =
                routeTemplate.replace(':id', id);
        }

    });
    </script>
    @endif
    @endsection