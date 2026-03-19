@extends('layouts.admin.app')
@section('content')
<style>
.offcanvas-large {
    width: 750px !important;
    /* change size as needed */
}
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-3">
        <div class="col-md-12">
            <nav aria-label="breadcrumb">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ url('admin/configurations') }}">
                                <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
                        </li>

                        <li class="breadcrumb-item">
                            <a href="{{ route('batches.index') }}">AcademicBatches</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="javascript:history.back()">{{$batch->title}}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Branches
                        </li>
                        <li class="ms-auto mb-5">
                            <a href="javascript:history.back()" class="btn btn-sm btn-outline-secondary">
                                <i class="icon-base ti tabler-arrow-left me-1"></i> Back
                            </a>
                        </li>
                    </ol>
                </nav>

                <!-- <div class="row mb-2">
                    <div class="col-md-12">
                        <a class="btn btn-info float-end" href="{{ url('admin/configurations') }}">
                            Configurations
                        </a>
                    </div>
                </div> -->
        </div>

    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <b>BATCH : {{ $batch->title }}</b>

                        <a class="btn btn-info text-white float-end" data-bs-toggle="offcanvas"
                            data-bs-target="#addBranchCanvas">
                            Add Branches
                        </a>

                    </h5>
                    <!-- Offcanvas start -->
                    <!-- <div class="offcanvas offcanvas-end" id="addBranchCanvas" tabindex="-1"> -->
                    <div class="offcanvas offcanvas-end offcanvas-large {{ $errors->any() ? 'show' : '' }}"
                        id="addBranchCanvas" tabindex="-1" style="{{ $errors->any() ? 'visibility:visible;' : '' }}">
                        <div class="offcanvas-header border-bottom">
                            <h5 class="offcanvas-title">Add Branch</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                        </div>

                        <div class="offcanvas-body">

                            <form method="post" action="{{ url('admin/branch/assign/'.$batch->id) }}" class="pt-0">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Degree</label>
                                    <input type="text" class="form-control" value="{{ $degree->title ?? '' }}" readonly>
                                </div>
                                <div id="branchContainer">

                                    <div class="branch-row border p-3 mb-3 rounded">
                                        <div class="row">

                                            <div class="col-md-4">
                                                <label class="form-label">Branch</label>
                                                <select name="branchId[]" class="form-select select2Basic" required>
                                                    <option value="">-- Select Branch --</option>
                                                    @foreach ($branches as $branch)
                                                    <option value="{{ $branch->id }}">{{ $branch->title }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label">Division</label>

                                                <input type="text" name="division[]"
                                                    class="form-control @error('division.0') is-invalid @enderror"
                                                    value="{{ old('division.0') }}" required>

                                                @error('division.0')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label">Sanctioned Count</label>

                                                <input type="number" name="sanctionedCount[]"
                                                    class="form-control @if($errors->has('sanctionedCount.*')) is-invalid @endif"
                                                    required>

                                                @if ($errors->has('sanctionedCount.*'))
                                                <div class="invalid-feedback">
                                                    {{ $errors->first('sanctionedCount.*') }}
                                                </div>
                                                @endif
                                            </div>

                                            <div class="col-md-2 d-flex align-items-end">
                                                <button type="button" class="btn btn-success addRow">+</button>
                                            </div>

                                        </div>
                                    </div>

                                </div>

                                <div class="col-sm-12 d-flex justify-content-end">
                                    <button type="button" data-bs-dismiss="offcanvas"
                                        class="btn btn-secondary">Cancel</button>
                                    <button class="btn btn-primary ms-2" type="submit">SAVE</button>
                                </div>

                            </form>
                            <script type="text/template" id="branchOptionsTemplate">
                                <option value="">-- Select Branch --</option>
                            @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->title }}</option>
                            @endforeach
                            </script>
                        </div>
                    </div>

                    <!-- Offcanvas end -->
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-responsive">
                        <tr>
                            <th>#</th>
                            <th>Branch</th>
                            <th>Division</th>
                            <th>Approved strength</th>
                            <th>Action</th>
                        </tr>
                        @foreach($batch_branches as $key=>$batch_branch)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $batch_branch->viewBranch->title ?? 'N/A' }} </td>
                            <td> {{ $batch_branch->division }}</td>
                            <td> {{ $batch_branch->sanctionedCount }}</td>
                            <td>

                                <a class="btn btn-sm btn-primary"
                                    href="{{ route('batch.brnachDetails', $batch_branch->id) }}">
                                    View
                                </a>
                                <input type="hidden" id="updateBranchRoute"
                                    value="{{ route('batch.branch.update', ':id') }}">
                                <a href="#" class="btn btn-info btn-sm edit-branch-btn" data-bs-toggle="modal"
                                    data-bs-target="#editBranchModal" data-id="{{ $batch_branch->id }}"
                                    data-branch="{{ $batch_branch->branch_id }}"
                                    data-division="{{ $batch_branch->division }}"
                                    data-sanctioned="{{ $batch_branch->sanctionedCount }}">
                                    Edit
                                </a>
                                <div class="modal fade" id="editBranchModal" tabindex="-1">
                                    <div class="modal-dialog">
                                        <form id="editBranchForm">
                                            @csrf
                                            @method('PUT')

                                            <div class="modal-content">

                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Branch</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">

                                                    <!-- Branch -->
                                                    <div class="mb-3">
                                                        <label class="form-label">Branch</label>
                                                        <select name="branch_id" id="editBranchId"
                                                            class="form-select select2Basic" required>

                                                            <option value="">-- Select Branch --</option>

                                                            @foreach ($branches as $branch)
                                                            <option value="{{ $branch->id }}">
                                                                {{ $branch->title }}
                                                            </option>
                                                            @endforeach

                                                        </select>

                                                    </div>

                                                    <!-- Division -->
                                                    <div class="mb-3">
                                                        <label class="form-label">Division</label>

                                                        <input type="text" name="division" class="form-control"
                                                            id="editDivision" required>

                                                        <small class="text-danger" id="divisionError"></small>
                                                    </div>

                                                    <!-- Sanctioned Count -->
                                                    <div class="mb-3">
                                                        <label class="form-label">Sanctioned Count</label>

                                                        <input type="number" name="sanctionedCount" class="form-control"
                                                            id="editSanctioned" required>


                                                        <small class="text-danger" id="countError"></small>
                                                    </div>

                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">
                                                        Cancel
                                                    </button>

                                                    <button type="submit" class="btn btn-primary">
                                                        Update
                                                    </button>
                                                </div>

                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <a href="{{ url('admin/batch/branch/delete/'.$batch_branch->id) }}"
                                    class="btn btn-sm btn-danger "
                                    onclick="return confirm('Are you sure you want to delete this branch from the batch?')">
                                    Delete
                                </a>

                            </td>
                        </tr>


                        @endforeach
                    </table>

                </div>
            </div>
        </div>
    </div>

</div>
@endsection
@section('custom-scripts')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const offcanvasEl = document.getElementById('addBranchCanvas');

    offcanvasEl.addEventListener('shown.bs.offcanvas', function() {
        $('.select2Basic').select2({
            dropdownParent: $('#addBranchCanvas'),
            width: '100%'
        });
    });

});
</script>
<script>
$(document).on('click', '.edit-branch-btn', function() {

    let id = $(this).data('id');
    let branchId = $(this).data('branch');
    let division = $(this).data('division');
    let sanctioned = $(this).data('sanctioned');

    let updateUrl = $('#updateBranchRoute').val().replace(':id', id);

    $('#editBranchForm').attr('action', updateUrl);
    $('#editBranchId').val(branchId).trigger('change');
    $('#editDivision').val(division);
    $('#editSanctioned').val(sanctioned);

    $('#editBranchModal').modal('show');
});

// Select2 inside modal
$('#editBranchModal').on('shown.bs.modal', function() {
    $('#editBranchId').select2({
        dropdownParent: $('#editBranchModal'),
        width: '100%'
    });
});

// AJAX submit
$('#editBranchForm').on('submit', function(e) {
    e.preventDefault();

    $.ajax({
        url: $(this).attr('action'),
        type: 'POST',
        data: {
            _token: "{{ csrf_token() }}",
            _method: "PUT",
            branch_id: $('#editBranchId').val(),
            division: $('#editDivision').val(),
            sanctionedCount: $('#editSanctioned').val()
        },
        success: function() {
            $('#editBranchModal').modal('hide');
            location.reload(); // optional
        },
        error: function(xhr) {

            if (xhr.status === 422) {

                let errors = xhr.responseJSON.errors;

                if (errors.division) {
                    $('#divisionError').text(errors.division[0]);
                }

                if (errors.sanctionedCount) {
                    $('#countError').text(errors.sanctionedCount[0]);
                }

            }

        }

    });
});

$(document).ready(function() {

    $('.select2Basic').select2({
        width: '100%',
        dropdownParent: $('#addBranchCanvas')
    });

});

// multiple rows for add branches

$(document).on('click', '.addRow', function() {

    let newRow = `
    <div class="branch-row border p-3 mb-3 rounded">
        <div class="row">

            <div class="col-md-4">
                <label class="form-label">Branch</label>
                <select name="branchId[]" class="form-select select2Basic" required>
                    <option value="">-- Select Branch --</option>
                    @foreach ($branches as $branch)
                        <option value="{{ $branch->id }}">{{ $branch->title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Division</label>
                <input type="text" name="division[]" class="form-control" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Sanctioned Count</label>
                <input type="number" name="sanctionedCount[]" class="form-control" required>
            </div>

            <div class="col-md-2 d-flex align-items-end gap-1">
                <button type="button" class="btn btn-success addRow">+</button>
                <button type="button" class="btn btn-danger removeRow">-</button>
            </div>

        </div>
    </div>
    `;

    $('#branchContainer').append(newRow);

    $('.select2Basic').select2({
        width: '100%',
        dropdownParent: $('#addBranchCanvas')
    });

});


$(document).on('click', '.removeRow', function() {

    $(this).closest('.branch-row').remove();

});
</script>

@endsection