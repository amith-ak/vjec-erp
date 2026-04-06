@extends('layouts.admin.app')
@section('content')

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">

                <li class="breadcrumb-item">
                    <a href="{{ url('admin/configurations') }}">
                        <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    Correlations
                </li>
            </ol>
        </nav>
        <a href="{{ url('admin/configurations') }}" class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i>Back
        </a>
    </div>


    <div class="row">
        <div class="col-md-12 m-1 ">
            <a class="btn btn-info text-white float-end" data-bs-toggle="offcanvas" data-bs-target="#addCorrelationCanvas">
                Add New
            </a>
        </div>

    </div>

    <div class="offcanvas offcanvas-end {{ $errors->any() ? 'show' : '' }}" id="addCorrelationCanvas" tabindex="-1"
        style="{{ $errors->any() ? 'visibility:visible;' : '' }}">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title">Add Correlation </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">
            <form action="{{ route('correlations.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="col-12">
                    <label class="form-label">Value</label>
                    <input type="text" id="value" class="form-control" name="value">
                </div>

                <div class="col-12">
                    <label class="form-label">correlation</label>
                    <input type="text" name="correlation" id="correlation" class="form-control">
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Back</button>
                    <button type="submit" class="btn btn-primary ">Save</button>
                </div>

            </form>
        </div>

    </div>

    <div class="row">
        <div class="col-xl-12 ">
            <div class="card">
                <div class="card-body">
                    <div class="card-datatable table-responsive pt-0">
                        <table class="datatables-basic table border-top" id="correlationTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Value</th>
                                    <th>Correlation</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($correlations as $c)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $c->value }}</td>
                                    <td>{{ $c->correlation }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-warning editCorrelation"
                                            data-id="{{ $c->id }}">
                                            Edit
                                        </button>

                                        <form action="{{ route('correlations.destroy', $c->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm deleteBtn">Delete</button>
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
<div class="offcanvas offcanvas-end" id="editCorrelationCanvas" tabindex="-1">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title">Update Correlation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
        <form id="editCorrelationForm" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Value</label>
                <input type="text" id="edit_value" name="value" class="form-control">
            </div>

            <div class="mb-3">
                <label>Correlation</label>
                <input type="text" id="edit_correlation" name="correlation" class="form-control">
            </div>

            <div class="d-flex justify-content-end gap-2 mt-3">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Cancel</button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>


@endsection
@section('custom-scripts')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>

<script type="text/javascript">
    $(document).ready(function() {
        $('#correlationTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,

            lengthChange: true, // MUST be true
            info: false, // hide "Showing X to Y..."

            pageLength: 20,
            lengthMenu: [10, 20, 50, 100], // 👈 IMPORTANT

            dom: "<'row mb-2'<'col-md-6'l><'col-md-6 d-flex justify-content-end'f>>" +
                "rt" +
                "<'row mt-2'<'col-md-6'i><'col-md-6 d-flex justify-content-end'p>>",

            columnDefs: [{
                targets: [0, 3],
                orderable: false
            }]
        });
    });

    $(document).on('click', '.editCorrelation', function() {

        const id = $(this).data('id');

        fetch(`/admin/correlations/${id}/edit`)
            .then(res => {
                if (!res.ok) {
                    throw new Error('Request failed');
                }
                return res.json();
            })
            .then(data => {

                //  FIXED HERE
                $('#edit_value').val(data.value);
                $('#edit_correlation').val(data.correlation);

                // set form action
                $('#editCorrelationForm').attr('action', `/admin/correlations/${id}`);

                // open offcanvas
                const offcanvas = new bootstrap.Offcanvas(document.getElementById('editCorrelationCanvas'));
                offcanvas.show();
            })
            .catch(err => {
                console.error(err);
                alert('Failed to load data');
            });

    });

    $(document).on('click', '.deleteBtn', function(e) {
        e.preventDefault();

        let form = $(this).closest('form');
        let url = form.attr('action');

        // First confirmation
        Swal.fire({
            title: 'Are you sure?',
            text: "Do you want to delete this Correlation?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete',
            cancelButtonText: 'Cancel',

            reverseButtons: true,
            buttonsStyling: false,
            customClass: {
                confirmButton: 'btn btn-danger',
                cancelButton: 'btn btn-secondary me-2'
            }
        }).then((result) => {

            if (result.isConfirmed) {

                //  First API call (normal delete check)
                $.ajax({
                    url: url,
                    type: "POST",
                    data: form.serialize(),

                    success: function(res) {

                        //  If correlation is already used
                        if (res.used) {

                            Swal.fire({
                                title: 'Already Used!',
                                text: res.message,
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonText: 'Delete anyway',
                                cancelButtonText: 'Cancel'
                            }).then((force) => {

                                if (force.isConfirmed) {

                                    // Force delete
                                    $.ajax({
                                        url: url,
                                        type: "POST",
                                        data: form.serialize() + '&force=1',

                                        success: function(res) {
                                            Swal.fire({
                                                icon: 'success',
                                                title: 'Deleted!',
                                                text: res.message
                                            });

                                            // Refresh table or remove row
                                            location.reload();
                                        }
                                    });

                                }
                            });

                        } else {
                            // Normal delete success
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: res.message
                            });

                            location.reload();
                        }
                    },

                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Something went wrong.'
                        });
                    }
                });
            }
        });
    });
</script>

@endsection