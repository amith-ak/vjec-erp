@extends('layouts.admin.app') 
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8">
            <h4 class="py-3 mb-2"><span class="fw-light">Configuration /Work sessions / </span> All </h4>
        </div>
        <div class="col-md-4">
            <a class="btn btn-primary" href="{{ route('work-sessions.create') }}" style="float:left;"> Add New </a>       
        </div>
    </div>

    <!-- Policy Type List Table -->
    <div class="card">
        <div class="card-datatable table-responsive">
            <table id="workSessionTable" class="datatables-customers table border-top">
                <thead>
                    <tr>            
                        <th>#</th>
                        <th>Title</th>    
                        <th>In Time</th> 
                        <th>Out Time</th>   
                        <th>Half Day Time</th>         
                        <th>One Hour Time</th>  
                        <th>Two Hour Time</th>                                    
                        <th>Status</th>                       
                        <th class="text-nowrap">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

   
</div>
@endsection

@section('custom-scripts')
    <script type="text/javascript">
    $(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Initialize the DataTable
        var table = $('#workSessionTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('work-sessions.index') }}", 
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'title', name: 'title' },
                { data: 'inTime', name: 'inTime' },
                { data: 'outTime', name: 'inTime' },
                { data: 'halfDay', name: 'halfDay' },
                { data: 'oneHrTime', name: 'oneHrTime' },
                { data: 'twoHrTime', name: 'twoHrTime' },
                { data: 'status', name: 'status' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
        });
    </script>

@endsection
