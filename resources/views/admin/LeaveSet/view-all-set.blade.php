@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6">
            <h4 class="py-3 mb-2"><span class="fw-light">VJEC /</span> Leave Set / All </h4>
        </div>
        <!-- <div class="col-md-6 text-right"> -->
            <!-- <a class="btn btn-info" href="{{ route('employees.create') }}" style="float:right;">Add New</a>  
        </div> -->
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
    <!-- Employee List Table -->
    <div class="card">
        <div class="card-datatable table-responsive">           
            <table id="employeeTable" class="table">
    <thead>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Leave Type</th>
            <th>Count</th>
            <th>Minimum Leave Count</th>     
            <th>Maximum Leave Count</th>  
            <th>Duration Between Leave</th>
            <th>Period From</th> 
            <th>Period To</th> 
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
        // Call the common function to initialize the DataTable
        initializeDataTable('#employeeTable', "{{ route('leave-set.index') }}", [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, // Auto-index column
            { data: 'title', name: 'title' }, // Full name
            { data: 'leaveType', name: 'leaveType' },  // Employee type
            { data: 'count', name: 'count' }, // Department
            { data: 'minCount', name: 'minCount' }, // Designation                     
            { data: 'maxCount',name:'maxCount'},
            { data: 'durationCount',name:'durationCount'},
            { data: 'period_start',name:'period_start'},
            { data: 'period_end',name:'period_end'},
            { data: 'status', name: 'status'},
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ], 'admin/leave-set', 'Leave Set');
    });
</script>
@endsection
