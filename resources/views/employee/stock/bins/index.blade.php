@extends('layouts.stock.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header with Breadcrumb -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">Bins</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Bins</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('bins.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1">+</i> Add New Bin
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Bins Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Bins List</h5>
        </div>
        <div class="card-datatable table-responsive">
            <table class="datatables-bins table border-top">
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Bin</th>
                        <th>Rack</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bins as $index => $bin)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $bin->title }}</td>
                        <td>{{ $bin->rack->title ?? 'N/A' }}</td>
                        <td>
                            @if($bin->status == 'active')
                                <span class="badge bg-label-success">Active</span>
                            @else
                                <span class="badge bg-label-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <!-- Edit Button -->
                            <a href="{{ route('bins.edit', $bin->id) }}" 
                               class="btn btn-sm btn-warning me-1">
                                <i class="icon-base ti tabler-edit">Edit</i>
                            </a>
                            
                            <!-- Delete Form -->
                            <form action="{{ route('bins.destroy', $bin->id) }}" 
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
    $('.datatables-bins').DataTable({
        pageLength: 10,
        responsive: true,
        order: [[0, 'asc']], 
        language: {
            search: 'Search Bins:',
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_ to _END_ of _TOTAL_ bins',
            infoEmpty: 'Showing 0 to 0 of 0 bins',
            infoFiltered: '(filtered from _MAX_ total bins)',
            zeroRecords: 'No matching bins found'
        }
    });
});
</script>
@endpush