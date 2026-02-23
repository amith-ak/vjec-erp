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
                {{-- <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}"><i class="icon-base ti tabler-home me-1"></i>Dashboard</a>
                </li> --}}

                <li class="breadcrumb-item">
                    <a href="{{ url('admin/configurations') }}">
                        <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    Branches
                </li>
            </ol>
        </nav>
        <a href="{{ url('admin/configurations') }}" class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i>Back
        </a>
    </div>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <a href="{{ url('admin/configurations') }}">
                    <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
            </li>

            <li class="breadcrumb-item active" aria-current="page">
                Branches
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
                                        <div class="d-inline-flex">
                                            <label class="switch switch-success gap-2 mb-0">
                                                <input type="checkbox" class="switch-input branch-toggle"
                                                    data-id="{{ $branch->id }}" data-target="status-{{ $branch->id }}"
                                                    {{ $branch->status ? 'checked' : '' }}>

                                                <span class="switch-toggle-slider">
                                                    <span class="switch-on"></span>
                                                    <span class="switch-off"></span>
                                                </span>

                                                <span id="status-{{ $branch->id }}"
                                                    class="switch-label {{ $branch->status ? 'text-success' : 'text-warning' }}">
                                                    {{ $branch->status ? 'Active' : 'Inactive' }}
                                                </span>
                                            </label>
                                        </div>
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
$(document).ready(function() {
    $('#branchesTable').DataTable({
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
    if (e.target.classList.contains('branch-toggle')) {
        e.stopPropagation();
    }
});

/* Toggle status */
document.addEventListener('change', function(e) {

    if (!e.target.classList.contains('branch-toggle')) return;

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

    fetch("{{ route('branches.toggleStatus') }}", {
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