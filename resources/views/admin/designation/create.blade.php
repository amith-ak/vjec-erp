@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Configuration /</span> Designation  / Create</h4>
    
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Create Designation</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('designation.store') }}" method="POST" enctype="multipart/form-data">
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
                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" value="{{old('title')}}" required>
                </div>
                <div class="mb-3">
                    <label for="experience_required" class="form-label">Experience Required <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="experience_required" name="experience_required" value="{{old('experience_required')}}" required>
                </div>
                
                <div class="mb-3">
                    <label for="code" class="form-label">Grade <span class="text-danger">*</span></label>
                    <select class="form-control select2 js-example-basic-single " name="grade" id="grade">
                    <option value="0" >Select one</option>
                    
                    @foreach($grades as $grade)
                    <option value="{{$grade->id}}" @if(old('grade') == $grade->id) selected @endif>{{$grade->grade_name}}</option>
                    @endforeach
                    </select>  
                        @if ($errors->has('grade'))
                        <span class="help-block">
                            <small style="color: red;">{{ $errors->first('grade') }}</small>
                        </span>
                    @endif
                </div>
                <div class="mb-3">
                    <label for="code" class="form-label">Employee Type <span class="text-danger">*</span> </label>
                    <select class="form-control select2 js-example-basic-single " name="empType" id="empType">
                    <option value="0" >Select one</option>
                    
                    @foreach($empTypes as $empType)
                    <option value="{{$empType->id}}" @if(old('empType') == $empType->id) selected @endif>{{$empType->title}}</option>
                    @endforeach
                    </select>  
                        @if ($errors->has('empType'))
                        <span class="help-block">
                            <small style="color: red;">{{ $errors->first('empType') }}</small>
                        </span>
                    @endif
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <div class="input-group input-group-merge form-send-message">
                        <textarea class="form-control message-input"                      
                        name="description">{{old('description')}}</textarea>
                       
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">SAVE </button>
              
            </form>
        </div>
    </div>
</div>
@endsection
@section('custom-scripts')

@endsection