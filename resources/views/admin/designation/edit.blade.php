@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Configuration /</span> Designation  / Update</h4>
    
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Update Designation</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('designation.update',$designation->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input name = "_method" type="hidden" value="PUT">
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
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{$designation->title}}" required>
                </div>
               
               
                
                <div class="mb-3">
                    <label>Description</label>
                    <div class="input-group input-group-merge form-send-message">
                        <textarea class="form-control message-input"                      
                        name="description">{{$designation->description}}</textarea>
                       
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">UPDATE </button>
              
            </form>
        </div>
    </div>
</div>
@endsection
@section('custom-scripts')

@endsection