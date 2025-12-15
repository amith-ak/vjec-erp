@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8">
             <h4 class="py-3 mb-2"><span class="text-muted fw-light">Employee Types /</span> All </h4>
        </div>
        <div class="col-md-4">
        <a class="btn btn-info" href="javascript:void(0)" id="createNewType" style="float:right;"> Add New </a>  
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
            <table id="employeeTypesTable"  class="datatables-customers table border-top">
            <thead>
                <tr>            
                <th>#</th>
                <th>Type</th>   
                <th>Category</th>                       
                <th>Status</th>                       
                <th class="text-nowrap">Action</th>
                </tr>
            </thead>
            <tbody>
            
            </tbody>
            </table>
        </div>
    
    
    </div>
    <div class="modal fade" id="ajaxModelexa" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modelHeading"></h4>
                </div>
                <div id="responseMessage"></div>
                <div class="modal-body">
                    <form id="typeForm" name="typeForm" class="form-horizontal">
                    {{csrf_field()}}
                        @if ($errors->any())
                            <div class="alert alert-warning" role="alert">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    <input type="hidden" name="id" id="id">
                        <div class="form-group">
                            <label for="title" class="col-sm-2 control-label">Title</label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" id="title" name="title" placeholder="Enter Type" value="" required >
                                <div class="error" id="titleError"></div>
                            </div>
                        </div>
                        <div class="form-group">
                        <label class="form-label" for="category">Category</label>
                            <select
                                id="form-repeater-1-1" class="select2 form-select"
                                data-style="btn-transparent"
                                data-icon-base="ti"
                                data-tick-icon="ti-check text-white"
                                name="category"
                                > 
                                <option value="" @if(old('category') == "") selected @endif>Select one</option>
                                <option value="academic" @if(old('category') == "academic") selected @endif >Academic</option>
                                <option value="non_academic" @if(old('category') == "non_academic") selected @endif>Non Academic</option>
                            
                            </select>
                            <div class="error" id="categoryError"></div>

                        </div>
        
                    <br>
                        <div class="col-sm-offset-2 col-sm-10">
                        <button type="submit" class="btn btn-primary" id="savedata" value="create-type">Save Type
                        </button>
                        </div>
                    </form>
                </div>
            </div>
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
      var table = $('#employeeTypesTable').DataTable({
          processing: true,
          serverSide: true,
          ajax: "{{ route('employeeTypes.index') }}", // Route for fetching data
          columns: [
              { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, // Auto-indexed row
              { data: 'title', name: 'title' }, // Column for title (make sure it matches the field in the database)
              { data: 'category', title: 'category', defaultContent: 'N/A' },              
              { data: 'status', name: 'status' }, // Column for status
              { data: 'action', name: 'action', orderable: false, searchable: false } // Column for action buttons
          ]
      });

      // Show the create new employee type modal
      $('#createNewType').click(function () {
          $('#savedata').val("create-type");
          $('#id').val('');
          $('#typeForm').trigger("reset");
          $('#modelHeading').html("Create New Employee Type");
          $('#ajaxModelexa').modal('show');
      });

      // Show the edit modal and populate the form with the current employee type data
      $('body').on('click', '.editType', function () {
          var id = $(this).data('id');
          $.get("{{ route('employeeTypes.index') }}" +'/' + id +'/edit', function (data) {
              $('#modelHeading').html("Update Employee Type");
              $('#savedata').val("edit-type");
              $('#ajaxModelexa').modal('show');
              $('#id').val(data.id);
              $('#title').val(data.title);
              $('#category').val(data.category);
           
             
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
              url: "{{ route('employeeTypes.store') }}", // Update this route as per your store method
              type: "POST",
              dataType: 'json',
              success: function (data) {
                  $('#typeForm').trigger("reset");
                  $('#ajaxModelexa').modal('hide');
                  table.draw(); // Reload the DataTable
                  $('#savedata').html('Save Type');
              },
           
            error: function(xhr) {
                // Handle error response
                var errors = xhr.responseJSON;
                if (errors.error) {
                    $('#responseMessage').html('<div class="alert alert-danger">' + errors.error + '</div>');
                } else if (errors.errors) {
                    // Handle validation errors
                    var errorHtml = '<ul>';
                    $.each(errors.errors, function(key, error) {
                        errorHtml += '<li>' + error + '</li>';
                    });
                    errorHtml += '</ul>';
                    $('#responseMessage').html('<div class="alert alert-danger">' + errorHtml + '</div>');
                }
            }
          });
      });

     
    

      
  });
</script>

@endsection
