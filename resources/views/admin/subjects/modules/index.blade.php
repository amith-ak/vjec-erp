@extends('layouts.admin.app')

@section('content')
<style>
    .swal-btn {
        min-width: 140px;
    }

    .toggle-sub {
        transition: transform .2s ease;
    }

    tr.shown .toggle-sub {
        transform: rotate(90deg);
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
                <li class="breadcrumb-item">
                    <a href="{{ route('subjects.index') }}">
                        {{-- <i class="icon-base ti tabler-book me-1"></i> --}}
                        Subjects
                    </a>
                </li>
                <li class="breadcrumb-item active">
                    Modules - {{ $subject->title }}
                </li>
            </ol>
        </nav>

        <a href="{{ route('subjects.index') }}"
            class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i> Back
        </a>
    </div>
    <div class="row">
        <div class="col-xl-12">
            <div class="nav-align-top ">
                <ul class="nav nav-pills me-3" role="tablist">
                    <li class="nav-item">
                        <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
                            data-bs-target="#nav-module" aria-controls="nav-module"
                            aria-selected="true">
                            Module
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                            data-bs-target="#navs-submodule"
                            aria-controls="navs-submodule" aria-selected="false">
                            SubModule
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                            data-bs-target="#navs-co"
                            aria-controls="navs-co" aria-selected="false">
                            Course Outcome
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                            data-bs-target="#navs-QnBank"
                            aria-controls="navs-QnBank" aria-selected="false">
                            Question Bank
                        </button>
                    </li>


                </ul>
            </div>
        </div>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="nav-module" role="tabpanel">
            <div class="card mt-2">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <a href="{{ route('subject-modules.create',$subject->id) }}"
                                class="btn btn-info float-end">
                                <i class="icon-base ti tabler-plus me-1"></i> Add Module
                            </a>
                        </div>
                    </div>
                    <div class="card-datatable table-responsive pt-0">
                        <table class="table border-top" id="modulesTable">
                            <thead>
                                <tr>
                                    {{-- <th>#</th> --}}
                                    <th width="20"></th>
                                    <th>Module No</th>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

      <div class="tab-pane fade" id="navs-co" role="tabpanel">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-8">
                                <h5>Course Outcome</h5>
                            </div>
                            <div class="col-md-4">
                                <a class="btn btn-info text-white float-end" data-bs-toggle="offcanvas" data-bs-target="#addEmpQualificationCanvas">
                                    Add New
                                </a>
                            </div>
                        </div>

                    </div>
                    <div class="offcanvas offcanvas-end offcanvas-large {{ $errors->any() ? 'show' : '' }}" id="addEmpQualificationCanvas" tabindex="-1"
                        style="{{ $errors->any() ? 'visibility:visible;' : '' }}">
                        <div class="offcanvas-header border-bottom">
                            <h5 class="offcanvas-title">Add Qualification</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                        </div>

                        <div class="offcanvas-body">
                            <form action="{{ route('employeeQualification.store',$employee->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="row">
                                    <div class="col-sm-6 mb-3 form-group">
                                        <label for="qualification_id" class="form-label">Qualification <span class="text-danger">*</span></label>
                                        <select name="qualification_id" id="qualifications" class="form-control select2Basic" required>

                                            <option value="">-- Select --</option>
                                            @foreach ($qualifications as $qualification)
                                            <option value="{{ $qualification->id }}" {{ old('qualification_id') == $qualification->id ? 'selected' : '' }}>
                                                {{ $qualification->title }}
                                            </option>
                                            @endforeach
                                        </select>


                                    </div>
                                    <div class="col-sm-6 mb-3 form-group">
                                        <label for="degree_id" class="form-label">Degree <span class="text-danger">*</span></label>
                                        <select name="degree_id" id="degree" class="form-control select2Basic" required>
                                            <option value="">-- Select --</option>
                                        </select>
                                    </div>

                                    <div class="col-sm-6 mb-3">
                                        <label for="stream" class="form-label">Specializations<span class="text-danger"></span></label>
                                        <input type="text" class="form-control" id="stream" name="stream" value="{{$employee->stream}}" required>
                                        @error('stream')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <label for="institution" class="form-label">Institution<span class="text-danger"></span></label>
                                        <input type="text" class="form-control" id="institution" name="institution" required>
                                        @error('institution')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <label for="university" class="form-label">University<span class="text-danger"></span></label>
                                        <input type="text" class="form-control" id="university" name="university" required>
                                        @error('university')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <label for="grade" class="form-label">Grade / CGPA<span class="text-danger"></span></label>
                                        <input type="text" class="form-control" id="grade" name="grade" required>
                                        @error('grade')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <label for="percentage" class="form-label">Percentage<span class="text-danger"></span></label>
                                        <input type="text" class="form-control" id="percentage" name="percentage" required>
                                        @error('percentage')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>


                                    <div class="col-sm-6 mb-3">
                                        <label for="regYear" class="form-label"> Year of Registration<span class="text-danger">*</span></label>

                                        <select
                                            id="regYear" class="select2Basic form-select"
                                            data-style="btn-transparent"
                                            data-icon-base="ti"
                                            data-tick-icon="ti-check text-white"
                                            name="regYear" required>
                                            <option value="" @if(old('regYear')=="" ) selected @endif>-- Select --</option>
                                            @for($i = $startYear;$i <= Carbon\Carbon::now()->year;$i++ )
                                                <option value="{{$i}}" @if(old('regYear')==$i) selected @endif>{{$i}}</option>
                                                @endfor
                                        </select>
                                        @error('regYear')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <label for="passingYear" class="form-label"> Year of Passing<span class="text-danger">*</span></label>
                                        <select
                                            id="passingYear" class="select2Basic form-select"
                                            data-style="btn-transparent"
                                            data-icon-base="ti"
                                            data-tick-icon="ti-check text-white"
                                            name="passingYear" required>
                                            <option value="" @if(old('passingYear')=="" ) selected @endif>-- Select --</option>
                                            @for($i = $startYear;$i <= Carbon\Carbon::now()->year;$i++ )
                                                <option value="{{$i}}" @if(old('passingYear')==$i) selected @endif>{{$i}}</option>
                                                @endfor
                                        </select>
                                        @error('passingYear')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-sm-6 mb-3">
                                        <label class="form-label" for="priority">Priority</label>
                                        <input type="number" name="priority" id="priority" class="form-control" aria-label="" />
                                        @error('priority')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-sm-6 mb-3">
                                        <label class="form-label" for="remarks">Remarks</label>
                                        <textarea class="form-control" name="remarks" id="remarks"></textarea>
                                        @error('remarks')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror

                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <label class="form-label" for="certificate">Certificate</label>
                                        <input type="file" name="certificate" id="certificate" class="form-control" aria-label="" />
                                        @error('certificate')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>


                                </div>
                                <div class="d-flex justify-content-end gap-2 mt-3">
                                    <button type="button" data-bs-dismiss="offcanvas" class="btn btn-secondary">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>

                            </form>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="card-datatable table-responsive">
                            <table class="table table-bordered table-responsive" id="sortable-table"
                                data-model="EmployeeQualification" data-employee-id="{{ $employee->id }}">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Degree</th>
                                        <th>Stream</th>
                                        <th>University / Institution</th>
                                        <th>Percentage / CGPA</th>
                                        <th>From - To</th>
                                        <th> Certificate</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="sortable" data-model="EmployeeQualification"
                                    data-employee-id="{{ $employee->id }}">
                                    @forelse($empQualifications as $empQualification)
                                    <tr data-id="{{ $empQualification->id }}">
                                        <td>
                                            {{ $empQualification->priority }}
                                        </td>
                                        <td>
                                            {{ $empQualification->viewDegree?->title }}

                                        </td>
                                        <td>
                                            {{$empQualification->stream}}

                                        </td>
                                        <td>
                                            {{$empQualification->institution}} / {{$empQualification->university}}
                                        </td>
                                        <td>
                                            @if($empQualification->percentage)
                                            {{$empQualification->percentage}} %
                                            @endif
                                            /
                                            @if($empQualification->grade)
                                            {{$empQualification->grade}}
                                            @endif

                                        </td>
                                        <td>
                                            {{$empQualification->registrationYear}} - {{$empQualification->yearOfPassing}}
                                        </td>
                                        <td>
                                            @if($empQualification->certificate)
                                            <a href="{{ asset($empQualification->certificate) }}" target="_blank">
                                                <i class="icon-base ti tabler-file"></i> View
                                            </a>
                                            @else
                                            -
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{url('admin/employee/qualification/edit/'.$empQualification->id)}}"
                                                class="btn btn-warning btn-sm m-1">Edit</a>
                                            <form action="{{ route('employeeQualification.delete', $empQualification->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure you want to delete this qualification?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>


                                    </tr>
                                    @empty
                                    @endforelse

                                </tbody>
                            </table>
                            <!-- <div class="row" style="padding-top:5px;">
                                <div class="col-md-6">
                                </div>
                                <div class="col-md-6">
                                    <button id="save-order" class="btn btn-primary btn-sm" style="float: right;">Save
                                        Order</button>

                                </div>
                            </div> -->


                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection

@section('custom-scripts')

<script>
    $(function() {

        let table = $('#modulesTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('subject-modules.index',$subject->id) }}",

            columns: [{
                    data: null,
                    defaultContent: '<i class="icon-base ti tabler-chevron-right toggle-sub text-primary"></i>',
                    orderable: false,
                    searchable: false,
                    className: 'text-center'
                },
                {
                    data: 'module_no'
                },
                {
                    data: 'title'
                },
                {
                    data: 'status_badge',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'action',
                    orderable: false,
                    searchable: false
                },
            ]
        });


        // Whole row clickable
        $('#modulesTable tbody').on('click', 'tr', function(e) {

            // Prevent trigger when clicking buttons or links
            if ($(e.target).closest('button, a, form').length) {
                return;
            }

            let tr = $(this);
            let row = table.row(tr);

            if (!row.data()) return;

            // If already open → collapse it
            if (row.child.isShown()) {

                row.child.hide();
                tr.removeClass('shown');

                tr.find('.toggle-sub')
                    .removeClass('ti-chevron-down')
                    .addClass('ti-chevron-right');

                return;
            }

            // Collapse all other rows
            table.rows().every(function() {
                if (this.child.isShown()) {
                    this.child.hide();
                    $(this.node()).removeClass('shown');
                    $(this.node()).find('.toggle-sub')
                        .removeClass('ti-chevron-down')
                        .addClass('ti-chevron-right');
                }
            });

            // Open clicked row
            row.child(row.data().submodules).show();
            tr.addClass('shown');

            tr.find('.toggle-sub')
                .removeClass('ti-chevron-right')
                .addClass('ti-chevron-down');

        });

    });

    document.addEventListener('click', function(e) {

        const button = e.target.closest('.btn-delete');
        if (!button) return;

        e.preventDefault();

        const form = button.closest('.delete-form');
        if (!form) return;

        Swal.fire({
            title: 'Are you sure?',
            text: 'Deleting this module will also delete all related sub-modules. This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Confirm',
            cancelButtonText: 'Cancel',
            reverseButtons: true,
            buttonsStyling: false,
            customClass: {
                confirmButton: 'btn btn-danger swal-btn',
                cancelButton: 'btn btn-secondary me-2 swal-btn'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });

    });
</script>

@endsection