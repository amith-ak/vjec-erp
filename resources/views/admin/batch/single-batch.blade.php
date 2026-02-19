@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-3">
        <div class="col-md-12">
            <nav aria-label="breadcrumb">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-custom-icon">
                        <li class="breadcrumb-item">
                            <a href="{{ url('admin/configurations') }}">Dashboard</a>
                            <i class="breadcrumb-icon icon-base ti tabler-chevron-right align-middle icon-xs"></i>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('batches.index') }}"> Academic Batches</a>
                            <i class="breadcrumb-icon icon-base ti tabler-chevron-right align-middle icon-xs"></i>

                        </li>
                        <li class="breadcrumb-item active">
                            <a href="javascript:void(0);">Batch Details</a>
                        </li>

                        <li class="ms-auto">
                            <a href="javascript:history.back()" class="btn btn-sm btn-outline-secondary">
                                <i class="icon-base ti tabler-arrow-left me-1"></i> Back
                            </a>
                        </li>
                    </ol>
                </nav>

                <div class="row mb-2">
                    <div class="col-md-12">
                        <a class="btn btn-info float-end" href="{{ url('admin/configurations') }}">
                            Configurations
                        </a>
                    </div>
                </div>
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