@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-custom-icon">
            <li class="breadcrumb-item">
                <a href="{{ url('admin/configurations') }}">Dashboard</a>
                <i class="breadcrumb-icon icon-base ti tabler-chevron-right align-middle icon-xs"></i>
            </li>
            <li class="breadcrumb-item active">
                <a href="javascript:void(0);">Academic Batches</a>
            </li>
            <li class="ms-auto">
                <a href="javascript:history.back()" class="btn btn-sm btn-outline-secondary">
                    <i class="icon-base ti tabler-arrow-left me-1"></i> Back
                </a>
            </li>
        </ol>
    </nav>
    <div class="row">
        <div class="col-md-12 m-1 ">
            <a class="btn btn-info" href="{{route('batches.create')}}" style="float:right;"> Add New </a>
        </div>

    </div>

    <!-- customers List Table -->
    <div class="row">
        <div class="col-xl-12 ">
            <div class="card">
                <div class="card-body">
                    <div class="card-datatable table-responsive pt-0">
                        <table class="datatables-basic table border-top" id="batchTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Scheme</th>
                                    <th>Batch</th>
                                    <th>Start date </th>
                                    <th>end date </th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($batches as $batch)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $batch->scheme->title ?? 'N/A' }}</td>

                                    <td>{{ $batch->title }}</td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($batch->startDate)->format('d-m-Y') }}
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($batch->endDate)->format('d-m-Y') }}
                                    </td>

                                    <td>
                                        @if($batch->status == 1)
                                        <span class="badge bg-success me-1">Active</span>
                                        @else
                                        <span class="badge bg-warning me-1">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('batches.edit', $batch->id) }}"
                                            class="btn btn-primary btn-sm">Edit</a>
                                        <a href="{{ route('batches.show', $batch->id) }}"
                                            class="btn btn-primary btn-sm ">View</a>
                                        <a href="{{ route('batches.tutors', $batch->id) }}"
                                            class="btn btn-primary btn-sm ">Tutors</a>
                                        <form action="{{ route('batches.destroy', $batch->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this Batch?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
@section('scripts')
<script>
$(document).ready(function() {
    $('#batchTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        info: true,
        pageLength: 20,
        lengthMenu: [10, 20, 50, 100], // 👈 IMPORTANT

        columnDefs: [{
            targets: [0, 3],
            orderable: false
        }]
    });
});
</script>
@endsection