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
    <div class="offcanvas offcanvas-end" tabindex="-1" id="assignOutcomeCanvas" style="width: 450px;">
        <div class="offcanvas-header border-bottom pb-0">
            <h5 id="branchTitle">Assign PEO / PSO</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <form id="outcomeForm">
                <input type="hidden" id="branch_id">
                <div id="outcome-forms-container">

                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="button" class="btn btn-success " id="add-outcome-form">+</button>
                    <button type="submit" class="btn btn-primary ">Save</button>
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
                                        <button class="btn btn-sm btn-primary assign-outcome-btn m-1"
                                            data-branch-id="{{$branch->id}}"
                                            data-branch-code="{{$branch->code}}">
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

    /*===============================
ADD BRANCH OUTCOME (PSO/PEO)
===============================*/
    let count = 0;

    /* ===============================
    ADD OUTCOME FORM
    ===============================*/
    function addOutcomeForm(data = {}) {

        let formHtml = `
    <div class="outcome-form mb-3 position-relative" data-id="${data.id ?? ''}">
        <button type="button" class="btn btn-sm btn-danger remove-form"
            style="position:absolute; top:10px; right:10px;">✕</button>

        <h5>PEO / PSO <span class="count">${count + 1}</span></h5>

        <div class="row">
            <div class="col-sm-6 mb-3">
                <label>Code</label>
                <input type="text" name="forms[${count}][code]" 
                    class="form-control" placeholder="PSO1/PEO1" value="${data.code ?? ''}" required>
            </div>

            <div class="col-sm-6 mb-3">
                <label>Type</label>
                <select name="forms[${count}][type]" class="form-select" required>
                    <option value=""  ${!data.type ? 'selected' : ''}>-- Select Type --</option>
                    <option value="PSO" ${data.type === 'PSO' ? 'selected' : ''}>PSO</option>
                    <option value="PEO" ${data.type === 'PEO' ? 'selected' : ''}>PEO</option>
                </select>
            </div>

            <div class="col-sm-12 mb-3">
                <label>Title</label>
                <input type="text" name="forms[${count}][title]" class="form-control" value="${data.title ?? ''}" required>
            </div>

            <div class="col-sm-12 mb-3">
                <label>Description</label>
                <textarea name="forms[${count}][description]" class="form-control">${data.description ?? ''}</textarea>
            </div>
        </div>
    </div>`;

        $('#outcome-forms-container').append(formHtml);
        count++;
    }

    /* ===============================
    ADD BUTTON (ONLY ONE HANDLER)
    ===============================*/
    $(document).on('click', '#add-outcome-form', function() {
        addOutcomeForm();
    });

    /* ===============================
    REMOVE OUTCOME FORM (WITH CONFIRM)
    ===============================*/
    $(document).on('click', '.remove-form', function() {

        let row = $(this).closest('.outcome-form');
        let outcomeId = row.data('id'); // existing outcome ID

        if (outcomeId) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'This outcome will be deleted!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/admin/branch-outcomes/${outcomeId}`,
                        type: 'DELETE',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(res) {
                            row.remove();
                            reIndexOutcomeForms();
                            Swal.fire('Deleted!', res.message, 'success');
                        },
                        error: function(err) {
                            Swal.fire('Error', 'Failed to delete', 'error');
                            console.log(err);
                        }
                    });
                }
            });
        } else {
            row.remove();
            reIndexOutcomeForms();
        }
    });

    /* ===============================
    REINDEX FORMS
    ===============================*/
    function reIndexOutcomeForms() {
        $('#outcome-forms-container .outcome-form').each(function(index) {
            $(this).find('.count').text(index + 1);
            $(this).find('input, select, textarea').each(function() {
                let name = $(this).attr('name');
                if (name) {
                    name = name.replace(/forms\[\d+\]/, `forms[${index}]`);
                    $(this).attr('name', name);
                }
            });
        });
        count = $('#outcome-forms-container .outcome-form').length;
    }

    /* ===============================
    OPEN OFFCANVAS + LOAD DATA
    ===============================*/
    $(document).on('click', '.assign-outcome-btn', function() {
        let branchId = $(this).data('branch-id');
        let branchCode = $(this).data('branch-code');

        $('#branch_id').val(branchId);
        $('#branchTitle').text('Assign PEO / PSO - ' + branchCode);
        $('#outcome-forms-container').html('');
        count = 0;

        $.ajax({
            url: `/admin/branch-outcomes/${branchId}`,
            type: 'GET',
            success: function(data) {
                if (data.outcomes.length === 0) {
                    addOutcomeForm(); // no data → empty form
                } else {
                    data.outcomes.forEach(o => addOutcomeForm(o)); // data exists → show update
                }

                let offcanvasEl = document.getElementById('assignOutcomeCanvas');
                let offcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl) || new bootstrap.Offcanvas(offcanvasEl);
                offcanvas.show();
            },
            error: function() {
                addOutcomeForm();
                let offcanvas = new bootstrap.Offcanvas(document.getElementById('assignOutcomeCanvas'));
                offcanvas.show();
            }
        });
    });

    /* ===============================
    SUBMIT FORM (CREATE + UPDATE)
    ===============================*/
    $('#outcomeForm').submit(function(e) {
        e.preventDefault();

        let forms = [];
        $('#outcome-forms-container .outcome-form').each(function() {
            forms.push({
                id: $(this).data('id') || null,
                code: $(this).find('input[name*="[code]"]').val(),
                title: $(this).find('input[name*="[title]"]').val(),
                type: $(this).find('select[name*="[type]"]').val(),
                description: $(this).find('textarea').val(),
            });
        });

        $.ajax({
            url: '/admin/branch-outcomes',
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                branch_id: $('#branch_id').val(),
                forms: forms
            },
            success: function(res) {
                let offcanvas = bootstrap.Offcanvas.getInstance(document.getElementById('assignOutcomeCanvas'));
                offcanvas.hide();
                Swal.fire('Success', res.message, 'success');
            },
            error: function(err) {
                let message = 'Something went wrong';

                // If there are validation errors, just pick the first message
                let errors = err.responseJSON?.errors;
                if (errors) {
                    for (let key in errors) {
                        if (errors[key].length) {
                            message = errors[key][0]; // first error only
                            break;
                        }
                    }
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: message // show simple alert message
                });
            }
        });
    });
</script>

@endsection