@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-dark">Configuration /</span> Payscale  / Update</h4>
    
    <div class="card offset-1 col-md-10">
        <div class="card-header">
            <h5 class="card-title mb-0">Update Payscale</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('payscales.update',$payscale->id) }}" method="POST" enctype="multipart/form-data">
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
                    <input type="text" class="form-control" id="title" name="title" value="{{$payscale->title}}" required>
                </div>
                <div class="mb-3">
                    <label for="code" class="form-label">Grade <span class="text-danger">*</span> </label>
                    <select class="form-control select2 js-example-basic-single " name="gradeId" id="gradeId">
                    <option value="0" >Select one</option>
                        @foreach($grades as $grade)
                        <option value="{{$grade->id}}" @if($payscale->gradeId == $grade->id) selected @endif>{{$grade->grade_name}}</option>
                        @endforeach
                     </select>  
                        @if ($errors->has('gradeId'))
                        <span class="help-block">
                            <small style="color: red;">{{ $errors->first('gradeId') }}</small>
                        </span>
                    @endif
                </div>
               
                
                <div class="mb-3">
                    <label>Pay frequency<span class="text-danger">*</span></label>
                    <div class="input-group input-group-merge form-send-message">
                         <input type="text" class="form-control" id="payFrequency" name="payFrequency" value="{{$payscale->payFrequency}}" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label>Increment amount </label>
                    <div class="input-group input-group-merge form-send-message">
                    <input type="text"  id="float-input" name="incrementAmount" class="form-control" value="{{$payscale->incrementAmount}}"> 
                    </div>
                </div>
                <div class="mb-3">
                    <label>Increment period </label>
                    <div class="input-group input-group-merge form-send-message">
                    <input type="text"  id="float-input" name="incrementPeriod" class="form-control" value="{{$payscale->incrementPeriod}}"> 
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