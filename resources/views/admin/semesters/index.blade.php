@extends('layouts.admin.app')
@section('content')
<style>
/* Fix blocked cursor & banned icon */
.switch {
    cursor: pointer !important;
}

.switch-input {
    pointer-events: auto !important;
    cursor: pointer !important;
}

.switch-toggle-slider {
    pointer-events: none !important;
}
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-custom-icon">
            <li class="breadcrumb-item">
                <a href="{{ url('admin/configurations') }}">Dashboard</a>
                <i class="breadcrumb-icon icon-base ti tabler-chevron-right align-middle icon-xs"></i>
            </li>
            <li class="breadcrumb-item active">
                <a href="javascript:void(0);">Semesters</a>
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
            <a class="btn btn-info" href="{{ route('semesters.create') }}" style="float:right;"> Add New </a>
        </div>

    </div>


    <!-- customers List Table -->
    <div class="row">
        <div class="col-xl-12 ">
            <div class="card">
                <div class="card-body">
                    <div class="card-datatable table-responsive pt-0">
                        <table class="datatables-basic table border-top" id="semestersTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>title</th>
                                    <th>code</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($semesters as $semester)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $semester->title }}</td>
                                    <td>{{ $semester->code }}</td>
                                  
                                    <td>
                                        <a href="{{ route('semesters.edit', $semester->id) }}"
                                            class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('semesters.destroy', $semester->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this Semester?')">Delete</button>
                                        </form>
                                    </td>

                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">No semesters found.</td>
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
@section('scripts')
<script>
$(document).ready(function() {
    $('#semestersTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,

        lengthChange: true,
        info: false,

        pageLength: 20,
        lengthMenu: [10, 20, 50, 100],

        // dom:
        //     "<'row mb-2'<'col-md-6'l><'col-md-6 text-end'f>>" +
        //     "rt" +
        //     "<'row mt-2'<'col-md-6'i><'col-md-6 text-end'p>>",

        columnDefs: [{
            targets: [0, 3],
            orderable: false
        }]
    });
});
</script>

@endsection