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
        <ol class="breadcrumb breadcrumb-custom-icon">
            <li class="breadcrumb-item">
                <a href="{{ url('admin/configurations') }}">Dashboard</a>
                <i class="breadcrumb-icon icon-base ti tabler-chevron-right align-middle icon-xs"></i>
            </li>
            <li class="breadcrumb-item active">Batch Branch Semesters</li>
            <li class="ms-auto">
                <a href="javascript:history.back()" class="btn btn-sm btn-outline-secondary">
                    <i class="icon-base ti tabler-arrow-left me-1"></i> Back
                </a>
            </li>
        </ol>
    </nav>

    <div class="row mb-2">
        <div class="col-md-12">
            <a class="btn btn-info float-end" href="{{ route('batch-branch-semesters.create') }}">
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
                            <th>Batch Branch</th>
                            <th>semester</th>
                            <th>start date</th>
                            <th>end date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($batchBranchSemesters as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>


                            <td>
                                {{ $item->batchBranch->academicBatch->title ?? 'N/A' }}
                                -
                                {{ $item->batchBranch->branch->title ?? 'N/A' }}
                                
                                ({{ $item->batchBranch->division ?? 'N/A' }})
                            </td>

                            <td>{{ $item->semester->title ?? 'N/A' }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->fromDate)->format('d-m-Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->toDate)->format('d-m-Y') }}</td>

                            <td>
                                <div class="d-inline-flex">
                                    <label class="switch switch-success gap-2 mb-0">
                                        <input type="checkbox" class="switch-input batch-branch-semester-toggle"
                                            data-id="{{ $item->id }}" data-target="status-{{ $item->id }}"
                                            {{ $item->status ? 'checked' : '' }}>

                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>

                                        <span id="status-{{ $item->id }}"
                                            class="switch-label {{ $item->status ? 'text-success' : 'text-warning' }}">
                                            {{ $item->status ? 'Active' : 'Inactive' }}
                                        </span>
                                    </label>
                                </div>
                            </td>

                            <td>
                                <a href="{{ route('batch-branch-semesters.edit', $item->id) }}"
                                    class="btn btn-sm btn-primary">
                                    Edit
                                </a>

                                <form action="{{ route('batch-branch-semesters.destroy', $item->id) }}" method="POST"
                                    style="display:inline;">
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
    if (e.target.classList.contains('batch-branch-semester-toggle')) {
        e.stopPropagation();
    }
});

/* Toggle status */
document.addEventListener('change', function(e) {

    if (!e.target.classList.contains('batch-branch-semester-toggle')) return;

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

    fetch("{{ route('batch-branch-semesters.toggleStatus') }}", {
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