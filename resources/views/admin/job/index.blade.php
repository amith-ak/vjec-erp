@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6">
            <h4 class="py-3 mb-2"><span class="fw-light">VJEC / Configuration /</span> Jobs / All</h4>
        </div>
        <div class="col-md-4">
            <a class="btn btn-info" href="{{ route('job.create') }}" style="float:right;"> Add New </a>
        </div>
    </div>
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <style>
        /* Custom class to make the inner circle white for Inactive */
        .inactive-circle::before {
            background-color: #fff !important; /* White inner circle */
        }

        /* If using Bootstrap for switch buttons, you can further customize it here */
        .switch-toggle-slider::before {
            /* Default styling for inner circle */
            width: 26px;
            height: 26px;
            background-color: #f1f1f1;
            transition: 0.4s;
        }
    </style>

    <!-- Job List Table -->
    <div class="card">
        <div class="card-datatable table-responsive">           
            <table id="jobTable" class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Designation</th>
                        <th>Department</th>
                        <th>Qualifications</th>
                        <th>Employment Status</th>
                        <th>Vacancies</th>
                        <th>Payscale</th>
                        <th>School</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('custom-scripts')
<script>
    $(document).ready(function() {
        // CSRF token for AJAX requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Initialize DataTable
        $('#jobTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('job.index') }}", // Route for the index method
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, // Auto-index column
                { data: 'designation', name: 'designation' },
               // { data: 'description', name: 'description' },
                { data: 'department', name: 'department' }, // Department name
                { data: 'qualification', name: 'qualification' }, // Qualifications name
                { data: 'employment_status', name: 'employment_status' }, // Employment Status name
                { data: 'vacancy_count', name: 'vacancy_count' },
                { data: 'payscale', name: 'payscale' },
                { data: 'school', name: 'school' },
                { data: 'status', name: 'status', orderable: false, searchable: false }, // Toggle button
                { data: 'action', name: 'action', orderable: false, searchable: false } // Edit/View buttons
            ],
            order: [[1, 'asc']], // Default order by title
            responsive: true,
            language: {
                paginate: {
                    next: '<i class="bx bx-chevron-right"></i>',
                    previous: '<i class="bx bx-chevron-left"></i>'
                }
            }
        });

        // Handle status toggle
        $(document).on('change', '.status-toggle', function() {
            const jobId = $(this).data('id');
            const isActive = $(this).is(':checked') ? 1 : 0;

            $.ajax({
                url: `/admin/jobs/${jobId}/toggle-status`,
                type: 'POST',
                data: { status: isActive },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function(error) {
                    toastr.error('An error occurred while updating the status.');
                }
            });
        });
    });
</script>
@endsection
