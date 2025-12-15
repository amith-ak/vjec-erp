@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Page Title and Add Button -->
   <div class="row">
        <div class="col-md-6">
            <h4 class="py-3 mb-2"><span class="fw-light">VJEC / Configuration /Job Vacancies/</span> View</h4>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Job Details Section -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
            <div class="mt-4">
            <a href="{{ route('job.index') }}" class="btn btn-secondary mt-3" style="margin: 10px;">Back to Job List</a>

                </div>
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
                        <!-- Other Job Details -->
                        <div class="row mb-3">
                            <div class="col-6 d-flex">
                                <p class="mb-1 me-2"><strong>Pay Scale:</strong></p>
                                <p class="text-muted flex-grow-1">{{ $job->payscale ?? 'N/A' }}</p>
                            </div>
                            <div class="col-6 d-flex">
                                <p class="mb-1 me-2"><strong>Vacancies:</strong></p>
                                <p class="text-muted flex-grow-1">{{ $job->vacancy_count ?? 'N/A' }}</p>
                            </div>
                            <div class="col-6 d-flex">
                                <p class="mb-1 me-2"><strong>Email:</strong></p>
                                <p class="text-muted flex-grow-1">{{ $job->email ?? 'N/A' }}</p>
                            </div>
                            <div class="col-6 d-flex">
                                <p class="mb-1 me-2"><strong>Description:</strong></p>
                                <p class="text-muted flex-grow-1">{{ $job->description ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="row my-3">
            <div class="col-md-3">
                <select id="filterGender" class="form-control">
                    <option value="">Select Gender</option>
                    @foreach ($genders as $gender)
                        <option value="{{ $gender }}">{{ $gender }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select id="filterReligion" class="form-control">
                    <option value="">Select Religion</option>
                    @foreach ($religions as $religion)
                        <option value="{{ $religion }}">{{ $religion }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select id="filterDiocese" class="form-control">
                    <option value="">Select Diocese</option>
                    @foreach ($dioceses as $diocese)
                        <option value="{{ $diocese }}">{{ $diocese }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <select id="filterStatus" class="form-control">
                    <option value="">Select Status</option>
                    <option value="1">Shortlisted</option>
                    <option value="0">Not Reviewed</option>
                    <option value="-1">Not Shortlisted</option>
                    <option value="-2">Offer Rejected</option>
                    <option value="3">Offer Accepted</option>
                </select>
            </div>

        </div>

        <!-- Candidates Table -->
        <div class="card">
            <div class="card-datatable table-responsive">
                <table id="candidateTable" class="table">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="selectAll"></th>
                            <th>#</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Job Title</th>
                            <th>Status</th>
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
</div>

@endsection

@section('custom-scripts')

<script>
    $(document).ready(function () {
        // CSRF token for AJAX requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Initialize DataTable for candidates
        var table = $('#candidateTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('job.show', $job->id) }}", // Use the route to fetch candidates
                data: function (d) {
                    d.gender = $('#filterGender').val();
                    d.religion = $('#filterReligion').val();
                    d.diocese = $('#filterDiocese').val();
                    d.status = $('#filterStatus').val();
                }
            },
            columns: [
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: function (data, type, row) {
                        return `<input type="checkbox" class="candidate-checkbox" value="${row.id}">`;
                    }
                },
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'full_name', name: 'full_name' },
                { data: 'email', name: 'email' },
                { data: 'phone', name: 'phone' },
                { data: 'job_title', name: 'job_title' },
                {
                    data: 'isShortListed',
                    name: 'isShortListed',
                    render: function (data, type, row) {
                        const statuses = {
                            '1': 'Shortlisted',
                            '0': 'Not Reviewed',
                            '-1': 'Not Shortlisted',
                            '2':'Offer Letter Sent',
                            '3':'Offer Accepted',
                            '-2':'Offer Rejected'
                        };

                        let options = '';
                        Object.keys(statuses).forEach(function (key) {
                            const selected = row.isShortListed == key ? 'selected' : '';
                            options += `<option value="${key}" ${selected}>${statuses[key]}</option>`;
                        });

                        return `
                            <select class="form-control change-status" data-id="${row.id}">
                                ${options}
                            </select>
                        `;
                    },
                    orderable: false,
                    searchable: true
                },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            order: [[1, 'asc']],
            responsive: true,
            language: {
                paginate: {
                    next: '<i class="bx bx-chevron-right"></i>',
                    previous: '<i class="bx bx-chevron-left"></i>'
                }
            }
        });

        // Select all checkboxes when #selectAll is clicked
        $('#selectAll').on('change', function () {
            $('.candidate-checkbox').prop('checked', $(this).is(':checked'));
        });

        // Reload DataTable on filter change
        $('#filterGender, #filterReligion, #filterDiocese,#filterStatus').change(function () {
            table.draw();
        });

        // Handle status change
        $(document).on('change', '.change-status', function () {
            let candidateId = $(this).data('id'); // Get candidate ID
            let status = $(this).val(); // Get selected status

            $.ajax({
                url: "{{ route('candidates.update-status') }}", // Backend route for updating status
                type: "POST",
                data: {
                    id: candidateId,
                    status: status
                },
                success: function (response) {
                    // Success feedback
                    Swal.fire({
                        icon: 'success',
                        title: 'Status Updated',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    });

                    // Optional: Reload DataTable to reflect changes
                    table.ajax.reload(null, false); // Reloads table without resetting pagination
                },
                error: function (xhr) {
                    // Error feedback
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: xhr.responseJSON?.message || 'Something went wrong!',
                    });
                }
            });
        });
    });
</script>

@endsection
