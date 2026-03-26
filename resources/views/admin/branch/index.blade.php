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
                <!-- {{-- <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}"><i class="icon-base ti tabler-home me-1"></i>Dashboard</a>
                </li> --}} -->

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


    <div class="row">
        <div class="col-md-12 m-1 ">
            <a class="btn btn-info text-white float-end" data-bs-toggle="offcanvas" data-bs-target="#addBranchCanvas">
                Add New
            </a>
        </div>

    </div>

    <div class="offcanvas offcanvas-end {{ $errors->any() ? 'show' : '' }}" id="addBranchCanvas" tabindex="-1"
        style="{{ $errors->any() ? 'visibility:visible;' : '' }}">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title">Add Branch</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">
            <form action="{{ route('branches.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Degree<span class="text-danger">*</span></label>
                    <select name="degree_id" class="form-select select2Basic" required>
                        <option value="">-- Select Degree --</option>

                        @foreach($degrees as $degree)
                        <option value="{{ $degree->id }}">
                            {{ $degree->title }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="title" class="form-label">
                        Title <span class="text-danger">*</span>
                    </label>

                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                        value="{{ old('title') }}" required>

                    @error('title')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="code" class="form-label">
                        Branch Code <span class="text-danger">*</span>
                    </label>

                    <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code"
                        value="{{ old('code') }}" required>

                    @error('code')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="branch" class="form-label">Established date<span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="establishedDate" name="establishedDate"
                        value="{{old('establishedDate')}}">
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Back</button>
                    <button type="submit" class="btn btn-primary me-2">Save</button>
                </div>

            </form>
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
                                            class="btn btn-sm btn-warning m-1">Edit</a>
                                        <button class="btn btn-sm btn-primary assign-pso-btn m-1"
                                            data-branch-id="{{$branch->id}}"
                                            data-branch-title="{{$branch->title}}">
                                            Assign PEO/PSO
                                        </button>

                                        <form action="{{ route('branches.destroy', $branch->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger m-1"
                                                onclick="return confirm('Do you really want to delete this branch?')">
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
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>

<script type="text/javascript">
    $(document).ready(function() {
        document.addEventListener('shown.bs.offcanvas', function(event) {
            const offcanvas = event.target;

            $(offcanvas).find('.select2Basic').select2({
                width: '100%',
                dropdownParent: $(offcanvas),
                allowClear: true,
            });
        });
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