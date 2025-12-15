@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-dark">Configuration /</span> Payscale  / Create</h4>
    
    <div class="card offset-1 col-md-11">
        <div class="card-header">
            <h5 class="card-title mb-0">Create Payscale</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('payscales.store') }}" method="POST" enctype="multipart/form-data">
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
                    <input type="text" class="form-control" id="title" name="title" value="{{old('title')}}" required>
                </div>
                <div class="mb-3">
                    <label for="code" class="form-label">Grade <span class="text-danger">*</span> </label>
                    <select class="form-control select2 js-example-basic-single " name="gradeId" id="gradeId">
                    <option value="0" >Select one</option>
                        @foreach($grades as $grade)
                        <option value="{{$grade->id}}" @if(old('gradeId') == $grade->id) selected @endif>{{$grade->grade_name}}</option>
                        @endforeach
                     </select>  
                        @if ($errors->has('gradeId'))
                        <span class="help-block">
                            <small style="color: red;">{{ $errors->first('gradeId') }}</small>
                        </span>
                    @endif
                </div>
                <div class="mb-3">
                        <label for="payFrequency" class="form-label">Pay frequency <span class="text-danger">*</span></label>
                        <select class="form-control select2 js-example-basic-single " id="payFrequency" name="payFrequency" required>
                             <option value="0" >Select one</option>
                            <option value="Hourly" {{ old('payFrequency') == 'Hourly' ? 'selected' : '' }}>Hourly</option>
                            <option value="Daily" {{ old('payFrequency') == 'Daily' ? 'selected' : '' }}>Daily</option>
                            <option value="Weekly" {{ old('payFrequency') == 'Weekly' ? 'selected' : '' }}>Weekly</option>                            
                            <option value="Bi_Weekly" {{ old('payFrequency') == 'Bi_Weekly' ? 'selected' : '' }}>Bi-Weekly</option>
                            <option value="Semi_Monthly" {{ old('payFrequency') == 'Semi_Monthly' ? 'selected' : '' }}>Semi-Monthly</option>
                            <option value="Project-Based" {{ old('payFrequency') == 'Project_Based' ? 'selected' : '' }}>Project-Based</option>                          
                            <option value="Annually" {{ old('payFrequency') == 'Annually' ? 'selected' : '' }}>Annually</option>
                            <option value="Quarterly" {{ old('payFrequency') == 'Quarterly' ? 'selected' : '' }}>Quarterly</option>
                       
                        </select>
                    </div>
               
                
               
                <div class="mb-3">
                    <label>Increment amount </label>
                    <div class="input-group input-group-merge form-send-message">
                    <input type="text"  id="float-input" name="incrementAmount" class="form-control" value="{{old('incrementAmount')}}"> 
                    </div>
                </div>
                <div class="mb-3">
                    <label>Increment period </label>
                    <div class="input-group input-group-merge form-send-message">
                    <input type="text"  id="float-input" name="incrementPeriod" class="form-control" value="{{old('incrementPeriod')}}"> 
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