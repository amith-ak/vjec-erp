@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ url('admin/configurations') }}">
                    <i class="fa-solid fa-house-crack"></i> Dashboard
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page"> Branch</li>

            <li class="ms-auto">
                <a href="javascript:history.back()" class="btn btn-sm btn-outline-secondary">
                    <i class="ti ti-arrow-left me-1"></i> Back
                </a>
            </li>
        </ol>
    </nav>
    <div class="row">
        <div class="col-md-12 m-1 ">
            <a class="btn btn-info" href="{{route('branches.create')}}" style="float:right;"> Add New </a>
        </div>

    </div>


    <!-- customers List Table -->
    <div class="row">
        <div class="col-xl-12 ">
            <div class="card">
                <div class="card-body">
                    <div class="card-datatable table-responsive pt-0">
                        <table class="datatables-basic table border-top" id="branchesTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Code</th>
                                    <th>Established Date</th>
                                    <th>Degree</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($branches as $branch)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $branch->title }}</td>
                                    <td>{{ $branch->code }}</td>
                                    <td>{{ $branch->establishedDate }}</td>
                                    <td>{{ $branch->degree->title ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge {{ $branch->status ? 'bg-success' : 'bg-danger' }}">
                                            {{ $branch->status ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('branches.edit', $branch->id) }}"
                                            class="btn btn-sm btn-primary">Edit</a>

                                        <form action="{{ route('branches.destroy', $branch->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger"
                                                onclick="return confirm('Delete this branch?')">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">No branches found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



@endsection
@section('custom-scripts')
<script type="text/javascript">
$(document).ready(function () {
    $('#branchesTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,

        lengthChange: true,   // MUST be true
        info: false,          // hide "Showing X to Y..."

        pageLength: 20,
        lengthMenu: [10, 20, 50, 100], // 👈 IMPORTANT

        dom:
            "<'row mb-2'<'col-md-6'l><'col-md-6 d-flex justify-content-end'f>>" +
            "rt" +
            "<'row mt-2'<'col-md-6'i><'col-md-6 d-flex justify-content-end'p>>",

        columnDefs: [
            { targets: [0, 3], orderable: false }
        ]
    });
});

</script>

@endsection