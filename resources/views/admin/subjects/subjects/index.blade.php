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
.swal-btn {
    min-width: 140px;
}
</style>

<div class="container-xxl flex-grow-1 container-p-y">

    {{-- Breadcrumb --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ url('admin/configurations') }}">
                        <i class="icon-base ti tabler-settings-cog me-1"></i>
                        Configurations
                    </a>
                </li>
                <li class="breadcrumb-item active">
                    Subject Pool
                </li>
            </ol>
        </nav>
        <a href="{{ url('admin/configurations') }}" class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i> Back
        </a>
        
    </div>

    {{-- <div class="row">
        <div class="col-md-12 m-1 ">
            <a class="btn btn-info" href="{{route('subjects.create')}}" style="float:right;"> Add New </a>
        </div>
    </div> --}}
    {{-- @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif --}}

    {{-- DataTable --}}
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12 m-1 ">
                    <a class="btn btn-primary" href="{{route('subjects.create')}}" style="float:right;"> Add New </a>
                </div>
            </div>
            <div class="card-datatable table-responsive pt-0">
                <table class="datatables-basic table border-top" id="subjectsTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Code</th>
                            <th>Title</th>
                            <th>Scheme</th>
                            <th>Type</th>
                            {{-- <th>Category</th> --}}
                            <th>Credit</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection


@section('custom-scripts')

<script>
$(document).ready(function() {

    $('#subjectsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('subjects.index') }}",

        pageLength: 20,
        lengthMenu: [10, 20, 50, 100],

        dom:
            "<'row mb-2'<'col-md-6'l><'col-md-6 d-flex justify-content-end'f>>" +
            "rt" +
            "<'row mt-2'<'col-md-6'i><'col-md-6 d-flex justify-content-end'p>>",

        columns: [
            { data: 'DT_RowIndex', orderable:false, searchable:false },
            { data: 'code' },
            { data: 'title' },
            { data: 'scheme' },
            { data: 'type' },
            // { data: 'category' },
            { data: 'credit' },
            { data: 'status_toggle', orderable:false, searchable:false },
            { data: 'action', orderable:false, searchable:false },
        ]
    });

});


/* STOP DataTables from hijacking switch clicks */
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('subject-toggle')) {
        e.stopPropagation();
    }
});


/* Toggle Status */
document.addEventListener('change', function(e) {

    if (!e.target.classList.contains('subject-toggle')) return;

    const toggle = e.target;
    const id = toggle.dataset.id;
    const status = toggle.checked ? 1 : 0;
    const label = document.getElementById(toggle.dataset.target);

    label.textContent = status ? 'Active' : 'Inactive';
    label.classList.remove('text-success', 'text-warning');
    label.classList.add(status ? 'text-success' : 'text-warning');

    toggle.disabled = true;

    fetch("{{ route('subjects.toggleStatus') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document
                .querySelector('meta[name=\"csrf-token\"]')
                .getAttribute('content')
        },
        body: JSON.stringify({ id, status })
    })
    .then(res => {
        if (!res.ok) throw new Error();
    })
    .catch(() => {
        toggle.checked = !status;
        label.textContent = status ? 'Inactive' : 'Active';
        label.classList.remove('text-success', 'text-warning');
        label.classList.add(status ? 'text-warning' : 'text-success');
        alert('Status not saved in database');
    })
    .finally(() => toggle.disabled = false);

});

/* SweetAlert Delete Confirmation */
document.addEventListener('click', function (e) {

    if (!e.target.classList.contains('btn-delete')) return;

    const button = e.target;
    const form = button.closest('.delete-form');

    Swal.fire({
        title: 'Are you sure?',
        text: 'Deleting this subject will also delete all related modules and sub-modules. This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Confirm',
        cancelButtonText: 'Cancel',
        reverseButtons: true,

        buttonsStyling: false,
        customClass: {
            confirmButton: 'btn btn-danger swal-btn',
            cancelButton: 'btn btn-secondary me-2 swal-btn'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });

});
</script>

@endsection