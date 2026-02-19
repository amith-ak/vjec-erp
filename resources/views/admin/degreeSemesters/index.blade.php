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
           <ol class="breadcrumb breadcrumb-custom-icon">
            <li class="breadcrumb-item">
                <a href="{{ url('admin/configurations') }}">Dashboard</a>
                <i class="breadcrumb-icon icon-base ti tabler-chevron-right align-middle icon-xs"></i>
            </li>
            <li class="breadcrumb-item active">
                <a href="javascript:void(0);">Degree Semesters</a>
            </li>
            <li class="ms-auto">
                <a href="javascript:history.back()" class="btn btn-sm btn-outline-secondary">
                      <i class="icon-base ti tabler-arrow-left me-1"></i> Back
                </a>
            </li>
        </ol>
    </nav>

    <div class="row mb-2">
        <div class="col-md-12">
            <a class="btn btn-info float-end" href="{{ route('degree-semesters.create') }}">
                Add New
            </a>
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
<script>
$(document).ready(function() {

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