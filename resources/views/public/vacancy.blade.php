@extends('layouts.public.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6">
            <h4 class="py-3 mb-2"><span class="fw-light">Job Vacancies</span></h4>
        </div>
    </div>
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Toggle View Buttons -->
    <div class="mb-3">
        <button id="listViewBtn" class="btn btn-primary btn-sm">List View</button>
        <button id="gridViewBtn" class="btn btn-secondary btn-sm">Grid View</button>
    </div>

    <!-- Job Table (List View) -->
    <div class="card" id="listViewContainer">
        <div class="card-datatable table-responsive">
            <table id="jobTable" class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Designation</th>
                        <th>Description</th>
                        <th>Department</th>
                        <th>Qualifications</th>
                        <th>Employment Status</th>
                        <th>Vacancies</th>
                        <th>Payscale</th>
                        <th>School</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <!-- Job Grid View -->
    <div id="gridViewContainer" class="row row-cols-1 row-cols-md-2 g-4 d-none">
        <!-- Cards will be dynamically added by DataTables -->
    </div>
</div>
@endsection

@section('custom-scripts')
<script>
    $(document).ready(function() {
        // Initialize DataTable
        const dataTable = $('#jobTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('vacancies.index') }}", // Route for data
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'designation', name: 'designation' },
                { data: 'description', name: 'description' },
                { data: 'department', name: 'department' },
                { data: 'qualification', name: 'qualification' },
                { data: 'employment_status', name: 'employment_status' },
                { data: 'vacancy_count', name: 'vacancy_count' },
                { data: 'payscale', name: 'payscale' },
                { data: 'school', name: 'school' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            responsive: true,
            language: {
                paginate: {
                    next: '<i class="bx bx-chevron-right"></i>',
                    previous: '<i class="bx bx-chevron-left"></i>'
                }
            }
        });

        // Function to render Grid View
        function renderGridView(data) {
            let gridHtml = '';
            data.forEach(job => {
                gridHtml += `
                    <div class="col">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">${job.designation || 'N/A'}</h5>
                                <h6 class="card-subtitle mb-2 text-muted">${job.department || 'N/A'}</h6>
                                <p class="card-text">
                                    <strong>Description:</strong> ${job.description || 'N/A'}<br>
                                    <strong>Qualifications:</strong> ${job.qualification || 'N/A'}<br>
                                    <strong>Employment Status:</strong> ${job.employment_status || 'N/A'}<br>
                                    <strong>Vacancies:</strong> ${job.vacancy_count || 'N/A'}<br>
                                    <strong>Payscale:</strong> ${job.payscale || 'N/A'}<br>
                                    <strong>School:</strong> ${job.school || 'N/A'}
                                </p>
                                 <a href="${job.action}</a>
                            </div>
                        </div>
                    </div>`;
            });

            $('#gridViewContainer').html(gridHtml);
        }

        // View Toggle Buttons
        $('#listViewBtn').on('click', function() {
            $('#gridViewContainer').addClass('d-none');
            $('#listViewContainer').removeClass('d-none');
        });

        $('#gridViewBtn').on('click', function() {
            const currentPageData = dataTable.rows({ page: 'current' }).data().toArray();
            renderGridView(currentPageData);
            $('#listViewContainer').addClass('d-none');
            $('#gridViewContainer').removeClass('d-none');
        });

        // Re-render Grid View on Pagination or Sorting
        dataTable.on('draw', function() {
            if (!$('#gridViewContainer').hasClass('d-none')) {
                const currentPageData = dataTable.rows({ page: 'current' }).data().toArray();
                renderGridView(currentPageData);
            }
        });
    });
</script>
@endsection
