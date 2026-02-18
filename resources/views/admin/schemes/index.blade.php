@extends('layouts.admin.app')
@section('content')
<style>
    /* Clean rounded toggle */
.form-switch .form-check-input {
    width: 2.2em;
    height: 1.2em;
    cursor: pointer;
}

.form-switch .form-check-input:checked {
    background-color: #28a745; /* success */
    border-color: #28a745;
}

.form-switch .form-check-input:focus {
    box-shadow: none;
}

</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ url('admin/configurations') }}">
                    <i class="fa-solid fa-house-crack"></i> Dashboard
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Schemes</li>

            <li class="ms-auto">
                <a href="javascript:history.back()" class="btn btn-sm btn-outline-secondary">
                    <i class="ti ti-arrow-left me-1"></i> Back
                </a>
            </li>
        </ol>
    </nav>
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
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $scheme->title }}</td>
                                    <td>{{ $scheme->effectiveYear }}</td>
                                    <td>
                                        <div class="form-check form-switch d-flex align-items-center gap-2">

                                            <!-- TOGGLE BUTTON -->
                                            <input type="checkbox" class="form-check-input scheme-toggle"
                                                data-id="{{ $scheme->id }}" data-target="status-{{ $scheme->id }}"
                                                {{ $scheme->status == 1 ? 'checked' : '' }}>

                                            <!-- STATUS LABEL -->
                                            <span id="status-{{ $scheme->id }}"
                                                class="{{ $scheme->status ? 'text-success' : 'text-warning' }}">
                                                {{ $scheme->status ? 'Active' : 'Inactive' }}
                                            </span>

                                        </div>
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
    const labelId = toggle.dataset.target;
    const label = document.getElementById(labelId);

    label.textContent = status === 1 ? 'Active' : 'Inactive';
    label.classList.remove('text-success', 'text-warning');
    label.classList.add(status === 1 ? 'text-success' : 'text-warning');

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
            if (!res.ok) throw new Error('DB update failed');
            return res.json();
        })
        .catch(() => {
            toggle.checked = !status;
            label.textContent = status === 1 ? 'Inactive' : 'Active';
            label.classList.remove('text-success', 'text-warning');
            label.classList.add(status === 1 ? 'text-warning' : 'text-success');
            alert('Status not saved in database');
        });

});

$(document).ready(function () {
    $('#schemesTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,

        lengthChange: true,   
        info: false,          

        pageLength: 20,
        lengthMenu: [10, 20, 50, 100],

        // dom:
        //     "<'row mb-2'<'col-md-6'l><'col-md-6 text-end'f>>" +
        //     "rt" +
        //     "<'row mt-2'<'col-md-6'i><'col-md-6 text-end'p>>",

        columnDefs: [
            { targets: [0, 3], orderable: false }
        ]
    });
});

</script>

@endsection