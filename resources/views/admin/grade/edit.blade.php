@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-dark">Configuration /</span> Grade  / Update</h4>
    
    <div class="card offset-1 col-md-10">
        <div class="card-header">
            <h5 class="card-title mb-0">Update Grade</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('grades.update',$grade->id) }}" method="POST" enctype="multipart/form-data">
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
                    <label for="grade_name" class="form-label">Grade name<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="grade_name" name="grade_name" value="{{$grade->grade_name}}" required>
                </div>
               
               
                
                <div class="mb-3">
                    <label>Code<span class="text-danger">*</span></label>
                    <div class="input-group input-group-merge form-send-message">
                         <input type="text" class="form-control" id="code" name="code" value="{{$grade->code}}" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label>Minimum Salary  </label>
                    <div class="input-group input-group-merge form-send-message">
                    <input type="text" inputmode="decimal" id="float-input" name="salary_min" class="form-control" pattern="[0-9]*[.,]?[0-9]*" value="{{$grade->salary_min}}"> 
                    </div>
                </div>
                <div class="mb-3">
                    <label>Maximum Salary  </label>
                    <div class="input-group input-group-merge form-send-message">
                    <input type="text" inputmode="decimal" id="float-input" name="salary_max" class="form-control" pattern="[0-9]*[.,]?[0-9]*" value="{{$grade->salary_max}}"> 
                    </div>
                </div>
               
                <div class="mb-3">
                    <label for="code" class="form-label">Bonus Eligibility  </label>
                    <select class="form-control select2 js-example-basic-single " name="bonusEligibility" id="bonusEligibility">
                    <option value="0" >Select one</option>
                    <option value="YES" @if($grade->bonusEligibility == "YES") selected @endif>YES</option>
                    <option value="NO" @if($grade->bonusEligibility == "NO") selected @endif>NO</option>
                   
                    </select>  
                        @if ($errors->has('bonusEligibility'))
                        <span class="help-block">
                            <small style="color: red;">{{ $errors->first('bonusEligibility') }}</small>
                        </span>
                    @endif
                </div>
                <div class="mb-3">
                    <label>Benefits  </label>
                    <div class="input-group input-group-merge form-send-message">
                    <textarea name="benefits" class="form-control" id="summernote">{!!$grade->benefits!!} </textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">SAVE </button>
              
            </form>
        </div>
    </div>
</div>
@endsection
@section('custom-scripts')
<script>
    $(document).ready(function() {
        $('#summernote').summernote();
    });
  </script>
{{-- <link href="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" rel="stylesheet"> --}}
{{-- <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script> --}}
{{-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script> --}}

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
@endsection