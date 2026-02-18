@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6">
             <h4 class="py-3 mb-2"><span class="text-muted fw-light">Batches /</span> All </h4>
        </div>
        
        <div class="col-md-2">
          <a class="btn btn-info" href="{{url('admin/configurations')}}"  style="float:right;"> Configurations</a>  
        </div>
        <div class="col-md-4">
        <a class="btn btn-info" href="{{route('batches.create')}}"  style="float:right;"> Add New </a>  
        </div>

    </div>
   

    <!-- customers List Table -->
    <div class="card">
        <div class="row">
            <div class="col-md-6" >
            </div>
            <div class="col-md-4" >
                        
            </div>
            <div class="col-md-2" >
            </div>
        </div>
        <div class="card-datatable table-responsive">
            <table id="branchTable"  class="datatables-customers table border-top">
            <thead>
                <tr>            
                <th>#</th>
                <th>Batch</th>
                <th>Start Date</th>   
                <th>End Date</th>                               
                <th>Status</th>                       
                <th class="text-nowrap">Action</th>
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
<script type="text/javascript">
  $(function () {
      // Set up AJAX for CSRF token
      $.ajaxSetup({
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
      });

      // Initialize the DataTable
      var table = $('#branchTable').DataTable({
          processing: true,
          serverSide: true,
          ajax: "{{ route('batches.index') }}", // Route for fetching data
          columns: [
              { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, // Auto-indexed row
              { data: 'batchName', name: 'batchName' },             
           
              { data: 'startDate', name: 'startDate' }, 
              { data: 'endDate', name: 'endDate' }, 
              { data: 'status', name: 'status' }, // Column for status
              { data: 'action', name: 'action', orderable: false, searchable: false } // Column for action buttons
          ]
      });
      
  });
</script>

@endsection
