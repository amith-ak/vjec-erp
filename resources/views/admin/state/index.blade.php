@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8">
             <h4 class="py-3 mb-2"><span class="text-muted fw-light">States /</span> All </h4>
        </div>
        <div class="col-md-4">
        <a class="btn btn-info" href="{{route('state.create')}}"  style="float:right;"> Add New </a>  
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
            <table id="stateTable"  class="datatables-customers table border-top">
            <thead>
                <tr>            
                <th>#</th>
                <th>Country</th>
                <th>Title</th>   
                <th>Code</th>     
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
      var table = $('#stateTable').DataTable({
          processing: true,
          serverSide: true,
          ajax: "{{ route('state.index') }}", // Route for fetching data
          columns: [
              { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, // Auto-indexed row
              { data: 'country', name: 'viewCountry->title' },
              { data: 'title', name: 'title' },  // Column for title (make sure it matches the field in the database)
              { data: 'code', name: 'code' },              
              { data: 'status', name: 'status' }, // Column for status
              { data: 'action', name: 'action', orderable: false, searchable: false } // Column for action buttons
          ]
      });

      // Show the create new branch modal
     

     
      $('#openModal').click(function() {
        $('#ajaxModelexa').show();
    });

    // Close the modal
    $('.close').click(function() {
        $('#ajaxModelexa').hide();
        clearErrors(); // Optional: Clear errors when closing
    });
      // Save or update the employee type when the form is submitted
     

     
    

      
  });
</script>

@endsection
