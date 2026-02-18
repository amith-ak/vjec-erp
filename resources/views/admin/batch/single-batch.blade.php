@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-3">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ url('admin/configurations') }}">
                            <i class="fa-solid fa-house-crack"></i> Dashboard
                        </a>
                    </li>
                    <li class="breadcrumb-item " aria-current="page">Academic Batches</li>
                    <li class="breadcrumb-item active" aria-current="page">Batch Details</li>

                    <li class="ms-auto ">
                        <a href="javascript:history.back()" class="btn btn-sm btn-outline-secondary">
                            <i class="ti ti-arrow-left me-1"></i> Back
                        </a>
                    </li>
                </ol>
            </nav>
        </div>
        <div class="col-md-4 text-end">
            <a class="btn btn-info mb-2" href="{{ url('admin/configurations') }}">
                Configurations
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0"> Batch Details</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        @foreach($batch_branches as $key=>$batch_branch)
                        <tr>
                            <td>{{$key+1}}</td>
                            <td>{{$batch_branch->viewBranch->title}} </td>
                            <td><a href="{{url('admin/batch/branch/delete/'.$batch_branch->id)}}"
                                    class="btn btn-danger">X</a> </td>
                        </tr>
                        @endforeach
                    </table>

                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Add Branches</h5>
                </div>
                <div class="card-body">
                    <form class="form-control" method="post" action="{{url('admin/branch/assign/'.$batch->id)}}"
                        enctype="multipart/form-data">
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
                            <label for="select2Primary" class="form-label">Branch</label>
                            <div class="select2-primary">
                                <select id="select2Primary" class="select2 form-select" multiple name="branchId[]"
                                    id="branch_id">
                                    @foreach ($branches as $type)
                                    @if(!App\Models\BatchBranch::where('branch_id',$type->id)->exists())
                                    <option value="{{ $type->id }}"
                                        {{ old('branch_id') == $type->id ? 'selected' : '' }}>
                                        {{ $type->title }}
                                    </option>
                                    @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <button class="btn btn-primary" type="submit">ASSIGN</button>
                    </form>

                </div>
            </div>
        </div>
    </div>

</div>
@endsection
@section('custom-scripts')

<script>
$(document).ready(function() {
    $('.js-example-basic-single').select2();
    $('.js-example-basic-multiple').select2();
});
</script>
@endsection