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

    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">

                <li class="breadcrumb-item">
                    <a href="{{ url('admin/configurations') }}">
                        <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    Department
                </li>
            </ol>
        </nav>
        <a href="{{ url('admin/configurations') }}" class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i>Back
        </a>
    </div>

    <div class="row">
        <div class="col-md-12 m-1 ">
            <a class="btn btn-info text-white float-end" data-bs-toggle="offcanvas" data-bs-target="#addDeptCanvas">
                Add New
            </a>
        </div>
    </div>


    <div class="offcanvas offcanvas-end {{ $errors->any() ? 'show' : '' }}" id="addDeptCanvas" tabindex="-1"
        style="{{ $errors->any() ? 'visibility:visible;' : '' }}">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title">Add Department</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">

            <form action="{{ route('department.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label">Title<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" value="{{old('title')}}" required>

                    @error('title')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="code" class="form-label">Department code<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="code" name="code" value="{{old('code')}}" required>
                    @error('code')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="code" class="form-label">Branch </label>
                    <select class="form-control select2Basic js-example-basic-single " name="branch_id" id="branch_id">
                        <option value="0">--Select Branch--</option>

                        @foreach($branches as $branch)
                        <option value="{{$branch->id}}" @if(old('branch_id')==$branch->id) selected
                            @endif>{{$branch->title}}</option>
                        @endforeach
                    </select>
                    @if ($errors->has('branch_id'))
                    <span class="help-block">
                        <small style="color: red;">{{ $errors->first('branch_id') }}</small>
                    </span>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="branch" class="form-label">Established date<span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="establishedDate" name="establishedDate"
                        value="{{old('establishedDate')}}">
                    @error('establishedDate')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="location" class="form-label">Location<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="location" name="location" value="{{old('location')}}">
                    @error('location')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Back</button>
                    <button type="submit" class="btn btn-primary me-2">Save</button>
                </div>

            </form>
        </div>
    </div>
    @if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show">
        {{ session('warning') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    <div class="row">
        <div class="col-xl-12 ">
            <div class="card">
                <div class="card-body">
                    <div class="card-datatable table-responsive pt-0">
                        <table id="departTable" class="datatables-basic table border-top">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Branch</th>
                                    <th>Code</th>
                                    <th>Established date</th>
                                    <th>Status</th>
                                    <th class="text-nowrap">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($departments as $dept)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>{{ $dept->title }}</td>

                                    <td>{{ $dept->viewBranch->title ?? 'N/A' }}</td>

                                    <td>{{ $dept->code }}</td>

                                    <td>{{ \Carbon\Carbon::parse($dept->establishedDate)->format('d-m-Y') }}</td>

                                    <td>
                                        <div class="d-inline-flex">
                                            <label class="switch switch-success gap-2 mb-0">
                                                <input type="checkbox" class="switch-input dept-toggle"
                                                    data-id="{{ $dept->id }}" data-target="status-{{ $dept->id }}"
                                                    {{ $dept->status ? 'checked' : '' }}>

                                                <span class="switch-toggle-slider">
                                                    <span class="switch-on"></span>
                                                    <span class="switch-off"></span>
                                                </span>

                                                <span id="status-{{ $dept->id }}"
                                                    class="switch-label {{ $dept->status ? 'text-success' : 'text-warning' }}">
                                                    {{ $dept->status ? 'Active' : 'Inactive' }}
                                                </span>
                                            </label>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex flex-wrap gap-1">

                                            <a href="{{ route('department.viewHead', $dept->id) }}"
                                                class="btn btn-info btn-sm">
                                                View
                                            </a>

                                            <a href="{{ route('department.head',$dept->id) }}"
                                                class="btn btn-warning btn-sm">
                                                Configure
                                            </a>

                                            <a href="{{ route('department.edit', $dept->id) }}"
                                                class="btn btn-primary btn-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('department.destroy', $dept->id) }}" method="POST"
                                                style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure you want to delete this department?')">
                                                    Delete
                                                </button>
                                            </form>

                                        </div>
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
    <div class="modal fade" id="ajaxModelexa" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modelHeading"></h4>
                </div>
                <div class="modal-body">
                    <form id="branchForm" name="branchForm" class="form-horizontal">
                        {{csrf_field()}}
                        @if ($errors->any())
                        <div class="alert alert-warning" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        <input type="hidden" name="id" id="id">
                        <div class="form-group">
                            <label for="title" class="col-sm-2 control-label">Title</label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" id="title" name="title" placeholder="Enter Type"
                                    value="" required>
                                <div class="error" id="titleError"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="code" class="col-sm-2 control-label">Code</label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" id="code" name="code" placeholder="Enter Code"
                                    value="" required>
                                <div class="error" id="codeError"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="establisheddate" class="col-sm-2 control-label">Established Date</label>
                            <div class="col-sm-12">
                                <input type="date" class="form-control" id="date" name="establishedDate"
                                    placeholder="Enter Date" value="" required>
                                <div class="error" id="dateError"></div>
                            </div>
                        </div>

                        <br>
                        <div class="col-sm-offset-2 col-sm-10">
                            <button type="submit" class="btn btn-primary" id="savedata" value="create-branch">Save
                                Branch
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('custom-scripts')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>

<script type="text/javascript">
$(function() {
    // Set up AJAX for CSRF token
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    document.addEventListener('change', function(e) {

        if (!e.target.classList.contains('dept-toggle')) return;

        const toggle = e.target;
        const deptId = toggle.dataset.id;
        const status = toggle.checked ? 1 : 0;
        const label = document.getElementById(toggle.dataset.target);

        // UI update
        label.textContent = status ? 'Active' : 'Inactive';
        label.classList.toggle('text-success', status === 1);
        label.classList.toggle('text-warning', status === 0);

        toggle.disabled = true;

        fetch("{{ route('department.toggleStatus') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute('content')
                },
                body: JSON.stringify({
                    id: deptId,
                    status: status
                })
            })
            .then(res => {
                if (!res.ok) throw new Error();
            })
            .catch(() => {
                // rollback UI
                toggle.checked = !status;
                label.textContent = status ? 'Inactive' : 'Active';
                label.classList.toggle('text-success', status === 0);
                label.classList.toggle('text-warning', status === 1);
                alert('Status not saved in database');
            })
            .finally(() => toggle.disabled = false);

    });

    // Initialize the DataTable

    var table;

    $(document).ready(function() {
        document.addEventListener('shown.bs.offcanvas', function(event) {
            const offcanvas = event.target;

            $(offcanvas).find('.select2Basic').select2({
                width: '100%',
                dropdownParent: $(offcanvas),
                allowClear: true,
            });
        });
        table = $('#departTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            lengthChange: true,
            info: false,
            pageLength: 20,
            lengthMenu: [10, 20, 50, 100],

            dom: "<'row mb-2'<'col-md-6'l><'col-md-6 d-flex justify-content-end'f>>" +
                "rt" +
                "<'row mt-2'<'col-md-6'i><'col-md-6 d-flex justify-content-end'p>>",
            columnDefs: [{
                targets: [0, 3],
                orderable: false
            }]
        });

    });
    // Show the create new branch modal
    $('#createNewBranch').click(function() {
        $('#savedata').val("create-branch");
        $('#id').val('');
        $('#branchForm').trigger("reset");
        $('#modelHeading').html("Create Branch");
        $('#ajaxModelexa').modal('show');
    });

    // Show the edit modal and populate the form with the current employee type data
    $('body').on('click', '.editBranch', function() {
        var id = $(this).data('id');
        $.get("{{ route('branches.index') }}" + '/' + id + '/edit', function(data) {
            $('#modelHeading').html("Update Branch");
            $('#savedata').val("edit-branch");
            $('#ajaxModelexa').modal('show');
            $('#id').val(data.id);
            $('#title').val(data.title);
            $('#code').val(data.code);
            $('#establishedDate').val(data.establishedDate);

        })
    });
    $('#openModal').click(function() {
        $('#ajaxModelexa').show();
    });

    // Close the modal
    $('.close').click(function() {
        $('#ajaxModelexa').hide();
        clearErrors(); // Optional: Clear errors when closing
    });
    // Save or update the employee type when the form is submitted
    $('#savedata').click(function(e) {
        e.preventDefault();
        $(this).html('Saving...');

        $.ajax({
            data: $('#typeForm').serialize(),
            url: "{{ route('branches.store') }}", // Update this route as per your store method
            type: "POST",
            dataType: 'json',
            success: function(data) {
                $('#typeForm').trigger("reset");
                $('#ajaxModelexa').modal('hide');
                table.draw(); // Reload the DataTable
                $('#savedata').html('Save Type');
            },
            //   error: function (data)
            //    {
            //       console.log('Error:', data);
            //       $('#savedata').html('Save Type');
            //   }
            error: function(data) {
                if (data.status === 422) { // Validation error
                    const errors = data.responseJSON.errors;

                    if (errors.title) {
                        $('#titleError').text(errors.title[
                            0]); // Show the first error message
                    }
                    if (errors.code) {
                        $('#codeError').text(errors.title[
                            1]); // Show the first error message
                    }
                    if (errors.establishedDate) {
                        $('#dateError').text(errors.title[
                            2]); // Show the first error message
                    }

                    $('#ajaxModelexa').show(); // Ensure the modal is shown
                } else {
                    console.log('An error occurred:', data);
                }
            }
        });
    });
});
</script>

@endsection