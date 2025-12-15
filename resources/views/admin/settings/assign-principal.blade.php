@extends('layouts.admin.app')
@section('content')
<style>
     
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8">
        <h4 class="py-3 mb-4"><span class="text-muted fw-light">Configuration /</span> VJEC  / Principal</h4>
        </div>
        <div class="col-md-4">
          <a class="btn btn-info" href="{{url('admin/configurations')}}"  style="float:right;"> Configurations</a>  
        </div>
    </div>
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="card text-center mb-3">
            <div class="card-header pt-1">
                <ul class="nav nav-tabs card-header-tabs" role="tablist">
                <li class="nav-item">
                    <button
                    type="button"
                    class="nav-link active"
                    role="tab"
                    data-bs-toggle="tab"
                    data-bs-target="#navs-tab-home"
                    aria-controls="navs-tab-home"
                    aria-selected="true">
                    Department Head
                    </button>
                </li>
               
                </ul>
            </div>
            <div class="card-body pt-3">
                <div class="tab-content p-0">
                <div class="tab-pane fade show active" id="navs-tab-home" role="tabpanel">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Assign Principal</h5>
                        </div>
                        <div class="card-body">
                            <div class="row col-md-10">
                                <form action="{{ route('principal.store') }}" method="POST" enctype="multipart/form-data">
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
                                        <div class="row">

                                    
                                        <div class="col-md-3">
                                        <label for="departmentHead" class="col-sm-4 form-label">Employees </label>
                                    
                                        </div>
                                        <div class="col-md-9">
                                            <select class="form-control select2 js-example-basic-single " name="principal" id="principal">
                                            <option value="0" class="form-control">Select one</option>                                            
                                            @foreach($principals as $principal)                                           
                                            <option value="{{$principal->id}}" @if(old('principal') == $principal->id) selected @endif>{{$principal->firstName}}{{$principal->middleName}}{{$principal->lastName}}</option>
                                            @endforeach
                                            </select>  
                                            @if ($errors->has('principal'))
                                            <span class="help-block">
                                                <small style="color: red;">{{ $errors->first('principal') }}</small>
                                            </span>
                                            @endif
                                        </div>
                                        </div>
                                    
                                    </div>
                                    <div class="mb-3">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label for="fromDate" class="form-label">From date<span class="text-danger">*</span></label>
                                    
                                        </div>
                                        <div class="col-md-9">
                                            <input type="date" class="form-control" id="fromDate" name="fromDate" value="{{old('fromDate')}}" >
                                
                                        </div>
                                    </div>
                                        </div>
                                    <div class="mb-3">
                                    <div class="row">
                                        <div class="col-md-3">
                                        <label for="toDate" class="form-label">To date<span class="text-danger"></span></label>
                                    
                                        </div>
                                        <div class="col-md-9">
                                        <input type="date" class="form-control" id="toDate" name="toDate" value="{{old('toDate')}}" >
                                
                                        </div>
                                    </div>
                                        </div>
                                    <button type="submit" class="btn btn-primary">SAVE </button>
                                
                        
                                
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
               
            </div>
            </div>
        </div>
    </div>
   
</div>
@endsection
@section('custom-scripts')
 <!-- Include jQuery (required for Summernote) -->
 <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-lite.min.css" rel="stylesheet">

 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Include Summernote JS -->
   <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-lite.min.js"></script>
    
    <script>
        // Initialize Summernote editor
        $(document).ready(function() {
            $('#summernote').summernote({
                height: 300, // Set the height of the editor
                placeholder: 'Write your text here...',
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
            $('#summernote1').summernote({
                height: 300, // Set the height of the editor
                placeholder: 'Write your text here...',
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
        });
    </script>
<script>
     $(document).ready(function() {
        $('.select2').select2();
    $('.js-example-basic-single').select2();
     $('.js-example-basic-multiple').select2();
     


});
</script>
@endsection