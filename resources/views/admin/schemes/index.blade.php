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

/* Smooth arrow rotation */
.toggle-icon {
    transition: transform 0.25s ease, color 0.25s ease;
}

.toggle-icon.rotate {
    transform: rotate(90deg);
}

/* Child row animation wrapper */
.child-wrapper {
    overflow: hidden;
    display: none;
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
                    Schemes
                </li>
            </ol>
        </nav>
        <a href="{{ url('admin/configurations') }}" class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i>Back
        </a>
    </div>
    <div class="row">
        <div class="col-md-12 m-1 ">
            <a class="btn btn-info" href="{{ route('scheme.create') }}" style="float:right;"> Add New </a>
        </div>

    </div>


    <!-- customers List Table -->
    <div class="row">
        <div class="col-xl-12 ">
            <div class="card">
                <div class="card-body">
                    <div class="card-datatable table-responsive pt-0">
                        <table class="datatables-basic table border-top" id="schemesTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>title</th>
                                    <th>Effective Year</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($schemes as $scheme)
                                <tr class="scheme-row"
                                    data-batches='@json($scheme->academicBatches)'
                                    style="cursor:pointer;">
                                    <td class="fw-semibold">
                                        <i class="icon-base ti tabler-chevron-right toggle-icon me-2 text-muted"></i>
                                        {{ $loop->iteration }}
                                    </td>
                                    <td>{{ $scheme->title }}</td>
                                    <td>{{ $scheme->effectiveYear }}</td>
                                    <td>
                                        <!-- TOGGLE BUTTON -->
                                        <!-- <button type="button"
                                                class="btn btn-sm scheme-toggle-btn {{ $scheme->status ? 'btn-success active' : 'btn-secondary' }}"
                                                data-id="{{ $scheme->id }}" data-status="{{ $scheme->status }}"
                                                data-bs-toggle="button"
                                                aria-pressed="{{ $scheme->status ? 'true' : 'false' }}">
                                                {{ $scheme->status ? 'Active' : 'Inactive' }}
                                            </button> -->
                                        <label class="switch switch-success d-flex align-items-center gap-2">
                                            <input type="checkbox" class="switch-input scheme-toggle"
                                                data-id="{{ $scheme->id }}" data-target="status-{{ $scheme->id }}"
                                                {{ $scheme->status ? 'checked' : '' }} />

                                            <span class="switch-toggle-slider">
                                                <span class="switch-on"></span>
                                                <span class="switch-off"> </span>
                                            </span>

                                            <span id="status-{{ $scheme->id }}"
                                                class="switch-label {{ $scheme->status ? 'text-success' : 'text-warning' }}">
                                                {{ $scheme->status ? 'Active' : 'Inactive' }}
                                            </span>

                                        </label>

                                    </td>
                                    <td>
                                        <a href="{{ route('scheme.edit', $scheme->id) }}"
                                            class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('scheme.destroy', $scheme->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this Scheme?')">Delete</button>
                                        </form>
                                    </td>

                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">No schemes found.</td>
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
document.addEventListener('change', function(e) {

    if (!e.target.classList.contains('scheme-toggle')) return;

    const toggle = e.target;
    const schemeId = toggle.dataset.id;
    const status = toggle.checked ? 1 : 0;
    const label = document.getElementById(toggle.dataset.target);

    // UI update
    label.textContent = status ? 'Active' : 'Inactive';
    label.classList.toggle('text-success', status === 1);
    label.classList.toggle('text-warning', status === 0);

    toggle.disabled = true;

    fetch("{{ route('schemes.toggleStatus') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute('content')
            },
            body: JSON.stringify({
                id: schemeId,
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

var table;

$(document).ready(function () {

    table = $('#schemesTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        lengthChange: true,
        info: false,
        pageLength: 20,
        lengthMenu: [10, 20, 50, 100],
        columnDefs: [
            { targets: [0, 3], orderable: false }
        ]
    });

});
function format(batches) {

    if (!batches.length) {
        return `
            <div class="child-wrapper p-3 bg-label-secondary rounded">
                <div class="text-muted">No Academic Batches</div>
            </div>
        `;
    }

    let html = `
        <div class="child-wrapper p-3 bg-label-secondary rounded">
    `;

    batches.forEach(batch => {
        html += `
            <div class="mb-1">
                <i class="icon-base ti tabler-point-filled me-1 text-primary"></i>
                
                ${batch.title}
            </div>
        `;
    });

    html += `</div>`;

    return html;
}
$('#schemesTable tbody').on('click', 'tr.scheme-row', function (e) {

    if ($(e.target).closest('button, a, input, label').length) {
        return;
    }

    var tr = $(this);
    var row = table.row(tr);
    var icon = tr.find('.toggle-icon');

    // 🔥 CLOSE ALL OTHER OPEN ROWS FIRST
    table.rows().every(function () {

        if (this.child.isShown()) {
            $(this.node()).removeClass('shown');
            $(this.node()).find('.toggle-icon')
                .removeClass('rotate text-primary')
                .addClass('text-muted');

            this.child().find('.child-wrapper').slideUp(200, () => {
                this.child.hide();
            });
        }

    });

    // If clicking already opened row → just close it
    if (row.child.isShown()) {
        return;
    }

    // 🔥 OPEN CLICKED ROW
    var batches = tr.data('batches');
    row.child(format(batches)).show();

    var child = row.child().find('.child-wrapper');

    tr.addClass('shown');
    icon.addClass('rotate text-primary')
        .removeClass('text-muted');

    child.slideDown(250);
});



</script>

@endsection