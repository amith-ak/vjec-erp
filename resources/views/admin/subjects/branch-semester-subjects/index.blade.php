@extends('layouts.admin.app')

@section('content')
<style>
    .action-btn {
        min-width: 140px;
        text-align: center;
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">

    {{-- Breadcrumb --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ url('admin/configurations') }}">
                        <i class="icon-base ti tabler-settings-cog me-1"></i>
                        Configurations
                    </a>
                </li>
                <li class="breadcrumb-item active">
                    Subject & Staff Allocation
                </li>
            </ol>
        </nav>
        <a href="{{ url('admin/configurations') }}" class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i> Back
        </a>
    </div>
    <div class="card mb-3">
    <div class="card-body">
        <div class="row">

            <div class="col-md-4">
                <label class="form-label">Scheme</label>
                <select id="schemeFilter" class="form-select select2">
                    <option value="">All Schemes</option>
                    @foreach($schemes as $scheme)
                        <option value="{{ $scheme->id }}">
                            {{ $scheme->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Academic Batch</label>
                <select id="batchFilter" class="form-select select2">
                    <option value="">All Batches</option>
                    @foreach($batches as $batch)
                        <option value="{{ $batch->id }}">
                            {{ $batch->title }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>
    </div>
</div>

    {{-- DataTable --}}
    <div class="card">
        <div class="card-body">
            <div class="card-datatable table-responsive pt-0">
                <table class="datatables-basic table border-top" id="batchBranchTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Branch</th>
                            <th>Scheme</th>
                            <th>Academic Batch</th>
                            
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection


@section('custom-scripts')

<script>
$(document).ready(function() {

$('#schemeFilter, #batchFilter').select2({
    width: '100%',
    allowClear: true
});
    $('#schemeFilter').on('change', function () {

    let schemeId = $(this).val();

    $('#batchFilter').html('<option value="">All Batches</option>');

    let url;

    if (schemeId) {
        // Load batches of selected scheme
        url = "{{ route('academic-batches.by-scheme', '') }}/" + schemeId;
    } else {
        // Load ALL batches when "All Schemes" selected
        url = "{{ route('academic-batches.by-scheme', 0) }}";
    }

    $.ajax({
        url: url,
        type: "GET",
        success: function (data) {

            data.forEach(function (batch) {
                $('#batchFilter').append(
                    `<option value="${batch.id}">${batch.title}</option>`
                );
            });

            // Reload DataTable
            $('#batchBranchTable').DataTable().ajax.reload();
        }
    });

});

    var table = $('#batchBranchTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('branch-semester-subjects.index') }}",
            data: function (d) {
                d.scheme_id = $('#schemeFilter').val();
                d.academic_batch_id = $('#batchFilter').val();
            }
        },
        pageLength: 20,
        lengthMenu: [10, 20, 50, 100],
        dom:
            "<'row mb-2'<'col-md-6'l><'col-md-6 d-flex justify-content-end'f>>" +
            "rt" +
            "<'row mt-2'<'col-md-6'i><'col-md-6 d-flex justify-content-end'p>>",
        columns: [
            { data: 'DT_RowIndex', orderable:false, searchable:false },
            { data: 'branch', orderable:false, searchable:false },
            { data: 'scheme', orderable:false, searchable:false },
            { data: 'academic_batch', orderable:false, searchable:false },
            
            { data: 'action', orderable:false, searchable:false },
        ]
    });

    $('#schemeFilter, #batchFilter').change(function() {
        table.ajax.reload();
    });

    var openRow = null;

$('#batchBranchTable tbody').on('click', '.expand-row', function(e) {
    e.preventDefault();

    var tr = $(this).closest('tr');
    var row = table.row(tr);
    var batchBranchId = $(this).data('id');

    // Collapse same row
    if (openRow && openRow.index() === row.index()) {
        row.child.hide();
        tr.removeClass('shown');
        openRow = null;
        return;
    }

    // Collapse previous row
    if (openRow) {
        $(openRow.node()).removeClass('shown');
        openRow.child.hide();
        openRow = null;
    }

    $.ajax({
        url: "{{ route('branch-semester-subjects.semesters', '') }}/" + batchBranchId,
        type: "GET",
        success: function(data) {

            let html = `
                <div class="py-3">
                    <div class="mx-auto" style="max-width: 100%;">
                        <table class="table table-bordered table-sm align-middle mb-0 text-center">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center">Semester</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
            `;

            if (data.length > 0) {
                data.forEach(function(sem) {
                    html += `
                        <tr>
                            <td class="text-center">${sem.semester.title}</td>
                            <td class="text-center">
                                <a href="{{ url('admin/branch-semester-subjects') }}/${sem.id}/subjects"
                                    class="btn btn-sm btn-success action-btn">
                                    Manage Subjects
                                </a>
                                <a href="{{ url('admin/branch-semester-subjects') }}/${sem.id}/staff-allocation"
                                    class="btn btn-sm btn-primary action-btn">
                                    Manage Staff
                                </a>
                            </td>
                        </tr>
                    `;
                });
            } else {
                html += `
                    <tr>
                        <td colspan="2" class="text-center text-muted">
                            No semesters found
                        </td>
                    </tr>
                `;
            }

            html += `
                    </tbody>
                </table>
            `;

            row.child(html).show();
            tr.addClass('shown');
            openRow = row;
        }
    });

    });

});
</script>

@endsection