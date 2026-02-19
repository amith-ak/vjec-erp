@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-custom-icon">
                    <li class="breadcrumb-item">
                        <a href="{{ url('admin/configurations') }}">Dashboard</a>
                        <i class="breadcrumb-icon icon-base ti tabler-chevron-right align-middle icon-xs"></i>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('scheme.index') }}">Schemes</a>
                        <i class="breadcrumb-icon icon-base ti tabler-chevron-right align-middle icon-xs"></i>

                    </li>
                    <li class="breadcrumb-item active">
                        <a href="javascript:void(0);">Create</a>
                    </li>
                </ol>
            </nav>
        </div>
        <div class="col-md-4">
            <a class="btn btn-info mb-2" href="{{url('admin/configurations')}}" style="float:right;"> Configurations</a>
        </div>


    </div>
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Create Scheme</h5>
        </div>
        <div class="card-body">
            <form action="{{ url('admin/scheme/store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label">Title<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>
                <div class="mb-4">
                    <label for="effectiveYear" class="form-label">Effective Year<span
                            class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="effectiveYear" name="effectiveYear" required>
                </div>
                <button type="submit" class="btn btn-primary me-2">SAVE</button>
                <a href="{{ route('scheme.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection