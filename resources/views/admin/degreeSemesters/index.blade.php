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
            <li class="breadcrumb-item active" aria-current="page">Degree Semesters</li>

            <li class="ms-auto">
                <a href="javascript:history.back()" class="btn btn-sm btn-outline-secondary">
                    <i class="ti ti-arrow-left me-1"></i> Back
                </a>
            </li>
        </ol>
    </nav>
    <div class="row">
        <div class="col-md-12 m-1">
            <a class="btn btn-info" href="{{ route('degree-semesters.create') }}" style="float:right;">
                Add New
            </a>
        </div>


    </div>


    <!-- customers List Table -->
    <div class="row">
        <div class="col-xl-12 ">
            <div class="card">
                <div class="card-body">
                    <div class="card-datatable table-responsive pt-0">
                        <table class="datatables-basic table border-top" id="degreeSemesterTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Degree</th>
                                    <th>semester</th>
                                    <th>STATUS</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                               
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
$('#degreeSemesterTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ route('degree-semesters.index') }}",
    columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex' },
        { data: 'degree', name: 'degree' },
        { data: 'semester', name: 'semester' },
        { data: 'status', name: 'status', orderable: false, searchable: false },
        { data: 'action', name: 'action', orderable: false, searchable: false },
    ]
});


</script>
@endsection
