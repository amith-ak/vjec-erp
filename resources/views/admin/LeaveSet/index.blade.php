@extends('layouts.admin.app') 
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8">
            <h4 class="py-3 mb-2"><span class="fw-light">Configuration / Leave Set Title / </span> All </h4>
        </div>
        <div class="col-md-4">
          <a class="btn btn-success" href="{{ route('leave-set.index') }}" style="float:left;"> Leave Set </a>
          <a class="btn btn-primary" href="{{ route('holiday-set.index') }}" style="float:left;"> Holiday Set </a>
         
            <a class="btn btn-info" href="{{ route('leave-set-title.create') }}" style="float:right;"> Add New </a>
        </div>
    </div>

   
    <div class="card">
        <div class="card-datatable table-responsive">
            <table id="LeaveSetTitleTable" class="datatables-customers table border-top">
                <thead>
                    <tr>            
                        <th>#</th>
                        <th>Title</th>                                    
                        <th>Status</th>                       
                        <th class="text-nowrap">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="addNewShift" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-simple modal-add-new-address">
                  <div class="modal-content p-3 p-md-5">
                    <div class="modal-body">
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      <div class="text-center mb-4">
                        <h3 class="address-title mb-2">Assign Shift</h3>
                      </div>
                      <form id="addNewShiftForm" action="{{route('assignedShift.store')}}" class="row g-3" method="POST" enctype="multipart/form-data">                       
                        <div class="row">
                            @csrf
                                @if ($errors->any())
                                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                        <strong>Whoops!</strong> Please fix the following errors:
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                @endif

                            <div class="col mb-3">
                                <input type="hidden" name="titleId" value="" id="titleId">
                                <label for="session_id" class="form-label">Work Session</label>
                                <select name="session_id" id="session_id" class="form-control"  >
                                    <option value="">Select One</option>
                                    @foreach ($workSessions as $workSession)
                                        <option value="{{ $workSession->id }}" {{ old('session_id') == $workSession->id ? 'selected' : '' }}>
                                            {{ $workSession->title }}( {{Carbon\Carbon::parse($workSession->inTime)->format('h:i A') }} -  {{ Carbon\Carbon::parse($workSession->outTime)->format('h:i A') }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-12 text-center">
                          <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
                          <button
                            type="reset"
                            class="btn btn-label-secondary"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                            Cancel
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
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Initialize the DataTable
        var table = $('#LeaveSetTitleTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('leave-set-title.index') }}", 
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'title', name: 'title' },
                { data: 'status', name: 'status' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
        });
    </script>
    <script>
         function getTitle(id) {
            console.log("Selected Title ID: ", id);
            // Example: Update hidden input or modal fields
            document.querySelector('#titleId').value = id;
        }
    </script>
    <script>
        $(document).ready(function () { 
           
             

        function checkSelection() 
        {
            const sessionId = $('#session_id').val(); // Get the value of the dropdown

            if (!sessionId) {
                // Show the modal if no value is selected
                $('#addNewShift').modal('show');
            }
           
        }
        
   

    // Trigger the check on form submission or button click
    $('#addNewShiftForm').on('submit', function (e) {
       // e.preventDefault(); // Prevent form submission
        checkSelection(); // Check selection
    });

    // Alternatively, you can trigger this check on another event, e.g., a button click
    $('#checkButton').on('click', function () {
        checkSelection();
    });
});

    </script>

@endsection
