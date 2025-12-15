@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">VJEC /</span> Student / Create</h4>
    
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Create Student</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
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
                <div class="row">
                <div class="col-sm-2 mb-3 form-group">
                        <label class="form-label" for="prefix">Prefix</label>
                            <select
                                id="form-repeater-1-1" class="select2 form-select"
                                data-style="btn-transparent"
                                data-icon-base="ti"
                                data-tick-icon="ti-check text-white"
                                name="prefix"
                                > 
                              
                                <option value="" @if(old('prefix') == "") selected @endif>Select one</option>
                                <option value="Fr." @if(old('prefix') == "Fr.") selected @endif>Fr.</option>
                                <option value="Sr." @if(old('prefix') == "Sr.") selected @endif>Sr.</option>                                
                                <option value="Mr." @if(old('prefix') == "Mr.") selected @endif >Mr.</option>
                                <option value="Ms." @if(old('prefix') == "Ms.") selected @endif>Ms.</option>
                                
                            </select>
                        

                    </div>
                    <div class="col-sm-10 mb-3">
                        <label for="fullName" class="form-label">Full Name<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="fullName" name="fullName" value="{{old('fullName')}}" required>
                    </div>
                    
                </div>
               
                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <label for="image" class="form-label">Image <span class="text-danger">* (Allowed JPG, GIF or PNG. Max size of 800K)</span></label>
                        <input type="file" class="form-control" id="image" name="image" value="{{old('image')}}" required>
                       
                    </div>
                    <div class="col-sm-6 mb-3 form-group">
                        <label class="form-label" for="gender">Gender</label>
                            <select
                                id="form-repeater-1-1" class="select2 form-select"
                                data-style="btn-transparent"
                                data-icon-base="ti"
                                data-tick-icon="ti-check text-white"
                                name="gender"
                                > 
                                <option value="" @if(old('gender') == "") selected @endif>Select one</option>
                                <option value="female" @if(old('gender') == "female") selected @endif >Female</option>
                                <option value="male" @if(old('gender') == "male") selected @endif>Male</option>
                                <option value="other" @if(old('gender') == "other") selected @endif>Other</option>
                            
                            </select>
                        

                    </div>
                   
                     <div class="col-sm-6 mb-3">
                        <label for="phone" class="form-label">Phone Number<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="phone" name="phone" value="{{old('phone')}}" required>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="email" class="form-label">Email<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="email" name="email" value="{{old('email')}}" required>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="dob" class="form-label">Date of birth<span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="dob" name="dob" value="{{old('dob')}}" required>
                    </div>
                   
                    <div class="col-sm-6 mb-3">
                        <label for="batchId" class="form-label">Academic Batch </label>
                        <select class="form-control select2 js-example-basic-single " name="batchId" id="batchId" >
                        <option value="0" >Select one</option>                        
                        @foreach($batches as $batch)
                        <option value="{{$batch->id}}" @if(old('batchId') == $batch->id) selected @endif>{{$batch->batchName}}</option>
                        @endforeach
                        </select>  
                            @if ($errors->has('batchId'))
                            <span class="help-block">
                                <small style="color: red;">{{ $errors->first('batchId') }}</small>
                            </span>
                        @endif
                    </div>
                   
                    <div class="col-sm-6 mb-3">
                        <label for="department" class="form-label">Department </label>
                        <select class="form-control select2 js-example-basic-single " name="department_id" id="department_id" >
                        <option value="0" >Select one</option>
                        
                        @foreach($departments as $department)
                        <option value="{{$department->id}}" @if(old('department_id') == $department->id) selected @endif>{{$department->title}}</option>
                        @endforeach
                        </select>  
                            @if ($errors->has('department_id'))
                            <span class="help-block">
                                <small style="color: red;">{{ $errors->first('department_id') }}</small>
                            </span>
                        @endif
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="branchId" class="form-label">Branch </label>
                        <select class="form-control select2 js-example-basic-single " name="branchId" id="branchId" >
                        <option value="0" >Select one</option>
                        
                        @foreach($branches as $branch)
                        <option value="{{$branch->id}}" @if(old('branchId') == $branch->id) selected @endif>{{$branch->title}}</option>
                        @endforeach
                        </select>  
                            @if ($errors->has('branchId'))
                            <span class="help-block">
                                <small style="color: red;">{{ $errors->first('branchId') }}</small>
                            </span>
                        @endif
                    </div>
                       
                    <div class="col-sm-6 mb-3">
                        <label for="admissionDate" class="form-label">Admission Date<span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="admissionDate" name="admissionDate" value="{{old('admissionDate')}}" required>
                    </div>  
                   
                    
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="religion">Religion</label>
                        <select
                            id="religion" class="select2 form-select"
                            data-style="btn-transparent"
                            data-icon-base="ti"
                            data-tick-icon="ti-check text-white"
                            name="religion" onchange = "getNew()"
                            >  
                            <option value="" @if(old('religion') == "") selected @endif>Select one</option>
                            <option value="Christian" @if(old('religion') == "Christian") selected @endif>Christian</option>
                            <option value="Hindu" @if(old('religion') == "Hindu") selected @endif>Hindu</option>
                            <option value="Muslim" @if(old('religion') == "Muslim") selected @endif>Muslim</option>
                            <option value="Other" @if(old('religion') == "Other") selected @endif>Other</option>
                       
                        </select>
                    </div> 
                    <div class="col-sm-6 mb-3" id="otherReligion" style="display:none;">
                            <label class="form-label" for="newReligion">Religion </label>
                            <input
                                type="text"
                                name="newReligion"
                                id="newReligion"
                                class="form-control"
                                    value="{{old('newReligion')}}"                    
                                aria-label="" /> 
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="caste">Caste</label>
                        <input
                            type="text"
                            name="caste"
                            id="caste"
                            class="form-control"
                            value="{{old('caste')}}"
                        
                            aria-label="" />
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="admissionNo">Admission Number</label>
                        <input type="text" name="admissionNo" id="admissionNo" class="form-control" value="{{old('admissionNo')}}" aria-label="" />
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="unRegistration_No">University Registration Number</label>
                        <input  type="text" name="unRegistration_No"  id="unRegistration_No" class="form-control" value="{{old('unRegistration_No')}}" aria-label="" />
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="nationality">Nationality</label>
                        <select
                            id="form-repeater-1-1" class="select2 form-select"
                            data-style="btn-transparent"
                            data-icon-base="ti"
                            data-tick-icon="ti-check text-white"
                            name="nationality"
                            >  
                            <option value="" @if(old('nationality') == "") selected @endif>Select one</option>
                            <option value="Indian" @if(old('nationality') == "Indian") selected @endif>Indian</option>
                                <option value="Other" @if(old('nationality') == "Other") selected @endif>Other</option>
                        </select>
                    </div> 
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="address_res">Residential Address</label>
                       <textarea class="form-control" name="address_res">{{old('address_res')}}</textarea>
                    </div>   
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="address_commn">Communication Address</label>
                       <textarea class="form-control" name="address_commn">{{old('address_commn')}}</textarea>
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
    function getNew() {
               
                var status = document.getElementById('religion').value;
                window.alert(status);  
                if (status == "Other") {
                    document.getElementById('otherReligion').style.display = 'block'; // Corrected
                } else {
                    document.getElementById('otherReligion').style.display = 'none'; // Corrected
                }
            }
</script>
     
@endsection