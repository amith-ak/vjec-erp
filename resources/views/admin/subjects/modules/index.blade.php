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

    .is-invalid {
        border-color: red;
    }
.nav-align-top,
.tab-content {
    padding-left: 0 !important;
}
.tab-content {
    padding-right: 0 !important;
}
#modulesTable tbody tr {
    cursor: pointer;
}

#modulesTable tbody tr button,
#modulesTable tbody tr a,
#modulesTable tbody tr input {
    cursor: default;
}
#modulesTable tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
}

.tab-btn {
    min-width: 180px;   /* adjust as needed */
    text-align: center;
}
/* @media (max-width: 576px) {
    .nav.nav-pills {
        flex-wrap: nowrap;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .tab-btn {
        min-width: auto;
        flex: 1 1 auto;
        white-space: nowrap;
    }

    .nav-item {
        flex: 1;
    }
} */
@media (max-width: 576px) {
    .nav.nav-pills {
        flex-direction: column;
    }

    .tab-btn {
        width: 100%;
    }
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
                    {{ $subject->title }}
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
                <ul class="nav nav-pills" role="tablist">
                    <li class="nav-item">
                        <button type="button" class="nav-link active btn tab-btn" role="tab" data-bs-toggle="tab"
                            data-bs-target="#nav-module" aria-controls="nav-module"
                            aria-selected="true">
                            Module
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link btn tab-btn" role="tab" data-bs-toggle="tab"
                            data-bs-target="#navs-co"
                            aria-controls="navs-co" aria-selected="false">
                            Course Outcome
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link btn tab-btn" role="tab" data-bs-toggle="tab"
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
            <div class="card ">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <a href="{{ route('subject-modules.create',$subject->id) }}"
                                class="btn btn-primary float-end">
                                <i class="icon-base ti tabler-plus me-1"></i> Add Module
                            </a>
                        </div>
                    </div>
                    <div class="card-datatable table-responsive ">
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
        <div class="tab-pane fade" id="navs-co" role="tabpanel">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <a class="btn btn-info text-white float-end" data-bs-toggle="offcanvas" data-bs-target="#addCourseOutcomeCanvas">
                                Add New
                            </a>
                        </div>

                    </div>

                    <div class="offcanvas offcanvas-end {{ $errors->any() ? 'show' : '' }}" id="addCourseOutcomeCanvas" tabindex="-1"
                        style="{{ $errors->any() ? 'visibility:visible;' : '' }}">
                        <div class="offcanvas-header border-bottom">
                            <h5 class="offcanvas-title">Add Course Outcome </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                        </div>

                        <div class="offcanvas-body">
                            <form id="coForm" method="POST">
                                @csrf
                                <input type="hidden" name="subject_id" value="{{ $subject->id }}">

                                <div id="co-forms-container">
                                    <div class="co-form mb-3">
                                        <h5>Course Outcome <span class="count">1</span></h5>

                                        <div class="row">
                                            <div class="col-sm-12 mb-3">
                                                <label>CO Number</label>
                                                <input type="text" name="forms[0][co_number]" class="form-control" required placeholder="CO1">

                                            </div>

                                            <div class="col-sm-12 mb-3">
                                                <label>Title</label>
                                                <input type="text" name="forms[0][title]" class="form-control" required>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-3">
                                    <button type="button" id="add-co-form" class="btn btn-info text-white">
                                        Add New Form
                                    </button>
                                    <button type="submit" class="btn btn-success">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="offcanvas offcanvas-end" id="editCourseOutcomeCanvas" tabindex="-1">
                        <div class="offcanvas-header border-bottom">
                            <h5>Edit Course Outcome</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                        </div>

                        <div class="offcanvas-body">
                            <form id="editCoForm">
                                @csrf
                                <input type="hidden" name="id" id="edit_id">

                                <div class="mb-3">
                                    <label>CO Number</label>
                                    <input type="text" name="co_number" id="edit_co_number" class="form-control">
                                    <small class="text-danger error-co_number"></small>
                                </div>

                                <div class="mb-3">
                                    <label>Title</label>
                                    <input type="text" name="title" id="edit_title" class="form-control">
                                    <small class="text-danger error-title"></small>
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-3">
                                    <button type="button" class="btn btn-outline-primary" data-bs-dismiss="offcanvas">Cancel</button>
                                    <button type="submit" class="btn btn-primary me-2">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <div class="card-datatable table-responsive ">
                    <table class="table border-top " id="coTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>CO Number</th>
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
        <div class="tab-pane fade" id="navs-QnBank" role="tabpanel">
    <div class="card">
        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-12">
                    <a href="{{ route('question-banks.create', $subject->id) }}"
                        class="btn btn-primary float-end">
                        <i class="icon-base ti tabler-plus me-1"></i> Add Question
                    </a>
                </div>
            </div>

            <div class="card-datatable table-responsive">
                <table class="table border-top" id="questionBankTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Question</th>
                            <th>Type</th>
                            <th>Mark</th>
                            <th>Difficulty</th>
                            <th>Usage</th>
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
        let coTable;

        function loadCoTable() {
            if (!$.fn.DataTable.isDataTable('#coTable')) {
                coTable = $('#coTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: "{{ route('subject-course-outcomes.index', $subject->id) }}",

                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex'
                        },
                        {
                            data: 'co_number',
                            name: 'co_number'
                        },
                        {
                            data: 'title',
                            name: 'title'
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
            } else {
                coTable.ajax.reload();
            }
        }

        // When tab clicked
        $('button[data-bs-target="#navs-co"]').on('shown.bs.tab', function() {
            loadCoTable();
        });

        // ALSO trigger if already active
        $(document).ready(function() {
            if ($('#navs-co').hasClass('show') || $('#navs-co').hasClass('active')) {
                loadCoTable();
            }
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
let qBankTable;

function loadQBankTable() {
    if (!$.fn.DataTable.isDataTable('#questionBankTable')) {
        qBankTable = $('#questionBankTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('question-banks.index', $subject->id) }}",

            columns: [
                { 
                    data: 'DT_RowIndex', 
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                { data: 'question_short', name: 'question' },
                { data: 'type_badge', orderable: false, searchable: false },
                { data: 'mark' },
                { data: 'difficulty_badge', orderable: false, searchable: false },
                { data: 'usage_count' },
                { data: 'status_badge', orderable: false, searchable: false },
                { data: 'action', orderable: false, searchable: false },
            ]
        });
    } else {
        qBankTable.ajax.reload();
    }
}
$('button[data-bs-target="#navs-QnBank"]').on('shown.bs.tab', function() {
    loadQBankTable();
});

// load if already active
$(document).ready(function() {
    if ($('#navs-QnBank').hasClass('show') || $('#navs-QnBank').hasClass('active')) {
        loadQBankTable();
    }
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

    //add Course outcome
    let formCount = 1;

    document.getElementById('add-co-form').addEventListener('click', () => {
        formCount++;

        const container = document.getElementById('co-forms-container');

        const newForm = `
        <div class="co-session">
            <h5>Course Outcome <span class="form-count">${formCount}</span></h5>

            <div class="row">
                <div class="col-sm-12 mb-3">
                    <label>CO Number</label>
                    <input type="text" name="forms[${formCount - 1}][co_number]" class="form-control" required>
                 
                </div>

                <div class="col-sm-12 mb-3">
                    <label>Title</label>
                    <input type="text" name="forms[${formCount - 1}][title]" class="form-control" required>
                
                </div>
            </div>

            <button type="button" class="btn btn-danger remove-form">Remove</button>
        </div>
    `;

        container.insertAdjacentHTML('beforeend', newForm);

        attachRemoveEvent();
    });

    function attachRemoveEvent() {
        document.querySelectorAll('.remove-form').forEach(button => {
            button.onclick = function() {
                this.parentElement.remove();

                // Re-number after delete
                let forms = document.querySelectorAll('.co-session');
                forms.forEach((form, index) => {
                    form.querySelector('.form-count').innerText = index + 1;
                });

                formCount = forms.length;
            };
        });
    }

    // attach for first form
    attachRemoveEvent();
    $('#coForm').submit(function(e) {
        e.preventDefault();

        $.ajax({
            url: "{{ route('course-outcomes.store') }}",
            type: "POST",
            data: $(this).serialize(),
            success: function(res) {

                $('#coTable').DataTable().ajax.reload();

                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: 'Course Outcomes added successfully',
                    confirmButtonText: 'OK'
                }).then((result) => {

                    if (result.isConfirmed) {

                        // clear extra forms (keep first)
                        $('#co-forms-container .co-session').remove();

                        // clear inputs
                        $('#co-forms-container').find('input').val('');

                        // reset counter
                        formCount = 1;

                        // close offcanvas AFTER clicking OK
                        let offcanvasEl = document.getElementById('addCourseOutcomeCanvas');
                        let offcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl);

                        if (offcanvas) {
                            offcanvas.hide();
                        }
                    }
                });
            },
            error: function(err) {
                let errors = err.responseJSON.errors;

                let message = '';

                $.each(errors, function(key, value) {
                    message += value[0] + '<br>';
                });

                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    html: message
                });
            }
        });
    });
    //add Course outcome
    //Edit CO
    $(document).on('click', '.btn-edit', function() {

        // ✅ CLEAR OLD ERRORS FIRST
        $('#editCoForm')[0].reset(); // reset form values
        $('.text-danger').text(''); // remove error messages
        $('.form-control').removeClass('is-invalid'); // remove red border

        // ✅ SET NEW VALUES
        let id = $(this).data('id');
        let co = $(this).data('co');
        let title = $(this).data('title');

        $('#edit_id').val(id);
        $('#edit_co_number').val(co);
        $('#edit_title').val(title);

        // ✅ OPEN OFFCANVAS
        let offcanvas = new bootstrap.Offcanvas(document.getElementById('editCourseOutcomeCanvas'));
        offcanvas.show();
    });
    $('#editCoForm').submit(function(e) {
        e.preventDefault();

        // clear old errors
        $('.text-danger').text('');
        $('.form-control').removeClass('is-invalid');

        $.ajax({
            url: "{{ route('course-outcomes.update') }}",
            type: "POST",
            data: $(this).serialize(),

            success: function(res) {

                $('#coTable').DataTable().ajax.reload();

                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: res.message,
                    confirmButtonText: 'OK'
                }).then(() => {
                    let offcanvasEl = document.getElementById('editCourseOutcomeCanvas');
                    let offcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl);
                    offcanvas.hide();
                });
            },

            error: function(err) {

                let errors = err.responseJSON.errors;

                $.each(errors, function(key, value) {

                    $('#edit_' + key).addClass('is-invalid');
                    $('.error-' + key).text(value[0]);
                });
            }
        });
    });

    //delete CO
    $(document).on('click', '.btn-delete', function() {

        let id = $(this).data('id');

        Swal.fire({
            title: 'Confirm Deletion',
            text: 'Are you sure you want to delete this Course Outcome?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel',
            reverseButtons: true,
            buttonsStyling: false,
            customClass: {
                confirmButton: 'btn btn-danger swal-btn',
                cancelButton: 'btn btn-secondary me-2 swal-btn'
            }
        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({
                    url: "/admin/course-outcomes/" + id,
                    type: "POST",
                    data: {
                        _method: 'DELETE',
                        _token: "{{ csrf_token() }}"
                    },

                    success: function(res) {

                        $('#coTable').DataTable().ajax.reload();

                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: res.message,
                            confirmButtonText: 'OK'
                        });
                    },

                    error: function(err) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Something went wrong'
                        });
                    }
                });

            }
        });
    });

    //Delete QB
    $(document).on('click', '.btn-delete-question', function () {

    let id = $(this).data('id');

    Swal.fire({
        title: 'Confirm Deletion',
        text: 'Are you sure you want to delete this question?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel',
        buttonsStyling: false,
        reverseButtons: true, // 👈 IMPORTANT
        customClass: {
            confirmButton: 'btn btn-danger',
            cancelButton: 'btn btn-secondary me-2'
        }
    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({
                url: "/admin/question-banks/" + id,
                type: "POST",
                data: {
                    _method: 'DELETE',
                    _token: "{{ csrf_token() }}"
                },

                success: function(res) {
                    $('#questionBankTable').DataTable().ajax.reload();

                    Swal.fire('Deleted!', res.message, 'success');
                },

                error: function() {
                    Swal.fire('Error!', 'Something went wrong', 'error');
                }
            });

        }
    });
});
</script>

@endsection