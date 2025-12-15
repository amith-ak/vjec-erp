@extends('layouts.admin.app') 
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8">
            <h4 class="py-3 mb-2"><span class="fw-light">Leave Types /</span> All </h4>
        </div>
        <div class="col-md-4">
            <a class="btn btn-info" href="{{ route('leave-types.create') }}" style="float:right;"> Add New </a>
        </div>
    </div>

    <!-- Leave Type List Table -->
    <div class="card">
        <div class="card-datatable table-responsive">
            <table id="leaveTable" class="datatables-customers table border-top">
                <thead>
                    <tr>            
                        <th>#</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Code</th>
                        <th>Status</th>                       
                        <th class="text-nowrap">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div class="modal fade" id="ajaxModelexa" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modelHeading"></h4>
                </div>
                <div class="modal-body">
                    <form id="leaveForm" name="leaveForm" class="form-horizontal">
                        {{ csrf_field() }}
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
                        
                        <!-- Title Field -->
                        <div class="form-group">
                            <label for="title" class="col-sm-2 control-label">Title</label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" id="title" name="title" placeholder="Enter Type" value="" required>
                                <div class="error" id="titleError"></div>
                            </div>
                        </div>
                        
                        <!-- Type Field -->
                        <div class="form-group">
                            <label for="type" class="col-sm-2 control-label">Type</label>
                            <div class="col-sm-12">
                                <select class="form-control" id="type" name="type" required>
                                    <option value="paid">Paid</option>
                                    <option value="non_paid">Non-Paid</option>
                                </select>
                            </div>
                        </div>

                        <!-- Code Field -->
                        <div class="form-group">
                            <label for="code" class="col-sm-2 control-label">Code</label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" id="code" name="code" placeholder="Enter Code" value="" required>
                            </div>
                        </div>

                        <br>
                        <div class="col-sm-offset-2 col-sm-10">
                            <button type="submit" class="btn btn-primary" id="savedata" value="create-leave">Save Leave Type</button>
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
      $.ajaxSetup({
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
      });

      // Initialize the DataTable
      var table = $('#leaveTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('leave-types.index') }}", 
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'title', name: 'title' },
            { data: 'type', name: 'type' },  // This matches the 'type' column returned by the server
            { data: 'code', name: 'code' },
            { data: 'status', name: 'status' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });


      // Save or update the leave type when the form is submitted
      $('#savedata').click(function (e) {
          e.preventDefault();
          $(this).html('Saving...');

          $.ajax({
              data: $('#leaveForm').serialize(),
              url: "{{ route('leave-types.store') }}", 
              type: "POST",
              dataType: 'json',
              success: function (data) {
                  $('#leaveForm').trigger("reset");
                  $('#ajaxModelexa').modal('hide');
                  table.draw(); 
                  $('#savedata').html('Save Leave Type');
              },
              error: function(data) {
                  if (data.status === 422) {
                      const errors = data.responseJSON.errors;
                      if (errors.title) {
                          $('#titleError').text(errors.title[0]);
                      }
                      $('#ajaxModelexa').show();
                  } else {
                      console.log('An error occurred:', data);
                  }
              }
          });
      });
  });
</script>
@endsection
