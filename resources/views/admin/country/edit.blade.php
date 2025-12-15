@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
     <div class="row">
        <div class="col-md-8">
        <h4 class="py-3 mb-4"><span class="text-muted fw-light">Configuration /</span> Country / Create</h4>
        </div>
        <div class="col-md-4">
          <a class="btn btn-info" href="{{url('admin/configurations')}}"  style="float:right;"> Configurations</a>  
        </div>
       

    </div>
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Update Country</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('country.update',$country->id) }}" method="POST" enctype="multipart/form-data">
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
                    <label for="title" class="form-label">Title<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" required value="{{$country->title}}">
                </div>
                <button type="submit" class="btn btn-primary">UPDATE</button>
                <a href="{{ route('country.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection