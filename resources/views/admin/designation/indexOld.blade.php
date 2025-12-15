@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8">
             <h4 class="py-3 mb-2"><span class=" fw-light">Designation /</span> All </h4>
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
                <th>Grade</th>   
                <th>Employee category</th>   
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
              { data: 'title', name: 'title' }, // Column for title (make sure it matches the field in the database)
             
              { data: 'grade', name: 'viewGrade->grade_name' },
              { data: 'employeeType_id', name: 'viewEmployeeType->title' },
              { data: 'experience_required', name: 'experience_required' }, 
              { data: 'description', name: 'description' }, 
              { data: 'status', name: 'status' }, // Column for status
              { data: 'action', name: 'action', orderable: false, searchable: false } // Column for action buttons
          ]
      });

      // Show the create new branch modal
      $('#createNewBranch').click(function () {
          $('#savedata').val("create-branch");
          $('#id').val('');
          $('#branchForm').trigger("reset");
          $('#modelHeading').html("Create Branch");
          $('#ajaxModelexa').modal('show');
      });

      // Show the edit modal and populate the form with the current employee type data
      $('body').on('click', '.editBranch', function () {
          var id = $(this).data('id');
          $.get("{{ route('branches.index') }}" +'/' + id +'/edit', function (data) {
              $('#modelHeading').html("Update Branch");
              $('#savedata').val("edit-branch");
              $('#ajaxModelexa').modal('show');
              $('#id').val(data.id);
              $('#title').val(data.title);
              $('#code').val(data.code);
              $('#establishedDate').val(data.establishedDate);
             
          })
      });
      $('#openModal').click(function() {
        $('#ajaxModelexa').show();
    });

    // Close the modal
    $('.close').click(function() {
        $('#ajaxModelexa').hide();
        clearErrors(); // Optional: Clear errors when closing
    });
      // Save or update the employee type when the form is submitted
      $('#savedata').click(function (e) {
          e.preventDefault();
          $(this).html('Saving...');

          $.ajax({
              data: $('#typeForm').serialize(),
              url: "{{ route('branches.store') }}", // Update this route as per your store method
              type: "POST",
              dataType: 'json',
              success: function (data) {
                  $('#typeForm').trigger("reset");
                  $('#ajaxModelexa').modal('hide');
                  table.draw(); // Reload the DataTable
                  $('#savedata').html('Save Type');
              },
            //   error: function (data)
            //    {
            //       console.log('Error:', data);
            //       $('#savedata').html('Save Type');
            //   }
              error: function(data) {
                if (data.status === 422) { // Validation error
                    const errors = data.responseJSON.errors;
                  
                    if (errors.title) {
                        $('#titleError').text(errors.title[0]); // Show the first error message
                    }
                    if (errors.code) {
                        $('#codeError').text(errors.title[1]); // Show the first error message
                    }
                    if (errors.establishedDate) {
                        $('#dateError').text(errors.title[2]); // Show the first error message
                    }
                  
                    $('#ajaxModelexa').show(); // Ensure the modal is shown
                } else {
                    console.log('An error occurred:', data);
                }
            }
          });
      });

     
    

      
  });
</script>

@endsection
