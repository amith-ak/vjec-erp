@extends('layouts.admin.app')
@section('content')

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row mb-3">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ url('admin/configurations') }}">
                            <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
                    </li>

                    <li class="breadcrumb-item">
                        <a href="{{ route('branches.index') }}">Branches</a>
                    </li>

                    <li class="breadcrumb-item active" aria-current="page">
                        Edit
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


    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Edit Branch</h5>


        </div>
        <div class="card-body">

            <form action="{{ route('branches.update',$branch->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input name="_method" type="hidden" value="PUT">

                <div class="mb-3">
                    <label class="form-label">Degree
                    </label>

                    <select name="degree_id" class="form-select" required>
                        <option value="">-- Select Degree --</option>

                        @foreach($degrees as $degree)
                        <option value="{{ $degree->id }}"
                            {{ old('degree_id', $branch->degree_id ?? '') == $degree->id ? 'selected' : '' }}>
                            {{ $degree->title }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{$branch->title}}" required>
                </div>
                <div class="mb-3">
                    <label for="code" class="form-label">Branch code</label>
                    <input type="text" class="form-control" id="code" name="code" value="{{$branch->code}}" required>
                </div>
                <div class="mb-4">
                    <label for="branch" class="form-label">Established date</label>
                    <input type="date" class="form-control" id="establishedDate" name="establishedDate"
                        value="{{$branch->establishedDate}}">
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="submit" class="btn btn-primary me-2">UPDATE </button>
                    <a href="{{ route('branches.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection