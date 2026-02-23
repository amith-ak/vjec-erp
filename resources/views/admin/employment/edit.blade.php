@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Breadcrumb -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                {{-- <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}"><i class="icon-base ti tabler-home me-1"></i>Dashboard</a>
                </li> --}}

                <li class="breadcrumb-item">
                    <a href="{{ url('admin/configurations') }}">
                        <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
                </li>

                <li class="breadcrumb-item">
                    <a href="{{ route('employment-status.index') }}">Employment Status</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    Edit
                </li>
            </ol>
        </nav>
        <a href="{{ route('employment-status.index') }}" 
            class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i>
            <span class="text-muted">Back</span>
        </a>

    </div>
    
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Update Employment Status</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('employment-status.update',$employment->id) }}" method="POST" enctype="multipart/form-data">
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
                    <label for="title" class="form-label">Title<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" value="{{$employment->title}}" required>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('employment-status.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save</button>

                    
                </div>
              
            </form>
        </div>
    </div>
</div>
@endsection
@section('custom-scripts')

@endsection