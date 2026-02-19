@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Configuration /</span> Employment Status  / Update</h4>
    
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