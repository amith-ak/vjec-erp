@extends('layouts.admin.app')  

@section('content')

<style>
    .action-buttons .btn {
    margin-bottom: 5px; /* Add spacing between buttons */
}

</style>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8">
            <h4 class="py-3 mb-2"><span class="fw-light">Policies /</span> All </h4>
        </div>
        <div class="col-md-4">
            <a class="btn btn-info" href="{{ route('policies.create') }}" style="float:right;"> Add New</a>
        </div>
    </div>

    <!-- Policy List Table -->
    <div class="card">
        <div class="card-datatable table-responsive">
            <table id="policyTable" class="datatables-customers table border-top">
                <thead>
                    <tr>            
                        <th>#</th>
                        <th>Policy Type</th>
                        <th>Policy</th>
                        <th>Status</th>                       
                        <th class="text-nowrap">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div class="modal fade" id="ajaxModelPolicy" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modelHeading"></h4>
                </div>
                <div class="modal-body">
                    <form id="policyForm" name="policyForm" class="form-horizontal">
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
                        
                        <div class="form-group">
                            <label for="policy_type" class="col-sm-4 control-label">Policy Type</label>
                            <div class="col-sm-12">
                                <select class="form-control" id="policy_type" name="policy_type" required>
                                    <!-- Populate options from backend -->
                                </select>
                                <div class="error" id="policyTypeError"></div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="policy" class="col-sm-4 control-label">Policy</label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" id="policy" name="policy" placeholder="Enter Policy" required>
                                <div class="error" id="policyError"></div>
                            </div>
                        </div>
                        
                        <br>
                        <div class="col-sm-offset-2 col-sm-10">
                            <button type="submit" class="btn btn-primary" id="savePolicy" value="create-policy">Save Policy</button>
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
      var table = $('#policyTable').DataTable({
          processing: true,
          serverSide: true,
          ajax: "{{ route('policies.index') }}", 
          columns: [
              { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
              { data: 'policy_type', name: 'policy_type' },
              { data: 'policy', name: 'policy' },
              { data: 'status', name: 'status' },
              { data: 'action', name: 'action', orderable: false, searchable: false }
          ]
      });

      // Save or update the policy when the form is submitted
      $('#savePolicy').click(function (e) {
          e.preventDefault();
          $(this).html('Saving...');

          $.ajax({
              data: $('#policyForm').serialize(),
              url: "{{ route('policies.store') }}", 
              type: "POST",
              dataType: 'json',
              success: function (data) {
                  $('#policyForm').trigger("reset");
                  $('#ajaxModelPolicy').modal('hide');
                  table.draw(); 
                  $('#savePolicy').html('Save Policy');
              },
              error: function(data) {
                  if (data.status === 422) {
                      const errors = data.responseJSON.errors;
                      if (errors.policy_type) {
                          $('#policyTypeError').text(errors.policy_type[0]);
                      }
                      if (errors.policy) {
                          $('#policyError').text(errors.policy[0]);
                      }
                      $('#ajaxModelPolicy').show();
                  } else {
                      console.log('An error occurred:', data);
                  }
              }
          });
      });
  });
</script>
@endsection
