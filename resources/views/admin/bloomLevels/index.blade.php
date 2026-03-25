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
                <!-- {{-- <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}"><i class="icon-base ti tabler-home me-1"></i>Dashboard</a>
                </li> --}} -->

                <li class="breadcrumb-item">
                    <a href="{{ url('admin/configurations') }}">
                        <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    Bloom's Taxonomy
                </li>
            </ol>
        </nav>
        <a href="{{ url('admin/configurations') }}" class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i>Back
        </a>
    </div>


    <div class="row">
        <div class="col-md-12 m-1 ">
            <a class="btn btn-info text-white float-end" data-bs-toggle="offcanvas" data-bs-target="#addBloomLevelCanvas">
                Add New
            </a>
        </div>

    </div>

    <div class="offcanvas offcanvas-end {{ $errors->any() ? 'show' : '' }}" id="addBloomLevelCanvas" tabindex="-1"
        style="{{ $errors->any() ? 'visibility:visible;' : '' }}">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title">Add Bloom's Taxonomy Level </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">
            <form action="{{ route('bloom-levels.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="title" class="form-label">
                        Title <span class="text-danger">*</span>
                    </label>

                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                        value="{{ old('title', '') }}" required>

                    @error('title')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="code" class="form-label">
                        Code <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror" placeholder="KL1">

                    @error('code')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Cancel</button>
                    <button type="submit" class="btn btn-primary ">Save</button>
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
                        <table class="datatables-basic table border-top" id="bloomLevelsTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Code</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bloom_levels as $bloom_level)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $bloom_level->title }}</td>
                                    <td>{{ $bloom_level->code }}</td>
                                    <td>
                                        <div class="d-inline-flex">
                                            <label class="switch switch-success gap-2 mb-0">
                                                <input type="checkbox" class="switch-input bloomLevels-toggle"
                                                    data-id="{{ $bloom_level->id }}" data-target="status-{{ $bloom_level->id }}"
                                                    {{ $bloom_level->status ? 'checked' : '' }}>

                                                <span class="switch-toggle-slider">
                                                    <span class="switch-on"></span>
                                                    <span class="switch-off"></span>
                                                </span>

                                                <span id="status-{{ $bloom_level->id }}"
                                                    class="switch-label {{ $bloom_level->status ? 'text-success' : 'text-warning' }}">
                                                    {{ $bloom_level->status ? 'Active' : 'Inactive' }}
                                                </span>
                                            </label>
                                        </div>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-primary editBloomBtn"
                                            data-id="{{ $bloom_level->id }}">
                                            Edit
                                        </button>
                                        <form action="{{ route('bloom-levels.destroy', $bloom_level->id) }}" method="POST" class="delete-form" style="display:inline;">
                                            @csrf
                                            @method('DELETE')

                                            <button type="button" class="btn btn-sm btn-danger deleteBtn">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">No Bloom Taxonomy Levels found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="offcanvas offcanvas-end" id="editBloomLevelCanvas" tabindex="-1">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title">Update Bloom's Taxonomy Level</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
        <form id="editBloomForm" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Title</label>
                <input type="text" id="edit_title" name="title" class="form-control">
            </div>

            <div class="mb-3">
                <label>Code</label>
                <input type="text" id="edit_code" name="code" class="form-control">
            </div>

            <div class="d-flex justify-content-end gap-2 mt-3">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Cancel</button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

@endsection
@section('custom-scripts')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>

<script type="text/javascript">
    $(document).ready(function() {
        document.addEventListener('shown.bs.offcanvas', function(event) {
            const offcanvas = event.target;

            $(offcanvas).find('.select2Basic').select2({
                width: '100%',
                dropdownParent: $(offcanvas),
                allowClear: true,
            });
        });
        $('#bloomLevelsTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,

            lengthChange: true, // MUST be true
            info: false, // hide "Showing X to Y..."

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


    /* STOP DataTables from hijacking switch clicks */
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('bloomLevels-toggle')) {
            e.stopPropagation();
        }
    });
    /* toggle status */
    document.addEventListener('change', function(e) {

        if (!e.target.classList.contains('bloomLevels-toggle')) return;

        const toggle = e.target;
        const id = toggle.dataset.id;
        const status = toggle.checked ? 1 : 0;
        const label = document.getElementById(toggle.dataset.target);

        function updateUI(state) {
            label.textContent = state ? 'Active' : 'Inactive';
            label.classList.toggle('text-success', state === 1);
            label.classList.toggle('text-warning', state === 0);
            toggle.checked = state === 1;
        }

        toggle.disabled = true;

        function sendRequest(force = 0) {
            return fetch("{{ route('bloom_levels.toggleStatus') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute('content')
                },
                body: JSON.stringify({
                    id: id,
                    status: status,
                    force: force
                })
            }).then(res => res.json().then(data => ({
                ok: res.ok,
                data
            })));
        }

        // Optimistic UI
        updateUI(status);

        sendRequest()
            .then(({
                ok,
                data
            }) => {

                // 🔴 If used → ask confirmation
                if (data.used) {
                    throw {
                        type: 'confirm',
                        message: data.message
                    };
                }

                if (!ok) {
                    throw {
                        type: 'error',
                        message: data.message
                    };
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Updated',
                    text: data.message || 'Status updated successfully',
                    timer: 1500,
                    showConfirmButton: false
                });

            })
            .catch(err => {

                // 🔶 Confirmation case
                if (err.type === 'confirm') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Are you sure?',
                        text: err.message,
                        showCancelButton: true,
                        confirmButtonText: 'Yes, Continue',
                        cancelButtonText: 'Cancel'
                    }).then(result => {

                        if (result.isConfirmed) {
                            // resend with force = 1
                            sendRequest(1).then(({
                                data
                            }) => {
                                updateUI(status);

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Forced Update',
                                    text: data.message
                                });
                            });
                        } else {
                            // rollback UI
                            updateUI(status ? 0 : 1);
                        }

                    });
                } else {
                    // 🔴 Error case
                    updateUI(status ? 0 : 1);

                    Swal.fire({
                        icon: 'error',
                        title: 'Failed',
                        text: err.message || 'Something went wrong'
                    });
                }

            })
            .finally(() => {
                toggle.disabled = false;
            });

    });

    $(document).on('click', '.editBloomBtn', function() {

        const id = $(this).data('id');

        fetch(`/admin/bloom-levels/${id}/edit`)
            .then(res => {
                if (!res.ok) {
                    console.log('Status:', res.status);
                    throw new Error('Request failed');
                }
                return res.json();
            })
            .then(data => {

                $('#edit_title').val(data.title);
                $('#edit_code').val(data.code);

                $('#editBloomForm').attr('action', `/admin/bloom-levels/${id}`);

                const offcanvas = new bootstrap.Offcanvas(document.getElementById('editBloomLevelCanvas'));
                offcanvas.show();
            })
            .catch(err => {
                console.error(err);
                alert('Failed to load data');
            });

    });
    $(document).on('click', '.deleteBtn', function(e) {

        e.preventDefault();

        let form = $(this).closest('form');
        let url = form.attr('action');

        // ✅ FIRST: Confirmation popup
        Swal.fire({
            title: 'Are you sure?',
            text: "Do you want to delete this Bloom Level?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete',
            cancelButtonText: 'Cancel',
            buttonsStyling: false,
            customClass: {
                confirmButton: 'btn btn-danger',
                cancelButton: 'btn btn-secondary me-2'
            }
        }).then((result) => {

            if (result.isConfirmed) {

                // ✅ THEN call delete API
                $.ajax({
                    url: url,
                    type: "POST",
                    data: form.serialize(),

                    success: function(res) {

                        // ⚠️ If used → ask again (force delete)
                        if (res.used) {

                            Swal.fire({
                                title: 'Already Used!',
                                text: res.message,
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonText: 'Delete anyway',
                                cancelButtonText: 'Cancel'
                            }).then((result2) => {

                                if (result2.isConfirmed) {

                                    // 🔁 FORCE DELETE
                                    $.ajax({
                                        url: url,
                                        type: "POST",
                                        data: form.serialize() + '&force=1',

                                        success: function(res2) {

                                            Swal.fire({
                                                icon: 'success',
                                                title: 'Deleted!',
                                                text: res2.message,
                                                confirmButtonText: 'OK'
                                            }).then(() => {
                                                location.reload();
                                            });
                                        }
                                    });
                                }
                            });

                        } else {
                            // ✅ Normal delete success
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: res.message,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload();
                            });
                        }
                    }
                });
            }
        });
    });
</script>

@endsection