@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Job Details Section -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card mb-4 shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0 text-center text-white">Job Details</h5>
                    </div>
                    <br>
                    <div class="card-body">
                        <!-- Job Information -->
                        <div class="row mb-3">
                            <div class="col-6 d-flex">
                                <p class="mb-1 me-2"><strong>Designation:</strong></p>
                                <p class="text-muted flex-grow-1">{{ $job->designation->title ?? 'N/A' }}</p>
                            </div>
                            <div class="col-6 d-flex">
                                <p class="mb-1 me-2"><strong>Department:</strong></p>
                                <p class="text-muted flex-grow-1">{{ $job->department->title ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6 d-flex">
                                <p class="mb-1 me-2"><strong>Pay Scale:</strong></p>
                                <p class="text-muted flex-grow-1">{{ $job->payscale ?? 'N/A' }}</p>
                            </div>
                            <div class="col-6 d-flex">
                                <p class="mb-1 me-2"><strong>Vacancies:</strong></p>
                                <p class="text-muted flex-grow-1">{{ $job->vacancy_count ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6 d-flex">
                                <p class="mb-1 me-2"><strong>School:</strong></p>
                                <p class="text-muted flex-grow-1">{{ $job->school ?? 'N/A' }}</p>
                            </div>
                            <div class="col-6 d-flex">
                                <p class="mb-1 me-2"><strong>Email:</strong></p>
                                <p class="text-muted flex-grow-1">{{ $job->email ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 d-flex">
                                <p class="mb-1 me-2"><strong>Description:</strong></p>
                                <p class="text-muted flex-grow-1">{{ $job->description ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <!-- Candidates Table -->
    <div class="card">
        <div class="card-datatable table-responsive">
            <table id="candidateTable" class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Job Title</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- DataTables will populate this section with AJAX -->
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

        // Initialize DataTable for candidates
        $('#candidateTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('job.show', $job->id) }}", // Use the route to fetch candidates
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, // Index column
                { data: 'firstName', name: 'firstName' },
                { data: 'lastName', name: 'lastName' },
                { data: 'email', name: 'email' },
                { data: 'phone', name: 'phone' },
                { data: 'job_title', name: 'job_title' }, // Job Title from job relationship
                { data: 'action', name: 'action', orderable: false, searchable: false } // Action column (View/Edit)
            ],
            order: [[1, 'asc']], // Default order by first name
            responsive: true,
            language: {
                paginate: {
                    next: '<i class="bx bx-chevron-right"></i>',
                    previous: '<i class="bx bx-chevron-left"></i>'
                }
            }
        });
    });
</script>
@endsection
