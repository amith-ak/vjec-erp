@extends('layouts.admin.app')
@section('content')
<style>
.card:hover {
    transform: translateY(-2px);
    transition: 0.2s ease;
}
.modern-card {
    box-shadow:
        0 10px 25px rgba(0, 0, 0, 0.5),
        0 4px 10px rgba(0, 0, 0, 0.5);
}
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-3">
        <div class="col-md-12">
            <nav aria-label="breadcrumb">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ url('admin/configurations') }}">
                                <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
                        </li>

                        <li class="breadcrumb-item">
                            <a href="{{ route('batches.index') }}">AcademicBatches</a>
                        </li>

                        <li class="breadcrumb-item active" aria-current="page">
                            BATCH : {{$batch->title}}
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
                    <h5 class="card-title mb-0"><b>BATCH : {{$batch->title}}</b> </h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        @foreach($batch_branches as $key=>$batch_branch)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $batch_branch->viewBranch->title }} - {{ $batch_branch->division }}</td>
                            <td>
                                <a href="{{ url('admin/batch/branch/delete/'.$batch_branch->id) }}"
                                    class="btn btn-sm btn-danger m-1"><i class="icon-base ti tabler-trash"></i></a>

                                <a class="btn btn-sm btn-primary " data-bs-toggle="collapse"
                                    href="#collapse{{ $batch_branch->id }}" role="button" aria-expanded="false">
                                    View
                                </a>
                            </td>
                        </tr>

                        <tr class="collapse" id="collapse{{ $batch_branch->id }}">
                            <td colspan="3">
                                <div class="card modern-card border-1 rounded-3">
                                    <div class="card-body">
                                        <div class="row align-items-center">

                                            {{-- Left Info --}}
                                            <div class="col-md-8">
                                                <div class="d-flex flex-wrap gap-4">

                                                    <div>
                                                        <small class="text-muted">Division</small>
                                                        <div class="fw-semibold">
                                                            {{ $batch_branch->division }}
                                                        </div>
                                                    </div>

                                                    <div>
                                                        <small class="text-muted">Sanctioned Count</small>
                                                        <div class="fw-semibold">
                                                            {{ $batch_branch->sanctionedCount }}
                                                        </div>
                                                    </div>

                                                    <div>
                                                        <small class="text-muted">Ongoing Semesters</small>
                                                        <div class="fw-semibold text-success">
                                                            {{ $batch_branch->ongoingSemesters->count() }}
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                            {{-- Right Actions --}}
                                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                                <a href="{{ route('batch.semester.create', $batch_branch->id) }}"
                                                    class="btn btn-warning btn-sm px-4">
                                                    <i class="icon-base ti tabler-plus me-1"></i>
                                                    Add Semester
                                                </a>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </td>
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
                            <label class="form-label">Branch</label>

                            @php
                            $assignedBranchIds = \App\Models\BatchBranch::where('academic_batch_id', $batch->id)
                            ->pluck('branch_id')
                            ->toArray();
                            @endphp

                            <select class=" form-select select2Basic" name="branchId[]">
                                <option value="">-- Select Branch --</option>
                                @foreach ($branches as $type)
                                <option value="{{ $type->id }}">{{ $type->title }}</option>

                                @endforeach

                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="division" class="form-label">Division<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="division" name="division"
                                value="{{old('division')}}" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="sanctionedCount" class="form-label">Sanctioned Count<span
                                    class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="sanctionedCount" name="sanctionedCount"
                                value="{{old('sanctionedCount')}}" required>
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
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>

<script>
$(document).ready(function() {
    $('.select2Basic').select2({
        width: '100%',
        allowClear: true
    })
});
</script>
@endsection