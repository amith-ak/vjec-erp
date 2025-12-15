@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6">
            <h4 class="py-3 mb-2"><span class="text-muted fw-light">Candidates /</span> All Candidates</h4>
        </div>
        <div class="col-md-6 text-right">
           </div>
    </div>

    <!-- Candidates List Table -->
    <div class="card">
        <div class="card-datatable table-responsive">
            <table id="candidateTable" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Department</th>
                        <th>Designation</th>
                        <th>Educations</th>
                        <th>Applied Date</th>
                       
                        <th>Contact Details</th>
                       
                        <th>Address</th>
                        <th>Status</th>
                        <th class="text-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody></tbody> <!-- Data will be filled dynamically via DataTable AJAX -->
            </table>
        </div>
    </div>
</div>
@endsection

@section('custom-scripts')
<script type="text/javascript">
    $(document).ready(function() {
        // Initialize the DataTable
        $('#candidateTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('candidates.index') }}", // URL for fetching data via AJAX
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, // Auto-index column
                { data: 'name', name: 'name' },  // Candidate full name
                { data: 'department', name: 'department' }, // Department
                { data: 'designation', name: 'designation' }, // Designation
                { data: 'Education', name: 'Education' }, // Multiple educations, concatenated
                { data: 'created_at', name: 'created_at' }, // GATE Qualified status
              
                { data: 'Contact Details', name: 'Contact Details' }, // Contact details (email and phone)
             
                { data: 'Address', name: 'Address' }, // Full Address concatenation
                { data: 'status', name: 'status', orderable: false, searchable: false }, // Status (active/inactive)
                { data: 'action', name: 'action', orderable: false, searchable: false } // Action buttons (edit, toggle)
            ],
            order: [[0, 'asc']] // Default sort by index
        });
    });
</script>
@endsection
