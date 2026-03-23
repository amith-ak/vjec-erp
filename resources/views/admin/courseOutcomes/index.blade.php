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
                    Course Outcomes
                </li>
            </ol>
        </nav>
        <a href="{{ url('admin/configurations') }}" class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i>Back
        </a>
    </div>


    <div class="row">
        <div class="col-md-12 m-1 ">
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
            <form id="subjectForm" class="row g-3">
                @csrf

                <div class="col-12">
                    <label class="form-label">Code</label>
                    <input type="text" id="co_number" class="form-control" name="co_number">
                </div>

                <div class="col-12">
                    <label class="form-label">title</label>
                    <input type="text" name="title" id="title" class="form-control">
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Back</button>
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
                                    <!-- <th>Subject</th> -->
                                    <th>Course Outcome</th>
                                    <th>CO Title</th>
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
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>

<script type="text/javascript">
    $(document).ready(function() {
        let coTable;

        $('button[data-bs-target="#navs-co"]').on('shown.bs.tab', function() {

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

            }

        });
    });
    document.addEventListener("DOMContentLoaded", function() {

        const params = new URLSearchParams(window.location.search);
        const branchId = params.get('branch_semester_subject_id');

        console.log("Branch ID:", branchId); // 👈 DEBUG

        if (branchId) {
            document.getElementById('branch_semester_subject_id').value = branchId;
        }

    });
</script>

@endsection