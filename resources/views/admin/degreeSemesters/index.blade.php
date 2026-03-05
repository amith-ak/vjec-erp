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
                Degree Semester Mapping
            </li>
        </ol>
    </nav>

    <div class="row mb-2">
        <div class="col-md-12">
            <a class="btn btn-info text-white float-end" data-bs-toggle="offcanvas"
                data-bs-target="#addDegreeSemesterCanvas">
                Add New
            </a>
        </div>
    </div>

    <div class="offcanvas offcanvas-end {{ $errors->any() ? 'show' : '' }}" id="addDegreeSemesterCanvas" tabindex="-1"
        style="{{ $errors->any() ? 'visibility:visible;' : '' }}">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title">Assign Semester </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">

            <form action="{{ route('degree-semesters.store') }}" method="POST" enctype="multipart/form-data">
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
                <div class="col-md-12 mb-4">
                    <label class="form-label">Semester</label>
                    <select name="semester_id" id="semester_id" class="form-select select2Basic" required>
                        <option value="">-- Select Semester --</option>
                        @foreach($semesters as $semester)
                        <option value="{{ $semester->id }}">{{ $semester->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('degree-semesters.index') }}" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-primary">SAVE </button>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table datatables-basic border-top" id="degreeSemesterTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Degree</th>
                                    <th>Semester</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($degreeSemesters as $degreeSemester)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $degreeSemester->degree->title }}</td>
                                    <td>{{ $degreeSemester->semester->title }}</td>

                                    <td>
                                        <div class="d-inline-flex">
                                            <label class="switch switch-success gap-2 mb-0">
                                                <input type="checkbox" class="switch-input degree-semester-toggle"
                                                    data-id="{{ $degreeSemester->id }}"
                                                    data-target="status-{{ $degreeSemester->id }}"
                                                    {{ $degreeSemester->status ? 'checked' : '' }}>

                                                <span class="switch-toggle-slider">
                                                    <span class="switch-on"></span>
                                                    <span class="switch-off"></span>
                                                </span>

                                                <span id="status-{{ $degreeSemester->id }}"
                                                    class="switch-label {{ $degreeSemester->status ? 'text-success' : 'text-warning' }}">
                                                    {{ $degreeSemester->status ? 'Active' : 'Inactive' }}
                                                </span>
                                            </label>
                                        </div>
                                    </td>

                                    <td>
                                        <a href="{{ route('degree-semesters.edit', $degreeSemester->id) }}"
                                            class="btn btn-sm btn-primary">Edit</a>

                                        <form action="{{ route('degree-semesters.destroy', $degreeSemester->id) }}"
                                            method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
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
        $('#degreeSemesterTable').DataTable({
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
        if (e.target.classList.contains('degree-semester-toggle')) {
            e.stopPropagation();
        }
    });

    /* Toggle status */
    document.addEventListener('change', function(e) {

        if (!e.target.classList.contains('degree-semester-toggle')) return;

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

        fetch("{{ route('degree-semesters.toggle-status') }}", {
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
@endsection