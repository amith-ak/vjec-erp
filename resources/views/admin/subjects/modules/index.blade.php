@extends('layouts.admin.app')

@section('content')
<style>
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
                    <a href="{{ route('subjects.index') }}">
                        <i class="icon-base ti tabler-book me-1"></i>
                        Subjects
                    </a>
                </li>
                <li class="breadcrumb-item active">
                    Modules - {{ $subject->title }}
                </li>
            </ol>
        </nav>

        <a href="{{ route('subjects.index') }}"
           class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i> Back
        </a>
    </div>

    <div class="row mb-3">
        <div class="col-md-12">
            <a href="{{ route('subject-modules.create',$subject->id) }}"
               class="btn btn-info float-end">
                <i class="icon-base ti tabler-plus me-1"></i> Add Module
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="card-datatable table-responsive pt-0">
                <table class="table border-top" id="modulesTable">
                    <thead>
                        <tr>
                            {{-- <th>#</th> --}}
                            <th>Module No</th>
                            <th>Title</th>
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
$(function () {

    $('#modulesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('subject-modules.index',$subject->id) }}",

        columns: [
            { data: 'module_no' },
            { data: 'title' },
            { data: 'status_badge', orderable:false, searchable:false },
            { data: 'action', orderable:false, searchable:false },
        ]
    });

});

document.addEventListener('click', function (e) {

    const button = e.target.closest('.btn-delete');
    if (!button) return;

    e.preventDefault();

    const form = button.closest('.delete-form');
    if (!form) return;

    Swal.fire({
        title: 'Are you sure?',
        text: 'Deleting this module will also delete all related sub-modules. This action cannot be undone.',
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