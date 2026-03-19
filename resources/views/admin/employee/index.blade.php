@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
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
                    <a href="{{ route('employees.index') }}">
                        Employees
                    </a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    All
                </li>

            </ol>
        </nav>
        <a href="{{ url('admin/configurations') }}" class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i>Back
        </a>

    </div>
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
    <style>
        /* Custom class to make the inner circle white for Inactive */
        .inactive-circle::before {
            background-color: #fff !important;
            /* White inner circle */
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
    <!-- Employee List Table -->
    <div class="row">
        <div class="col-md-12 ">
            <a href="{{ route('employees.create') }}" class="btn btn-info float-end m-1">
                Add New
            </a>
        </div>

    </div>
    <div class="card">
        <div class="card-datatable table-responsive">
            <table id="employeeTable" class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Employee Type</th>
                        <th>Department</th>
                        <th>Designation</th>

                        <th>Payscale</th>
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
    $(function() {
        $('#employeeTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('employees.index') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'name'
                },
                {
                    data: 'employeeType'
                },
                {
                    data: 'department'
                },
                {
                    data: 'designation'
                },
                {
                    data: 'payscale'
                },
                {
                    data: 'status',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'action',
                    orderable: false,
                    searchable: false
                }
            ]
        });
    });
</script>
@endsection