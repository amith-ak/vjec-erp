@extends('layouts.admin.app')

@section('content')
<style>
    .swal-btn {
        min-width: 140px;
    }

    .toggle-sub {
        transition: transform .2s ease;
    }

    tr.shown .toggle-sub {
        transform: rotate(90deg);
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
                <li class="breadcrumb-item">
                    <a href="{{ route('subjects.index') }}">
                        {{-- <i class="icon-base ti tabler-book me-1"></i> --}}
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
    <div class="row">
        <div class="col-xl-12">
            <div class="nav-align-top ">
                <ul class="nav nav-pills me-3" role="tablist">
                    <li class="nav-item">
                        <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
                            data-bs-target="#nav-module" aria-controls="nav-module"
                            aria-selected="true">
                            Module
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                            data-bs-target="#navs-submodule"
                            aria-controls="navs-submodule" aria-selected="false">
                            SubModule
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                            data-bs-target="#navs-co"
                            aria-controls="navs-co" aria-selected="false">
                            Course Outcome
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                            data-bs-target="#navs-QnBank"
                            aria-controls="navs-QnBank" aria-selected="false">
                            Question Bank
                        </button>
                    </li>


                </ul>
            </div>
        </div>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="nav-module" role="tabpanel">
            <div class="card mt-2">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <a href="{{ route('subject-modules.create',$subject->id) }}"
                                class="btn btn-info float-end">
                                <i class="icon-base ti tabler-plus me-1"></i> Add Module
                            </a>
                        </div>
                    </div>
                    <div class="card-datatable table-responsive pt-0">
                        <table class="table border-top" id="modulesTable">
                            <thead>
                                <tr>
                                    {{-- <th>#</th> --}}
                                    <th width="20"></th>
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
    </div>

    

</div>

@endsection

@section('custom-scripts')

<script>
    $(function() {

        let table = $('#modulesTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('subject-modules.index',$subject->id) }}",

            columns: [{
                    data: null,
                    defaultContent: '<i class="icon-base ti tabler-chevron-right toggle-sub text-primary"></i>',
                    orderable: false,
                    searchable: false,
                    className: 'text-center'
                },
                {
                    data: 'module_no'
                },
                {
                    data: 'title'
                },
                {
                    data: 'status_badge',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'action',
                    orderable: false,
                    searchable: false
                },
            ]
        });


        // Whole row clickable
        $('#modulesTable tbody').on('click', 'tr', function(e) {

            // Prevent trigger when clicking buttons or links
            if ($(e.target).closest('button, a, form').length) {
                return;
            }

            let tr = $(this);
            let row = table.row(tr);

            if (!row.data()) return;

            // If already open → collapse it
            if (row.child.isShown()) {

                row.child.hide();
                tr.removeClass('shown');

                tr.find('.toggle-sub')
                    .removeClass('ti-chevron-down')
                    .addClass('ti-chevron-right');

                return;
            }

            // Collapse all other rows
            table.rows().every(function() {
                if (this.child.isShown()) {
                    this.child.hide();
                    $(this.node()).removeClass('shown');
                    $(this.node()).find('.toggle-sub')
                        .removeClass('ti-chevron-down')
                        .addClass('ti-chevron-right');
                }
            });

            // Open clicked row
            row.child(row.data().submodules).show();
            tr.addClass('shown');

            tr.find('.toggle-sub')
                .removeClass('ti-chevron-right')
                .addClass('ti-chevron-down');

        });

    });

    document.addEventListener('click', function(e) {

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