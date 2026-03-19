@extends('layouts.stock.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Header with Breadcrumb -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">Tax Titles</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Tax Titles</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('tax-titles.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1">+</i> Add New Tax Title
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Tax Titles Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Tax Titles List</h5>
        </div>
        <div class="card-datatable table-responsive">
            <table class="datatables-taxes table border-top">
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Title</th>
                        <th>Percentage (%)</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($taxes as $index => $tax)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $tax->title }}</td>
                        <td>{{ $tax->percentage }}</td>
                        <td>
                            @if($tax->status == 'active')
                                <span class="badge bg-label-success">Active</span>
                            @else
                                <span class="badge bg-label-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <!-- Edit Button -->
                            <a href="{{ route('tax-titles.edit', $tax->id) }}" 
                               class="btn btn-sm btn-warning me-1">
                                <i class="icon-base ti tabler-edit">Edit</i>
                            </a>
                            
                            <!-- Delete Form -->
                            <form action="{{ route('tax-titles.destroy', $tax->id) }}" 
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
    $('.datatables-taxes').DataTable({
        pageLength: 10,
        responsive: true,
        order: [[0, 'asc']], 
        language: {
            search: 'Search Tax Titles:',
            lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_ to _END_ of _TOTAL_ tax titles',
            infoEmpty: 'Showing 0 to 0 of 0 tax titles',
            infoFiltered: '(filtered from _MAX_ total tax titles)',
            zeroRecords: 'No matching tax titles found'
        }
    });
});
</script>
@endpush