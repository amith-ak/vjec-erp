@extends('layouts.admin.app')

@section('content')
<style>
    .action-btn {
        min-width: 75px;
        text-align: center;
    }

    .swal-btn {
        min-width: 170px;
        text-align: center;
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">

    {{-- Breadcrumb --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ url('admin/configurations') }}">
                        <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
                </li>

                <li class="breadcrumb-item">
                    <a href="{{ route('branch-semester-subjects.index') }}">
                        Subject Allocation
                    </a>
                </li>

                <li class="breadcrumb-item active">
                    {{-- <small class="text-muted"> --}}
                        {{ $branchSemester->semester->code }}

                        {{ $branchSemester->batchBranch->branch->code }}
                        -
                        {{ $branchSemester->batchBranch->division }}
                        {{-- |
                        {{ $branchSemester->batchBranch->academicBatch->title }} Batch --}}


                    </small>
                </li>
            </ol>
        </nav>
        <a href="{{ route('branch-semester-subjects.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i>
            <span class="text-muted">Back</span>
        </a>

    </div>
    {{-- Breadcrumb --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="mb-1">
                {{-- {{ $branchSemester->batchBranch->academicBatch->scheme->title }} --}}
                {{ $branchSemester->semester->code }}
                {{ $branchSemester->batchBranch->branch->code }}
                -
                {{ $branchSemester->batchBranch->division }}

            </h5>

            <small class="text-muted">
                <span class="d-inline-block" style="width: 55px;">
                    Scheme
                </span>
                : {{ $branchSemester->batchBranch->academicBatch->scheme->title }}
                <br>
                <span class="d-inline-block" style="width: 55px;">
                    Batch
                </span>
                : {{ $branchSemester->batchBranch->academicBatch->title }}
            </small>
        </div>

        <button class="btn btn-primary btn"
            data-bs-toggle="offcanvas"
            data-bs-target="#add-new-record">
            Add Subject
        </button>
    </div>

    <div class="card">
        <div class="card-body">

            <div class="mb-3 text-end">
                {{-- <button class="btn btn-primary btn-sm"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#add-new-record">
                    Add Subject
                </button> --}}
            </div>

            <div class="table-responsive">
                <table class="table table-bordered" id="branchSemesterSubjectsTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Subject Code</th>
                            <th>Subject Title</th>
                            <th>Continuous Periods</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>

        </div>
    </div>

</div>

{{-- Add Subject Offcanvas --}}
<div class="offcanvas offcanvas-end" id="add-new-record">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title">Add Subject</h5>
        <button type="button"
            class="btn-close text-reset"
            data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body flex-grow-1">
        <form id="subjectForm" class="row g-3">
            @csrf
            <input type="hidden" id="record_id">

            <div class="col-12">
                <label class="form-label">Subject</label>
                <select name="subject_id" id="subject_id" class="form-select select2" required>
                    <option value="">Select Subject</option>
                    @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}">
                        {{ $subject->code }} - {{ $subject->title }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12">
                <label class="form-label">Continuous Periods</label>
                <input type="number"
                    name="consecutive_hours"
                    id="consecutive_hours"
                    class="form-control"
                    value="1"
                    min="1"
                    max="8">
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary me-2">
                    Save
                </button>
                <button type="button"
                    class="btn btn-outline-secondary"
                    data-bs-dismiss="offcanvas">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>


@endsection


@section('custom-scripts')

<script>
    $(document).ready(function() {

        $('#subject_id').select2({
            dropdownParent: $('#add-new-record'),
            width: '100%'
        });

        $('#branchSemesterSubjectsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('branch-semester-subjects.subjects.index', $branchSemester->id) }}",

            pageLength: 20,
            lengthMenu: [10, 20, 50, 100],

            dom: "<'row mb-2'<'col-md-6'l><'col-md-6 d-flex justify-content-end'f>>" +
                "rt" +
                "<'row mt-2'<'col-md-6'i><'col-md-6 d-flex justify-content-end'p>>",

            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'subject_code'
                },
                {
                    data: 'subject_title'
                },
                {
                    data: 'consecutive_hours'
                },
                {
                    data: 'action',
                    orderable: false,
                    searchable: false
                },
            ]
        });

        var offcanvas = new bootstrap.Offcanvas('#add-new-record');
        var table = $('#branchSemesterSubjectsTable').DataTable();


        // OPEN EDIT
        $('#branchSemesterSubjectsTable').on('click', '.btn-edit', function() {

            let id = $(this).data('id');
            let subject = $(this).data('subject');
            let hours = $(this).data('hours');

            $('#record_id').val(id);
            $('#subject_id').val(subject).trigger('change');
            $('#consecutive_hours').val(hours);

            offcanvas.show();
        });

        function getExistingSubjects() {
            let subjects = [];

            $('#branchSemesterSubjectsTable').DataTable().rows().every(function() {
                let row = this.data();

                // subject id is stored in edit button data-subject
                let btn = $(row.action);
                subjects.push(btn.data('subject'));
            });

            return subjects;
        }

        // SUBMIT (CREATE OR UPDATE)
        $('#subjectForm').submit(function(e) {
            e.preventDefault();

            let id = $('#record_id').val();
            let subjectId = $('#subject_id').val();
            // Skip check if editing same record
            if (!id) {
                let existingSubjects = getExistingSubjects();

                if (existingSubjects.includes(parseInt(subjectId))) {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Subject already assigned',
                        text: 'This subject is already assigned to this semester.',
                        confirmButtonText: 'OK',
                        buttonsStyling: false,
                        customClass: {
                            confirmButton: 'btn btn-warning swal-btn'
                        }
                    });

                    return;
                }
            }
            let url;
            let method;

            if (id) {
                url = `/admin/branch-semester-subjects/{{ $branchSemester->id }}/subjects/` + id;
                method = 'PUT';
            } else {
                url = "{{ route('branch-semester-subjects.subjects.store', $branchSemester->id) }}";
                method = 'POST';
            }

            $.ajax({
                url: url,
                type: method,
                data: $(this).serialize(),
                success: function() {
                    offcanvas.hide();
                    $('#subjectForm')[0].reset();
                    $('#record_id').val('');
                    table.ajax.reload();
                }
            });
        });

        // DELETE
        $('#branchSemesterSubjectsTable').on('click', '.btn-delete', function() {

            let id = $(this).data('id');

            Swal.fire({
                title: 'Are you sure?',
                text: 'Confirm Deletion?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                buttonsStyling: false,
                customClass: {
                    confirmButton: 'btn btn-danger swal-btn me-2',
                    cancelButton: 'btn btn-secondary swal-btn'
                }
            }).then((result) => {

                if (result.isConfirmed) {

                    $.ajax({
                        url: `/admin/branch-semester-subjects/{{ $branchSemester->id }}/subjects/` + id,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function() {
                            $('#branchSemesterSubjectsTable').DataTable().ajax.reload();
                        }
                    });

                }
            });

        });

    });
</script>

@endsection