@extends('layouts.stock.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header with Breadcrumb -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">Measurements</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Measurements</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('measurements.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1">+</i> Add New Measurement
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Measurements Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Measurements List</h5>
        </div>
        <div class="card-datatable table-responsive">
            <table class="datatables-measurements table border-top">
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Title</th>
                        <th>Code</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($measurements as $index => $measurement)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $measurement->title }}</td>
                        <td>{{ $measurement->code }}</td>
                        <td>
                            @if($measurement->status == 'active')
                                <span class="badge bg-label-success">Active</span>
                            @else
                                <span class="badge bg-label-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <!-- Edit Button -->
                            <a href="{{ route('measurements.edit', $measurement->id) }}" 
                               class="btn btn-sm btn-warning me-1">
                                <i class="icon-base ti tabler-edit">Edit</i>
                            </a>
                            
                            <!-- Delete Form -->
                            <form action="{{ route('measurements.destroy', $measurement->id) }}" 
                                  method="POST" 
                                  class="d-inline"
                                  onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="icon-base ti tabler-trash">Delete</i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>

<script>
$(function() {
    $('.datatables-measurements').DataTable({
        pageLength: 10,
        responsive: true,
        order: [[0, 'asc']], 
        language: {
            search: 'Search Measurements:',
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_ to _END_ of _TOTAL_ measurements',
            infoEmpty: 'Showing 0 to 0 of 0 measurements',
            infoFiltered: '(filtered from _MAX_ total measurements)',
            zeroRecords: 'No matching measurements found'
        }
    });
});
</script>
@endpush