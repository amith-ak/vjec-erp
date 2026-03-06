@extends('layouts.stock.app') 
@section('content')

<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header with Breadcrumb -->
    <div class="d-flex justify-content-between align-items-center  mb-4">
        <div>
            <h4 class="fw-bold mb-0">Asset Types</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Asset Types</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('asset-types.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1">+</i> Add New Asset Type
        </a>

    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Asset Types Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Asset Types List</h5>
        </div>
        <div class="card-datatable table-responsive">
            <table class="datatables-asset-types table border-top">
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Asset Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($assetTypes as $index => $type)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $type->name }}</td>
                        <td>
                            @if($type->status == 'active')
                                <span class="badge bg-label-success">Active</span>
                            @else
                                <span class="badge bg-label-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <!-- Edit Button -->
                            <a href="{{ route('asset-types.edit', $type->id) }}" 
                               class="btn btn-sm btn-warning me-1">
                                <i class="icon-base ti tabler-edit">Edit</i>
                            </a>
                            
                            <!-- Delete Form -->
                            <form action="{{ route('asset-types.destroy', $type->id) }}" 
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
    $('.datatables-asset-types').DataTable({
        pageLength: 10,
        responsive: true,
        order: [[0, 'asc']], 
        language: {
            search: 'Search Asset Types:',
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_ to _END_ of _TOTAL_ asset types',
            infoEmpty: 'Showing 0 to 0 of 0 asset types',
            infoFiltered: '(filtered from _MAX_ total asset types)',
            zeroRecords: 'No matching asset types found'
        }
    });
});
</script>
@endpush