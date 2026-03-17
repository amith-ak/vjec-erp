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
                        {{$publication->employee->firstName}} {{$publication->employee->middleName}} {{$publication->employee->lastName}}
                    </a>
                </li>


                <li class="breadcrumb-item active" aria-current="page">
                    Update Publications
                </li>

            </ol>
        </nav>
        <a class="btn btn-info mb-2" href="{{ url('admin/configurations') }}">
            Configurations
        </a>

    </div>
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Update Publications Details </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('employeePublications.update',$publication->id) }}" method="POST">

                @csrf
                @method('PUT')

                <input type="hidden" name="employee_id" value="{{ $publication->employee_id }}">
                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" value="{{ $publication->title }}">
                    </div>

                    <div class="col-sm-6 mb-3">
                        <label>Type</label>
                        <select name="type" class="form-control select2Basic">

                            <option value="journal" {{$publication->type=='journal'?'selected':''}}>
                                Journal
                            </option>

                            <option value="conference" {{$publication->type=='conference'?'selected':''}}>
                                Conference
                            </option>

                        </select>
                    </div>

                    <div class="col-sm-6 mb-3">
                        <label>Indexing</label>
                        <select name="indexing" class="form-control select2Basic">

                            <option value="SCOPUS" {{$publication->indexing=='SCOPUS'?'selected':''}}>Scopus</option>

                            <option value="SCI" {{$publication->indexing=='SCI'?'selected':''}}>SCI</option>

                            <option value="SCI_Expanded" {{$publication->indexing=='SCI_Expanded'?'selected':''}}>SCI Expanded</option>

                            <option value="UGC_care" {{$publication->indexing=='UGC_care'?'selected':''}}>UGC Care</option>

                            <option value="ORC" {{$publication->indexing=='ORC'?'selected':''}}>ORC</option>

                        </select>
                    </div>

                    <div class="col-sm-6 mb-3">
                        <label>Scopus Link</label>
                        <input type="text" name="scopus_link"
                            class="form-control"
                            value="{{ $publication->scopus_link }}">
                    </div>

                    <div class="col-sm-6 mb-3">
                        <label>Scholar Link</label>
                        <input type="text" name="scholar_link"
                            class="form-control"
                            value="{{ $publication->scholar_link }}">
                    </div>

                    <div class="col-sm-6 mb-3">
                        <label>Year</label>
                        <input type="number"
                            name="year"
                            class="form-control"
                            value="{{ $publication->year }}">
                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">

                    <a href="javascript:history.back()" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary me-2">UPDATE</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@section('custom-scripts')

<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
<script>
    $(document).ready(function() {
        $('.select2Basic').select2({
            width: '100%'
        });
    });
</script>

@endsection