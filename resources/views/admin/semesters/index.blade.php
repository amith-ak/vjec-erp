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
                Semesters
            </li>
        </ol>
    </nav>
    <div class="row">
        <div class="col-md-12 m-1 ">
            <a class="btn btn-info text-white float-end" data-bs-toggle="offcanvas" data-bs-target="#addSemesterCanvas">
                Add New
            </a>
        </div>

    </div>
    <div class="offcanvas offcanvas-end {{ $errors->any() ? 'show' : '' }}" id="addSemesterCanvas" tabindex="-1"
        style="{{ $errors->any() ? 'visibility:visible;' : '' }}">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title">Add Semester</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">

            <form action="{{ route('semesters.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="title" class="form-label">Title<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" value="{{old('title')}}" required>
                    @error('title')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="code" class="form-label">Code<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="code" name="code" value="{{old('code')}}" required>
                    @error('code')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('semesters.index') }}" class="btn btn-secondary"
                        data-bs-dismiss="offcanvas">Back</a>
                    <button type="submit" class="btn btn-primary me-2">SAVE </button>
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
                        <table class="datatables-basic table border-top" id="semestersTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>title</th>
                                    <th>code</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($semesters as $semester)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $semester->title }}</td>
                                    <td>{{ $semester->code }}</td>

                                    <td>
                                        <a href="{{ route('semesters.edit', $semester->id) }}"
                                            class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('semesters.destroy', $semester->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this Semester?')">Delete</button>
                                        </form>
                                    </td>

                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">No semesters found.</td>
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
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>

<script>
    $(document).ready(function() {
        $('#semestersTable').DataTable({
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
</script>

@endsection