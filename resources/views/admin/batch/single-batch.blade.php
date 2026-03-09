@extends('layouts.admin.app')
@section('content')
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
                    <div class="offcanvas offcanvas-end {{ $errors->any() ? 'show' : '' }}" id="addBranchCanvas"
                        tabindex="-1" style="{{ $errors->any() ? 'visibility:visible;' : '' }}">
                        <div class="offcanvas-header border-bottom">
                            <h5 class="offcanvas-title">Add Branch</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                        </div>

                        <div class="offcanvas-body">

                            <form method="post" action="{{ url('admin/branch/assign/'.$batch->id) }}" class="pt-0">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label">Branch</label>
                                    <select name="branchId"
                                        class="form-select select2Basic @error('branchId') is-invalid @enderror">
                                        <option value="">-- Select Branch --</option>
                                        @foreach ($branches as $type)
                                        <option value="{{ $type->id }}"
                                            {{ old('branchId') == $type->id ? 'selected' : '' }}>
                                            {{ $type->title }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('branchId')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="division" class="form-label">Division<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('division') is-invalid @enderror"
                                        id="division" name="division" value="{{old('division')}}" required>
                                    @error('division')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="sanctionedCount" class="form-label">Sanctioned Count<span
                                            class="text-danger">*</span></label>
                                    <input type="number"
                                        class="form-control @error('sanctionedCount') is-invalid @enderror"
                                        id="sanctionedCount" name="sanctionedCount" value="{{old('sanctionedCount')}}"
                                        required>
                                    @error('sanctionedCount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-sm-12 d-flex justify-content-end">
                                    <button type="button" data-bs-dismiss="offcanvas"
                                        class="btn btn-secondary ">Cancel</button>
                                    <button class="btn btn-primary ms-2" type="submit">ASSIGN</button>

                                </div>

                            </form>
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

                                                    <div class="mb-3">
                                                        <label class="form-label">Branch</label>
                                                        <select name="branch_id" id="editBranchId"
                                                            class="form-select select2Basic" required>
                                                            <option value="">-- Select Branch --</option>
                                                            @foreach ($branches as $branch)
                                                            <option value="{{ $branch->id }}">{{ $branch->title }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label">Division</label>
                                                        <input type="text" class="form-control" id="editDivision"
                                                            required>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label">Sanctioned Count</label>
                                                        <input type="number" class="form-control" id="editSanctioned"
                                                            required>
                                                    </div>

                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">
                                                        Cancel
                                                    </button>
                                                    <button type="submit" class="btn btn-primary">Update</button>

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
        }
    });
});
</script>

@endsection