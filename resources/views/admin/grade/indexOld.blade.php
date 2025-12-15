@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8">
             <h4 class="py-3 mb-2"><span class=" fw-light">Grade /</span> All </h4>
        </div>
        <div class="col-md-4">
        <a class="btn btn-info" href="{{route('grades.create')}}"  style="float:right;"> Add New </a>  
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
            <table id="gradeTable"  class="datatables-customers table border-top">
            <thead>
                <tr>            
                <th>#</th>
                <th>Title</th> 
                <th>code</th>    
                <th>Minimum Salary</th> 
                <th>Maximum Salary</th>    
                <th> Bonus Eligibility</th>  
                <th> Benefits</th>            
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
      var table = $('#gradeTable').DataTable({
          processing: true,
          serverSide: true,
          ajax: "{{ route('grades.index') }}", // Route for fetching data
          columns: [
              { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, // Auto-indexed row
              { data: 'grade_name', name: 'grade_name' }, // Column for title (make sure it matches the field in the database)
              { data: 'code', name: 'code' }, 
              { data: 'salary_min', name: 'salary_min' }, 
              { data: 'salary_max', name: 'salary_max' }, 
              { data: 'bonusEligibility', name: 'bonusEligibility' }, 
              { data: 'benefits', name: 'benefits' }, 
              { data: 'status', name: 'status' }, // Column for status
              { data: 'action', name: 'action', orderable: false, searchable: false } // Column for action buttons
          ]
      });

     
     

   
    

     
    

      
  });
</script>

@endsection
