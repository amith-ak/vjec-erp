@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
<h4 class="py-3 mb-4"><span class="text-muted fw-light">VJEC /</span> {{$employee->firstName}}@if($employee->middleName)&nbsp;{{$employee->middleName}} @endif @if($employee->lastName)&nbsp;{{$employee->lastName}} @endif/ Publication / Create</h4>
   
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Details</h5>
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
                            <label for="published" class="form-label"><h6>Have  published paper ?</h6></label>
                        </div>
                        <div class="col-md-4">
                            <select class="form-control select2 js-example-basic-single" name="published" id="published">
                                <option value="0">Select one</option>
                                <option value="YES" @if(old('published') == "YES") selected @endif>YES</option>
                                <option value="NO" @if(old('published') == "NO") selected @endif>NO</option>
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
                            </td>
                            <td>
                                <select name="publications[0][type]" class="form-control" required>
                                    <option value="journal">Journal</option>
                                    <option value="conference">Conference</option>
                                </select>
                            </td>
                            <td>
                                <select name="indexing[0][type]" class="form-control" required>
                                    <option value="" @if(old('indexing[0][type]') == "") selected @endif>Select One</option>
                                    <option value="SCOPUS" @if(old('indexing[0][type]') == "SCOPUS") selected @endif>Scopus</option>
                                    <option value="SCI" @if(old('indexing[0][type]') == "SCI") selected @endif>SCI</option>
                                    <option value="SCI_Expanded" @if(old('indexing[0][type]') == "SCI_Expanded") selected @endif>SCI Expanded</option>
                                    <option value="UGC_care" @if(old('indexing[0][type]') == "UGC_care") selected @endif>UGC Care</option>
                                    <option value="ORC" @if(old('indexing[0][type]') == "ORC") selected @endif>ORC</option>
                                </select>
                            </td>
                            <td><input type="text" name="publications[0][scopusLink]" class="form-control" placeholder=" link" required></td>
                            <td><input type="text" name="publications[0][scholarLink]" class="form-control" placeholder="Scholar link" required></td>
                            <td><input type="number" name="publications[0][year]" class="form-control" placeholder="Publication Year" required></td>
                            <td><button type="button"  id="addRow"><i class="fa fa-plus"></i></button></td>
                        </tr>
                    </tbody>
                </table>
                <br>
                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
</div>

@endsection

@section('custom-scripts')
<script type="text/javascript">
    let index = 1; // Start index for the dynamic rows

    // Add new row on button click
    $('#addRow').click(function() {
        let newRow = `<tr>
                        <td>${index + 1}</td>
                        <td colspan="2"><input type="text" name="publications[${index}][title]" class="form-control" placeholder="Publication Title" required></td>
                        <td>
                            <select name="publications[${index}][type]" class="form-control" required>
                                <option value="journal">Journal</option>
                                <option value="conference">Conference</option>
                            </select>
                        </td>
                        <td>
                            <select name="indexing[${index}][type]" class="form-control" required>
                                <option value="">Select One</option>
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
                        <td><button type="button" class="btn btn-danger removeRow">Remove</button></td>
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
</script>

@endsection
