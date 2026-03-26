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
                    Degree
                </li>
            </ol>
        </nav>
        <a href="{{ url('admin/configurations') }}" class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i>Back
        </a>
    </div>
    <div class="row">
        <div class="col-md-12 m-1 ">
            <a class="btn btn-info text-white float-end" data-bs-toggle="offcanvas" data-bs-target="#addDegreeCanvas">
                Add New
            </a>
        </div>
    </div>
    <div class="offcanvas offcanvas-end {{ $errors->any() ? 'show' : '' }}" id="addDegreeCanvas" tabindex="-1"
        style="{{ $errors->any() ? 'visibility:visible;' : '' }}">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title">Add Degree</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">

            <form action="{{ route('degree.store') }}" method="POST" class="pt-0">
                @csrf


                <div class="mb-3">
                    <label for="qualification_id" class="form-label">Qualification <span
                            class="text-danger">*</span></label>
                    <select name="qualification_id" id="qualification_id" class="form-control select2Basic" required>
                        <option value="">-- Select Qualification --</option>
                        @foreach ($qualifications as $type)
                        <option value="{{ $type->id }}" {{ old('qualification_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->title }}
                        </option>
                        @endforeach
                    </select>

                    @error('qualification_id')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>

                    @error('title')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="duration" class="form-label">Duration <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="duration" name="duration" value="{{ old('duration') }}"
                        required>

                    @error('duration')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">
                        Degree Structure <span class="text-danger">*</span>

                        <i class="ti tabler-info-circle text-primary fs-5" role="button" tabindex="0"
                            data-bs-toggle="popover" data-bs-trigger="focus" data-bs-placement="right"
                            data-bs-html="true" title="Degree Structure" data-bs-content="
                            <strong>Has Branches:</strong> Degree contains multiple branches (e.g., BTech, MTech).<br>
                            <strong>Has Specializations:</strong> Degree contains specializations instead of branches (e.g., PhD,PDF).
                            ">
                        </i>
                    </label>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="degree_type_flag" id="degreeHasBranches"
                            value="1" {{ old('degree_type_flag') === '1' ? 'checked' : '' }}>
                        <label class="form-check-label" for="degreeHasBranches">
                            Has Branches
                        </label>
                    </div>

                    <div class="form-check mt-1">
                        <input class="form-check-input" type="radio" name="degree_type_flag"
                            id="degreeHasSpecializations" value="0"
                            {{ old('degree_type_flag') === '0' ? 'checked' : '' }}>
                        <label class="form-check-label" for="degreeHasSpecializations">
                            Has Specializations
                        </label>
                    </div>

                    @error('degree_type_flag')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Back</button>
                    <button type="submit" class="btn btn-primary me-2">Save</button>
                </div>
            </form>
        </div>
    </div>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="assignPOCanvas" style="width: 450px;">
        <div class="offcanvas-header border-bottom pb-0">
            <h5 id="degreeTitle">Assign Program Outcomes</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <form id="poForm">
                @csrf
                <input type="hidden" name="degree_id" id="degree_id">

                <div id="po-forms-container">
                    <div class="po-form mb-3 position-relative">
                        <h6>Program Outcome <span class="count">1</span></h6>

                        <div class="mb-2">
                            <label>Code</label>
                            <input type="text" name="forms[0][code]" class="form-control" placeholder="PO1" required>
                        </div>

                        <div class="mb-2">
                            <label>Title</label>
                            <input type="text" name="forms[0][title]" class="form-control" required>
                        </div>

                        <div class="mb-2">
                            <label>Description</label>
                            <textarea name="forms[0][description]" class="form-control"></textarea>
                        </div>

                        <button type="button" class="btn btn-danger btn-sm remove-form"
                            style="position:absolute; top:10px; right:10px;">X</button>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="button" id="add-po-form" class="btn btn-info text-white">+</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Employee List Table -->
    <div class="card">
        <div class="card-body">
            <div class="card-datatable table-responsive">
                <table class="datatables-basic table border-top" id="degreesTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Qualification</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($degrees as $degree)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $degree->title }}</td>
                            <td>{{ $degree->qualification->title ?? 'N/A' }}</td>
                            <td>{{ $degree->duration }}</td>
                            <td>
                                <div class="d-inline-flex">
                                    <label class="switch switch-success gap-2 mb-0">
                                        <input type="checkbox" class="switch-input degree-toggle"
                                            data-id="{{ $degree->id }}" data-target="status-{{ $degree->id }}"
                                            {{ $degree->status ? 'checked' : '' }}>

                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>

                                        <span id="status-{{ $degree->id }}"
                                            class="switch-label {{ $degree->status ? 'text-success' : 'text-warning' }}">
                                            {{ $degree->status ? 'Active' : 'Inactive' }}
                                        </span>
                                    </label>
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('degree.edit', $degree->id) }}"
                                    class="btn btn-sm btn-warning m-1">Edit</a>
                                <button class="btn btn-sm btn-primary assign-po-btn m-1"
                                    data-degree-id="{{$degree->id}}"
                                    data-degree-title="{{$degree->title}}">
                                    Assign PO
                                </button>
                                <form action="{{ route('degree.destroy', $degree->id) }}" method="POST"
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger m-1"
                                        onclick="return confirm('Are you sure you want to delete this degree?')">Delete</button>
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
@section('scripts')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>

<script>
    document.addEventListener('change', function(e) {

        if (!e.target.classList.contains('degree-toggle')) return;

        const toggle = e.target;
        const degreeId = toggle.dataset.id;
        const status = toggle.checked ? 1 : 0;
        const label = document.getElementById(toggle.dataset.target);

        // UI update
        label.textContent = status ? 'Active' : 'Inactive';
        label.classList.toggle('text-success', status === 1);
        label.classList.toggle('text-warning', status === 0);

        toggle.disabled = true;

        fetch("{{ route('degrees.toggleStatus') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute('content')
                },
                body: JSON.stringify({
                    id: degreeId,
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

    $(document).ready(function() {
        document.addEventListener('shown.bs.offcanvas', function(event) {
            const offcanvas = event.target;

            $(offcanvas).find('.select2Basic').select2({
                width: '100%',
                dropdownParent: $(offcanvas),
                allowClear: true,
            });
        });
        table = $('#degreesTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            lengthChange: true,
            info: false,
            pageLength: 20,
            lengthMenu: [10, 20, 50, 100],

            dom: "<'row mb-2'<'col-md-6'l><'col-md-6 d-flex justify-content-end'f>>" +
                "rt" +
                "<'row mt-2'<'col-md-6'i><'col-md-6 d-flex justify-content-end'p>>",
            columnDefs: [{
                targets: [0, 3],
                orderable: false
            }]
        });

    });

    //info 
    document.addEventListener('DOMContentLoaded', function() {
        const popoverTriggerList = [].slice.call(
            document.querySelectorAll('[data-bs-toggle="popover"]')
        );

        popoverTriggerList.map(function(popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl);
        });
    });
    /*===============================
    ADD PROGRAM OUTCOME
    ===============================*/
    let count = 1;

    /* ===============================
    ADD PO FORM
    ===============================*/
    function addPOForm(data = {}) {

        let formHtml = `
    <div class="po-form mb-3 position-relative" data-id="${data.id ?? ''}">

        <button type="button" class="btn btn-sm btn-danger remove-form"
            style="position:absolute; top:10px; right:10px;">✕</button>

        <h5>Program Outcome <span class="count">${count + 1}</span></h5>

        <div class="row">
            <div class="col-sm-6 mb-3">
                <label>Code</label>
                <input type="text" name="forms[${count}][code]" 
                    class="form-control" value="${data.code ?? ''}" placeholder="PO1" required>
            </div>

            <div class="col-sm-6 mb-3">
                <label>Title</label>
                <input type="text" name="forms[${count}][title]" 
                    class="form-control" value="${data.title ?? ''}" required>
            </div>

            <div class="col-sm-12 mb-3">
                <label>Description</label>
                <textarea name="forms[${count}][description]" 
                    class="form-control">${data.description ?? ''}</textarea>
            </div>
        </div>
    </div>`;

        $('#po-forms-container').append(formHtml);
        count++;
    }

    /* ===============================
    ADD BUTTON (ONLY ONE HANDLER)
    ===============================*/
    $(document).on('click', '#add-po-form', function() {
        addPOForm();
    });

    /* ===============================
    REMOVE PO FORM (WITH CONFIRM)
    ===============================*/
    $(document).on('click', '.remove-form', function() {

        let row = $(this).closest('.po-form');
        let poId = row.data('id'); // existing PO ID

        // If exists in DB → confirm + delete
        if (poId) {

            Swal.fire({
                title: 'Are you sure?',
                text: 'This Program Outcome will be deleted!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, cancel',
                reverseButtons: true
            }).then((result) => {

                if (result.isConfirmed) {

                    $.ajax({
                        url: `/admin/degree-pos/${poId}`,
                        type: 'DELETE',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },

                        success: function(res) {

                            row.remove();
                            reIndexPOForms();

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
            reIndexPOForms();
        }
    });
    /* ===============================
        reindex
        ===============================*/
    function reIndexPOForms() {

        $('#po-forms-container .po-form').each(function(index) {

            $(this).find('.count').text(index + 1);

            $(this).find('input, textarea').each(function() {

                let name = $(this).attr('name');

                if (name) {
                    name = name.replace(/forms\[\d+\]/, `forms[${index}]`);
                    $(this).attr('name', name);
                }
            });
        });

        count = $('#po-forms-container .po-form').length;
    }
    /* ===============================
    OPEN OFFCANVAS + LOAD DATA
    ===============================*/
    $(document).on('click', '.assign-po-btn', function() {

        let degreeId = $(this).data('degree-id');
        let title = $(this).data('degree-title');

        $('#degree_id').val(degreeId);
        $('#degreeTitle').text('Assign Program Outcome - ' + title);

        $('#po-forms-container').html('');
        count = 0;

        $.ajax({
            url: '/admin/degree-pos/' + degreeId,
            type: 'GET',

            success: function(data) {

                if (data.length === 0) {
                    addPOForm();
                } else {
                    data.forEach(po => addPOForm(po));
                }

                let offcanvasEl = document.getElementById('assignPOCanvas');

                let offcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl);

                if (!offcanvas) {
                    offcanvas = new bootstrap.Offcanvas(offcanvasEl);
                }

                offcanvas.show();
            },

            error: function() {
                addPOForm();

                let offcanvas = new bootstrap.Offcanvas(
                    document.getElementById('assignPOCanvas')
                );
                offcanvas.show();
            }
        });
    });

    /* ===============================
    SUBMIT (UPDATE + CREATE)
    ===============================*/
    $('#poForm').submit(function(e) {
        e.preventDefault();

        let forms = [];

        $('#po-forms-container .po-form').each(function() {

            forms.push({
                id: $(this).data('id') || null,
                code: $(this).find('input[name*="[code]"]').val(),
                title: $(this).find('input[name*="[title]"]').val(),
                description: $(this).find('textarea').val()
            });
        });

        $.ajax({
            url: "{{ url('/admin/degree-pos') }}",
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                degree_id: $('#degree_id').val(),
                forms: forms
            },

            success: function(res) {

                let offcanvas = bootstrap.Offcanvas.getInstance(
                    document.getElementById('assignPOCanvas')
                );
                offcanvas.hide();

                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: res.message
                });
            },

            error: function(err) {

                let errors = err.responseJSON?.errors;
                let message = '';

                if (errors) {
                    $.each(errors, function(key, value) {
                        message += value[0] + '<br>';
                    });
                } else {
                    message = 'Something went wrong';
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    html: message
                });
            }
            
        });
    });
</script>
@endsection