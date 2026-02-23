@extends('layouts.admin.app')

@section('content')
<style>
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
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <a href="{{ url('admin/configurations') }}">
                    <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
            </li>

            <li class="breadcrumb-item active" aria-current="page">
                Batch Branches
            </li>
        </ol>
    </nav>

    <div class="row mb-2">
        <div class="col-md-12">
            <a class="btn btn-info float-end" href="{{ route('batch-branches.create') }}">
                Add New
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table border-top" id="batchBranchTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Academic Batch</th>
                            <th>Branch</th>
                            <th>Division</th>
                            <th>Start Year</th>
                            <th>End Year</th>
                            <th>Sanctioned Count</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($batchBranches as $batchBranch)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $batchBranch->academicBatch->title ?? 'N/A' }}</td>
                            <td>{{ $batchBranch->viewBranch->title ?? 'N/A' }}</td>
                            <td>{{ $batchBranch->division }}</td>
                            <td>{{ $batchBranch->startYear }}</td>
                            <td>{{ $batchBranch->endYear }}</td>
                            <td>{{ $batchBranch->sanctionedCount }}</td>

                            <td>
                                <label class="switch switch-success gap-2 mb-0">
                                    <input type="checkbox" class="switch-input batch-branch-toggle"
                                        data-id="{{ $batchBranch->id }}" data-target="status-{{ $batchBranch->id }}"
                                        {{ $batchBranch->status ? 'checked' : '' }}>

                                    <span class="switch-toggle-slider"></span>

                                    <span id="status-{{ $batchBranch->id }}"
                                        class="switch-label {{ $batchBranch->status ? 'text-success' : 'text-warning' }}">
                                        {{ $batchBranch->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </label>
                            </td>

                            <td>
                                <a href="{{ route('batch-branches.edit', $batchBranch->id) }}"
                                    class="btn btn-sm btn-primary">Edit</a>

                                <form action="{{ route('batch-branches.destroy', $batchBranch->id) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this record?')">
                                        Delete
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
</div>
@endsection

@section('custom-scripts')
<script type="text/javascript">
$(document).ready(function() {
    $('#batchBranchTable').DataTable({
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


/* STOP DataTables from hijacking switch clicks */
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('batch-branch-toggle')) {
        e.stopPropagation();
    }
});

/* Toggle status */
document.addEventListener('change', function(e) {

    if (!e.target.classList.contains('batch-branch-toggle')) return;

    e.stopPropagation();

    const toggle = e.target;
    const id = toggle.dataset.id;
    const status = toggle.checked ? 1 : 0;
    const label = document.getElementById(toggle.dataset.target);

    // UI update
    label.textContent = status ? 'Active' : 'Inactive';
    label.classList.remove('text-success', 'text-warning');
    label.classList.add(status ? 'text-success' : 'text-warning');

    toggle.disabled = true;

    fetch("{{ route('batch-branches.toggleStatus') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute('content')
            },
            body: JSON.stringify({
                id,
                status
            })
        })
        .then(res => {
            if (!res.ok) throw new Error();
        })
        .catch(() => {
            // rollback
            toggle.checked = !status;
            label.textContent = status ? 'Inactive' : 'Active';
            label.classList.remove('text-success', 'text-warning');
            label.classList.add(status ? 'text-warning' : 'text-success');
            alert('Status not saved in database');
        })
        .finally(() => toggle.disabled = false);

});
</script>

@endsection