@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
     <div class="row">
        <div class="col-md-8">
          <h4 class="py-3 mb-4"><span class="text-muted fw-light">Configuration /</span> Department  / Update</h4>
        </div>
        <div class="col-md-4">
          <a class="btn btn-info" href="{{url('admin/configurations')}}"  style="float:right;"> Configurations</a>  
        </div>
       

    </div>
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Update Department</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('department.update',$department->id) }}" method="POST">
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
                    <input type="text" class="form-control" id="title" name="title" value="{{$department->title}}" required>
                </div>
                <div class="mb-3">
                    <label for="code" class="form-label">Branch code<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="code" name="code" value="{{$department->code}}" required>
                </div>
                <div class="mb-3">
                    <label for="code" class="form-label">Branch </label>
                    <select class="form-control select2 js-example-basic-single " name="branch_id" id="branch_id">
                    <option value="0" >Select one</option>
                    
                    @foreach($branches as $branch)
                    <option value="{{$branch->id}}" @if($department->branch_id == $branch->id) selected @endif>{{$branch->title}}</option>
                    @endforeach
                    </select>  
                        @if ($errors->has('branch_id'))
                        <span class="help-block">
                            <small style="color: red;">{{ $errors->first('branch_id') }}</small>
                        </span>
                    @endif
                </div>
                
                <div class="mb-3">
                    <label for="branch" class="form-label">Established date<span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="establishedDate" name="establishedDate" value="{{$department->establishedDate}}">
                </div>
                <div class="mb-3">
                    <label for="location" class="form-label">Location<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="location" name="location" value="{{$department->location}}">
                </div>
                <button type="submit" class="btn btn-primary">UPDATE </button>
              
            </form>
        </div>
    </div>
</div>
@endsection
@section('custom-scripts')
<script>
     $(document).ready(function() {
        $('.select2').select2();
    $('.js-example-basic-single').select2();
     $('.js-example-basic-multiple').select2();
     


});
</script>
@endsection