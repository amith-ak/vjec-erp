@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Configuration /</span> State  / Create</h4>
    
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Create State</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('state.store') }}" method="POST" enctype="multipart/form-data">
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
                    <label for="code" class="form-label">Code</label>
                    <input type="text" class="form-control" id="code" name="code" value="{{old('code')}}" required>
                </div>
                <div class="mb-3">
                    <label for="code" class="form-label">Country <span class="text-danger">*</span></label>
                    <select class="form-control select2 js-example-basic-single " name="country_id" id="country_id">
                    <option value="0" >Select one</option>
                    
                    @foreach($countries as $country)
                    <option value="{{$country->id}}" @if(old('country_id') == $country->id) selected @endif>{{$country->title}}</option>
                    @endforeach
                    </select>  
                        @if ($errors->has('country_id'))
                        <span class="help-block">
                            <small style="color: red;">{{ $errors->first('country_id') }}</small>
                        </span>
                    @endif
                </div>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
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