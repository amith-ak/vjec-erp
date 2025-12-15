@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8">
             <h4 class="py-3 mb-2"><span class="text-muted fw-light">Designations /</span> All </h4>
        </div>
        <div class="col-md-4">
        <a class="btn btn-info" href="{{route('designation.create')}}"  style="float:right;"> Add New </a>  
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
            <table id="designationTable"  class="datatables-customers table border-top">
            <thead>
                <tr>            
                <th>#</th>               
                <th>Title</th>
                <th>Category</th>   
                <th>Grade</th>   
                <th>Experience Required</th>   
                <th>Description</th>                    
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
      var table = $('#designationTable').DataTable({
          processing: true,
          serverSide: true,
          ajax: "{{ route('designation.index') }}", // Route for fetching data
          columns: [
              { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, // Auto-indexed row
             
              { data: 'title', name: 'title' },  // Column for title (make sure it matches the field in the database)
              { data: 'employeeType_id', name: 'viewEmployeeType->title' },
              { data: 'grade_id', name: 'viewGrade->grade_name' },
              { data: 'experience_required', name: 'experience_required' }, 
              { data: 'description', name: 'description' }, 
              { data: 'status', name: 'status' }, // Column for status
              { data: 'action', name: 'action', orderable: false, searchable: false } // Column for action buttons
          ]
      });

     
    
   
    
     
    

      
  });
</script>

@endsection
