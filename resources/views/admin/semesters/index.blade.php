@extends('layouts.admin.app')
@section('content')

<div class="container-xxl flex-grow-1 container-p-y">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ url('admin/configurations') }}">
                    <i class="fa-solid fa-house-crack"></i> Dashboard
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Semesters</li>

            <li class="ms-auto">
                <a href="javascript:history.back()" class="btn btn-sm btn-outline-secondary">
                    <i class="ti ti-arrow-left me-1"></i> Back
                </a>
            </li>
        </ol>
    </nav>
    <div class="row">
        <div class="col-md-12 m-1">
            <a class="btn btn-info" href="{{ route('semesters.create') }}" style="float:right;">
                Add New
            </a>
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
                                    <th>Title</th>
                                    <th>Code</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($semesters as $semester)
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
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


</div>
@endsection
