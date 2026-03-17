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

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <a href="{{ url('admin/configurations') }}">
                    <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
            </li>

            <li class="breadcrumb-item active" aria-current="page">
                PhD Specializations
            </li>
        </ol>
    </nav>

    <div class="row mb-2">
        <div class="col-md-12">
            <a class="btn btn-info text-white float-end" data-bs-toggle="offcanvas"
                data-bs-target="#addPhDSpecializationsCanvas">
                Add New
            </a>
        </div>
    </div>

    <div class="offcanvas offcanvas-end {{ $errors->any() ? 'show' : '' }}" id="addPhDSpecializationsCanvas"
        tabindex="-1" style="{{ $errors->any() ? 'visibility:visible;' : '' }}">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title">Assign Semester </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">

            <form action="{{ route('phDSpecialization.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="col-md-12 mb-3">
                    <label class="form-label">Degree</label>
                    <select name="degree_id" id="degree_id" class="form-select select2Basic" required>
                        <option value="">-- Select Degree --</option>
                        @foreach($degrees as $degree)
                        <option value="{{ $degree->id }}">{{ $degree->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="title" class="form-label"> Title<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" value="{{old('title')}}" required>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('phDSpecialization.index') }}" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-primary">SAVE </button>
                </div>
            </form>
        </div>
    </div>
    <input type="hidden" id="phDSpecializationUpdateRoute" value="{{ route('phDSpecialization.update', ':id') }}">
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table datatables-basic border-top" id="itemTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Degree</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($specializations as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->title }}</td>
                                    <td>{{ $item->degree->title }}</td>

                                    <td>
                                        <div class="d-inline-flex">
                                            <label class="switch switch-success gap-2 mb-0">
                                                <input type="checkbox" class="switch-input specialization-toggle"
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
                                        <a href="#" class="btn btn-sm btn-primary edit-phd-btn" data-bs-toggle="modal"
                                            data-bs-target="#editPhDSpecializationModal" data-id="{{ $item->id }}"
                                            data-title="{{ $item->title }}" data-degree_id="{{ $item->degree_id }}">
                                            Edit
                                        </a>

                                        <form action="{{ route('phDSpecialization.destroy', $item->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">Delete</button>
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
<div class="modal fade" id="editPhDSpecializationModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form id="editPhDForm" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">Update PhD Specialization</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Degree</label>
                        <select name="degree_id" id="edit_degree_id" class="form-select select2Basic">
                            <option value="">-- Select Degree --</option>
                            @foreach($degrees as $degree)
                            <option value="{{ $degree->id }}">{{ $degree->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" id="edit_title" class="form-control">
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

        document.addEventListener('shown.bs.offcanvas', function(event) {
            const offcanvas = event.target;

            $(offcanvas).find('.select2Basic').select2({
                width: '100%',
                dropdownParent: $(offcanvas),
                allowClear: true,
            });
        });
        // DataTable (client-side)
        $('#itemTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            pageLength: 20,
            lengthMenu: [10, 20, 50, 100],
            info: false,
            columnDefs: [{
                targets: [0, 3, 4],
                orderable: false
            }]
        });

    });

    /* STOP DataTables from hijacking switch clicks */
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('specialization-toggle')) {
            e.stopPropagation();
        }
    });

    /* Toggle status */
    document.addEventListener('change', function(e) {

        if (!e.target.classList.contains('specialization-toggle')) return;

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

        fetch("{{ route('phDSpecialization.toggle-status') }}", {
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
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        $('#edit_degree_id').select2({
            dropdownParent: $('#editPhDSpecializationModal')
        });
        document.querySelectorAll('.edit-phd-btn').forEach(button => {
            button.addEventListener('click', function() {

                let id = this.dataset.id;
                let title = this.dataset.title;
                let degree_id = this.dataset.degree_id;

                document.getElementById('edit_title').value = title;
                document.getElementById('edit_degree_id').value = degree_id;

                // if using Select2
                $('#edit_degree_id').val(degree_id).trigger('change');

                let routeTemplate =
                    document.getElementById('phDSpecializationUpdateRoute').value;

                document.getElementById('editPhDForm').action =
                    routeTemplate.replace(':id', id);
            });
        });

    });
</script>
@endsection