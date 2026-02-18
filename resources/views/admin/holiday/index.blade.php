@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8">
            <h4 class="py-3 mb-2"><span class="fw-light">Holidays /</span> All </h4>
        </div>
        <div class="col-md-4">      
            <div class="d-flex justify-content-end gap-2">
                <a class="btn btn-primary" href="{{ route('holiday.calendar') }}">
                    <i class="ti ti-calendar"></i> Calendar View
                </a>
                <a class="btn btn-info" href="{{ route('holiday.create') }}">
                    <i class="ti ti-plus"></i> Add New
                </a>
            </div>
        </div>
    </div>

    <!-- Holiday List Table -->
    <div class="card">
        <div class="card-datatable table-responsive">
            <table id="holidayTable" class="datatables-customers table border-top">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>From Date</th>
                        <th>To Date</th>
                        <th>Recurring</th>
                        <th>Type</th>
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
      var table = $('#holidayTable').DataTable({
          processing: true,
          serverSide: true,
          ajax: "{{ route('holiday.index') }}", 
          columns: [
              { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
              { data: 'title', name: 'title' },
              { data: 'start_date', name: 'start_date' },
              { data: 'end_date', name: 'end_date' },
              { data: 'recurring', name: 'recurring' },
              { data: 'type', name: 'type' },
              { data: 'status', name: 'status', orderable: false, searchable: false }, // Server-rendered HTML
              { data: 'action', name: 'action', orderable: false, searchable: false }
          ]
      });
  });
</script>
@endsection
