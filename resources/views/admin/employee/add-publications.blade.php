@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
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
                    <a href="{{ route('employees.index') }}">
                        Employees
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="javascript:history.back()">
                        {{$employee->firstName}} {{$employee->middleName}} {{$employee->lastName}}
                    </a>
                </li>


                <li class="breadcrumb-item " aria-current="page">
                    <a href="javascript:history.back()">
                        Publication
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    Create
                </li>

            </ol>
        </nav>
        <a class="btn btn-info mb-2" href="{{ url('admin/configurations') }}">
            Configurations
        </a>

    </div>
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">create Publication</h5>
        </div>
        <div class="card-body">

            <!-- Form Start -->
            <form action="{{ route('employeePublications.store') }}" method="POST" id="dynamicForm" enctype="multipart/form-data">
                @csrf

                @if ($errors->any())
                <div class="alert alert-warning" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="mb-3">
                    <div class="row">
                        <input type="hidden" name="employeeId" value="{{ $employee->id }}">

                        <div class="col-md-3">
                            <label for="published" class="form-label">
                                <h6>Have published paper ?</h6>
                            </label>
                        </div>
                        <div class="col-md-4">
                            <select class="form-control select2Basic js-example-basic-single" name="published" id="published">
                                <option value="0">Select one</option>
                                <option value="YES" @if(old('published')=="YES" ) selected @endif>YES</option>
                                <option value="NO" @if(old('published')=="NO" ) selected @endif>NO</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Table for Publications -->
                <table class="table table-bordered" id="publicationsTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th colspan="2">Title</th>
                            <th>Type</th>
                            <th>Indexing</th>
                            <th>Link</th>
                            <th>Scholar link</th>
                            <th>Year</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="dynamicTableBody">
                        <tr>
                            <td>1</td>
                            <td colspan="2">
                                <input type="text" name="publications[0][title]" class="form-control" placeholder="Publication Title" required>

                                @error('publications.0.title')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </td>
                            <td>
                                <select name="publications[0][type]" class="form-control select2Basic" required>
                                    <option value="">-- Select --</option>
                                    <option value="journal">Journal</option>
                                    <option value="conference">Conference</option>
                                </select>
                                @error('publications.0.type')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </td>
                            <td>
                                <select name="indexing[0][type]" class="form-control select2Basic" required>
                                    <option value="" @if(old('indexing[0][type]')=="" ) selected @endif>-- Select --</option>
                                    <option value="SCOPUS" @if(old('indexing[0][type]')=="SCOPUS" ) selected @endif>Scopus</option>
                                    <option value="SCI" @if(old('indexing[0][type]')=="SCI" ) selected @endif>SCI</option>
                                    <option value="SCI_Expanded" @if(old('indexing[0][type]')=="SCI_Expanded" ) selected @endif>SCI Expanded</option>
                                    <option value="UGC_care" @if(old('indexing[0][type]')=="UGC_care" ) selected @endif>UGC Care</option>
                                    <option value="ORC" @if(old('indexing[0][type]')=="ORC" ) selected @endif>ORC</option>
                                </select>
                                @error('indexing.0.type')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </td>
                            <td><input type="text" name="publications[0][scopusLink]" class="form-control" placeholder=" link" required>
                                @error('publications.0.scopusLink')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </td>
                            <td><input type="text" name="publications[0][scholarLink]" class="form-control" placeholder="Scholar link" required>
                                @error('publications.0.scholarLink')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </td>
                            <td><input type="number" name="publications[0][year]" class="form-control" placeholder="Publication Year" required>
                                @error('publications.0.year')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </td>
                            <td><button type="button" id="addRow" class="btn btn-sm btn-success">Add</button></td>
                        </tr>
                    </tbody>
                </table>
                <br>
                <!-- Submit Button -->
                <div class="d-flex justify-content-end gap-2 mt-3">

                    <a href="javascript:history.back()" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary me-2">Save</button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection

@section('custom-scripts')

<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
<script type="text/javascript">
    let index = 1; // Start index for the dynamic rows

    // Add new row on button click
    $('#addRow').click(function() {
        let newRow = `<tr>
                        <td>${index + 1}</td>
                        <td colspan="2"><input type="text" name="publications[${index}][title]" class="form-control" placeholder="Publication Title" required></td>
                        <td>
                            <select name="publications[${index}][type]" class="form-control" required>
                                <option value="">-- Select --</option>
                                <option value="journal">Journal</option>
                                <option value="conference">Conference</option>
                            </select>
                        </td>
                        <td>
                            <select name="indexing[${index}][type]" class="form-control" required>
                                <option value="">-- Select --</option>
                                <option value="SCOPUS">Scopus</option>
                                <option value="SCI">SCI</option>
                                <option value="SCI_Expanded">SCI Expanded</option>
                                <option value="UGC_care">UGC Care</option>
                                <option value="ORC">ORC</option>
                            </select>
                        </td>
                        <td><input type="text" name="publications[${index}][scopusLink]" class="form-control" placeholder="Linak" required></td>
                        <td><input type="text" name="publications[${index}][scholarLink]" class="form-control" placeholder="Scholar link" required></td>
                        <td><input type="number" name="publications[${index}][year]" class="form-control" placeholder="Publication Year" required></td>
                        <td><button type="button" class="btn btn-danger btn-sm removeRow">Remove</button></td>
                      </tr>`;
        $('#dynamicTableBody').append(newRow);
        index++;
    });

    // Remove row on "Remove" button click
    $(document).on('click', '.removeRow', function() {
        $(this).closest('tr').remove();
        index--; // Decrease index on row removal
    });

    // Show/Hide table based on the "Have you published paper?" selection
    $('#published').on('change', function() {
        if ($(this).val() == "YES") {
            $('#publicationsTable').show();
        } else {
            $('#publicationsTable').hide();
        }
    });

    // Initially hide the publications table
    $(document).ready(function() {
        $('#publicationsTable').hide();
    });

    $(document).ready(function() {
        $('.select2Basic').select2({
            width: '100%'
        });
    });
</script>

@endsection