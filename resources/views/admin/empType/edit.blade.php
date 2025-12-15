@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Configuration /</span> Employee Type / Update</h4>
    
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Update Employee Type</h5>
        </div>
        <div class="card-body">
        <form action="{{route('employeeTypes.update',$type->id)}}" method="post" name="typeForm" class="form-horizontal" enctype="multipart/form-data">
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
                   <input type="hidden" name="id" id="id">
                    <div class="form-group">
                        <label for="title" class="col-sm-2 control-label">Title<span class="text-danger">*</span></label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" id="title" name="title" placeholder="Enter Type" value="{{$type->title}}" required >
                            <div class="error" id="titleError"></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="code" class="col-sm-2 control-label">Code<span class="text-danger">*</span></label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" id="code" name="code" placeholder="Enter code" value="{{$type->code}}" required >
                            <div class="error" id="codeError"></div>
                        </div>
                    </div>
                    <!-- <div class="form-group">
                    <label class="form-label" for="category">Category</label>
                        <select
                            id="form-repeater-1-1" class="select2 form-select"
                            data-style="btn-transparent"
                            data-icon-base="ti"
                            data-tick-icon="ti-check text-white"
                            name="category"
                            > 
                            <option value="" @if(old('category') == "") selected @endif>Select one</option>
                            <option value="academic" @if($type->category == "academic") selected @endif >Academic</option>
                            <option value="non_academic" @if($type->category == "non_academic") selected @endif>Non Academic</option>
                        
                        </select>
                        <div class="error" id="categoryError"></div>

                    </div> -->
     
                  <br>
                    <div class="col-sm-offset-2 col-sm-10">
                     <button type="submit" class="btn btn-primary" id="savedata" value="create-type">Save Type
                     </button>
                    </div>
                </form>
        </div>
    </div>
</div>
@endsection