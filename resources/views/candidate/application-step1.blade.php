@extends('layouts.candidate.app')
@section('content')

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="py-3 mb-0">
        <span class="text-muted fw-light">Careers /</span><span class="fw-medium"> Submission</span>
        </h4>
        <div class="">
            <div class="row">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-tile mb-0">Personal information</h5>
                    </div>
                    <div class="card-body">                               
                            <div class="row content">  
                                <form  enctype="multipart/form-data"  method="post" action="{{route('step1.submit')}}">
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

                                    @if(isset($id) && $id)
                                        <input type="hidden" name="vacany_id" value="{{ $id }}">
                                    @endif
                                <div class="row g-3">
                                        <div class="col-sm-6">
                                            <label class="form-label" for="firstname">First Name</label>
                                            <input type="text" name="firstname" id="firstname" class="form-control" @if($candidate) value="{{$candidate->firstName}}" @else value="{{old('firstname')}}" @endif />
                                        </div>
                                    
                                        <div class="col-sm-6">
                                            <label class="form-label" for="middlename">Middle Name</label>
                                            <input
                                            type="text"
                                            name="middlename"
                                            id="middlename"
                                            class="form-control"
                                            @if($candidate) value="{{$candidate->middleName}}" @else value="{{old('middlename')}}" @endif />
                                            @if($candidate)
                                            <input type="hidden" name="candidateId" value="{{$candidate->id}}">
                                            
                                            @endif
                                        </div>
                                        <div class="col-sm-6">
                                            <label class="form-label" for="lastname">Last Name</label>
                                            <input
                                                type="text"
                                                name="lastname"
                                                id="lastname"
                                                class="form-control"
                                                @if($candidate) value="{{$candidate->lastName}}" @else value="{{old('lastname')}}" @endif 
                                                 />
                                        </div>
                                        <div class="col-sm-6">
                                            <label class="form-label" for="mobile">Mobile Number</label>
                                            <input type="number" name="mobile" id="mobile"  class="form-control"
                                            @if($candidate) value="{{$candidate->phone}}" @else value="{{old('mobile')}}" @endif 
                                                
                                                aria-label=" " />
                                        </div>
                                        <div class="col-sm-6">
                                            <label class="form-label" for="email">Email</label>
                                            <input
                                                type="email"
                                                name="email"
                                                id="email"
                                                class="form-control"
                                                @if($candidate) value="{{$candidate->email}}" @else value="{{old('email')}}" @endif 
                                            
                                                aria-label="" />
                                        </div>
                                        <div class="col-sm-6">
                                            <label class="form-label" for="dob">Date of Birth</label>
                                            <input
                                                type="date"
                                                name="dob"
                                                id="dob"
                                                class="form-control"
                                                @if($candidate) value="{{$candidate->dob}}" @else value="{{old('dob')}}" @endif 
                                            
                                                aria-label="" />
                                        </div>
                                        <div class="col-sm-6">
                                            <label class="form-label" for="gender">Gender</label>

                                            <select id="form-repeater-1-1" class="select2 form-select" 
                                                data-style="btn-transparent"
                                                data-icon-base="ti"
                                                data-tick-icon="ti-check text-white"
                                                name="gender">                                                
                                                @php
                                                    $selectedGender = $candidate ? $candidate->gender : old('gender');
                                                @endphp
                                                
                                                <option value="" @if($selectedGender == "") selected @endif>Select one</option>
                                                <option value="Female" @if($selectedGender == "Female") selected @endif>Female</option>
                                                <option value="Male" @if($selectedGender == "Male") selected @endif>Male</option>
                                                <option value="Other" @if($selectedGender == "Other") selected @endif>Other</option>
                                            </select>
                                        </div>

                                        <div class="col-sm-6">
                                            <label class="form-label" for="religion">Religion</label>
                                            <input
                                                type="text"
                                                name="religion"
                                                id="religion"
                                                class="form-control"
                                                @if($candidate) value="{{$candidate->religion}}" @else value="{{old('religion')}}" @endif 
                                            
                                                aria-label="" />
                                        </div>
                                        <div class="col-sm-6">
                                            <label class="form-label" for="caste">Caste</label>
                                            <input
                                                type="text"
                                                name="caste"
                                                id="caste"
                                                class="form-control"
                                                @if($candidate) value="{{$candidate->caste}}" @else value="{{old('caste')}}" @endif 
                                            
                                                aria-label="" />
                                        </div>
                                        <div class="col-sm-6">
                                            <label class="form-label" for="parish">Parish  (If Christian)</label>
                                            <input
                                                type="text"
                                                name="parish"
                                                id="parish"
                                                class="form-control"
                                                @if($candidate) value="{{$candidate->parish}}" @else value="{{old('parish')}}" @endif 
                                            
                                                aria-label="" />
                                        </div>
                                        <div class="col-sm-6">
                                            <label class="form-label" for="diocese">Diocese  (If Christian)</label>
                                            <input
                                                type="text"
                                                name="diocese"
                                                id="diocese"
                                                class="form-control"
                                                @if($candidate) value="{{$candidate->diocese}}" @else value="{{old('diocese')}}" @endif 
                                            
                                                aria-label="" />
                                        </div>
                                
                                       
                                        <div class="col-sm-6">
                                          <label class="form-label" for="nationality">Nationality</label>
                                            <select
                                                id="form-repeater-1-1" class="select2 form-select"
                                                data-style="btn-transparent"
                                                data-icon-base="ti"
                                                data-tick-icon="ti-check text-white"
                                                name="nationality"
                                                >                                               
                                                @php
                                                    $selectedNationality = $candidate ? $candidate->nationality : old('nationality');
                                                @endphp
                                                
                                                <option value="" @if($selectedNationality == "") selected @endif>Select one</option>
                                                <option value="Indian" @if($selectedNationality == "Indian") selected @endif>Indian</option>
                                                 <option value="Other" @if($selectedNationality == "Other") selected @endif>Other</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-6">
                                            <label class="form-label" for="addressline1">House Name /No</label>
                                            <input
                                                type="text"
                                                name="addressline1"
                                                id="addressline1"
                                                class="form-control"
                                                @if($candidate) value="{{$candidate->addressLine1}}" @else value="{{old('addressline1')}}" @endif 
                                            
                                                aria-label="" />
                                        </div>
                                        <div class="col-sm-6">
                                            <label class="form-label" for="addressline2">Post Office</label>
                                            <input
                                                type="text"
                                                name="addressline2"
                                                id="addressline2"
                                                class="form-control"
                                                @if($candidate) value="{{$candidate->addressLine2}}" @else value="{{old('addressline2')}}" @endif 
                                            
                                                aria-label="" />
                                        </div>
                                        <div class="col-sm-6">
                                            <label class="form-label" for="city">District</label>
                                            <input
                                                type="text"
                                                name="city"
                                                id="city"
                                                class="form-control"
                                                @if($candidate) value="{{$candidate->city}}" @else value="{{old('city')}}" @endif 
                                            
                                                aria-label="" />
                                        </div>
                                    
                                        <div class="col-sm-6">
                                          <label class="form-label" for="state">State</label>
                                            <select
                                                id="form-repeater-1-1" class="select2 form-select"
                                                data-style="btn-transparent"
                                                data-icon-base="ti"
                                                data-tick-icon="ti-check text-white"
                                                name="state"
                                                >                                               
                                                @php
                                                    $selectedState = $candidate ? $candidate->state : old('state');
                                                @endphp
                                                
                                                <option value="" @if($selectedState == "") selected @endif>Select one</option>
                                                @foreach($states as $state)                          
                                                    <option value="{{$state->id}}" @if($selectedState == $state->id) selected @endif >{{$state->title}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-sm-6">
                                            <label class="form-label" for="zipcode">Pincode</label>
                                            <input
                                                type="text"
                                                name="zipcode"
                                                id="zipcode"
                                                class="form-control"
                                                @if($candidate) value="{{$candidate->zipcode}}" @else value="{{old('zipcode')}}" @endif 
                                            
                                                aria-label="" />
                                        </div>
                                      
                                        <div class="col-sm-6">
                                                @php
                                                    $selectedDesignation = $candidate ? $candidate->designation_id : old('postApplied');
                                                @endphp
                                               
                                          <label class="form-label" for="postApplied">Post applied for</label>
                                            <select
                                                id="form-repeater-1-1" class="select2 form-select"
                                                data-style="btn-transparent"
                                                data-icon-base="ti"
                                                data-tick-icon="ti-check text-white"
                                                name="postApplied"
                                                >                                             
                                               
                                              
                                                <option value="" @if($selectedDesignation == "") selected @endif>Select one</option>
                                                @foreach($designations as $designation)                          
                                                  <option value="{{$designation->id}}" @if($selectedDesignation == $designation->id) selected @endif >{{$designation->title}}							</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-sm-6">
                                           <label class="form-label" for="department">Department</label>
                                            <select
                                                id="form-repeater-1-1" class="select2 form-select"
                                                data-style="btn-transparent"
                                                data-icon-base="ti"
                                                data-tick-icon="ti-check text-white"
                                                name="department"
                                                >                                       
                                                @php
                                                    $selectedDepartment = $candidate ? $candidate->department_id : old('department');
                                                @endphp
                                                
                                                <option value="" @if($selectedDepartment == "") selected @endif>Select one</option>
                                                @foreach($departments as $department)                          
                                                      <option value="{{$department->id}}" @if($selectedDepartment == $department->id) selected @endif >{{$department->title}}</option>
                                                @endforeach
                                            </select>
                                        </div>		
                                        <div class="col-sm-6">
                                      	  <label class="form-label" for="gate_qualified">Gate Qualified ?</label>
                                           <select
                                                id="form-repeater-1-1" class="select2 form-select"
                                                data-style="btn-transparent"
                                                data-icon-base="ti"
                                                data-tick-icon="ti-check text-white"
                                                name="gate_qualified"
                                                >                                
                                                @php
                                                    $selectedGate = $candidate ? $candidate->gate_qualified : old('gate_qualified');
                                                @endphp
                                                
                                                <option value="" @if($selectedGate == "") selected @endif>Select one</option>
                                                <option value="Yes" @if($selectedGate == "Yes") selected @endif >YES</option>
                                                <option value="No" @if($selectedGate == "No") selected @endif>NO</option>
                                            
                                            </select>
                                        </div>		
                                        <div class="col-sm-6">
                                            <label class="form-label" for="resume">Resume</label>
                                            <input
                                                type="file"
                                                name="resume"
                                                id="resume"
                                                class="form-control"
                                                placeholder=""
                                                aria-label="" />
                                                @if($candidate) 
                                                 <a href="{{asset($candidate->resume)}}" >View Resume</a>
                                                @endif
                                        </div>
                                        <br>
                                        <br>
                                        <div class="row" style="margin-top:50px;">
                                            <div class="col-md-4">

                                            </div>
                                            <div class="col-md-4">
                                            <button type="submit" class="btn btn-primary" onclick=>SAVE </button>
               
                                            </div>
                                            <div class="col-md-4">
                                              @if($candidate)
                                              <a href="{{ url('applyOnline/step2/'.$candidate->id) }}" > <button type="button" class="btn btn-success" style="float:right;">Next</button></a>
                           
                                              @endif  
                                            </div>
                                        </div>
                                
                                
                                    </div>
                                </form>                              
                               
                            </div>
                        
                    </div>
                
                </div>
               
            </div>
        </div>
    </div>
</div>

@endsection
@section('custom-scripts')
<script>
 $(document).ready(function(){
            
            var count = 1;

            dynamic_field(count);

            function dynamic_field(number)
            {
                html = '<div class="row" id="fieldDiv">';
                html += '<div class="col-md-4">Institution<div class="form-group form-focus focused"><input type="text"  class="form-control floating" name="institution[]" value="{{old("institution[]")}}">@if ($errors->has("institution"))<span class="help-block"><small style="color: red;">{{ $errors->first("institution") }}</small></span>@endif</div></div><div class="col-md-4">Subject<div class="form-group form-focus focused"><input type="text"  class="form-control floating" name="subject[]" value="{{old("subject[]")}}">@if ($errors->has("subject"))<span class="help-block"><small style="color: red;">{{ $errors->first("subject") }}</small></span>@endif</div></div><div class="col-md-4">Degree<div class="form-group form-focus focused"><input type="text"  class="form-control floating" name="degree[]" value="{{old("degree[]")}}">@if ($errors->has("degree"))<span class="help-block"><small style="color: red;">{{ $errors->first("degree") }}</small></span>@endif</div></div><div class="col-md-4">Year Of Passing<div class="form-group form-focus focused"><input type="text"  class="form-control floating" name="passingYear[]" value="{{old("passingYear[]")}}">@if ($errors->has("passingYear"))<span class="help-block"><small style="color: red;">{{ $errors->first("passingYear") }}</small></span>@endif</div></div><div class="col-md-4">Grade / CGPA<div class="form-group form-focus focused"><input type="text"  class="form-control floating" name="grade[]" value="{{old("grade[]")}}">@if ($errors->has("grade"))<span class="help-block"><small style="color: red;">{{ $errors->first("grade") }}</small></span>@endif</div></div><div class="col-md-4">Resume<div class="form-group form-focus focused"><input type="file"  class="form-control floating" name="file[]" value="{{old("file[]")}}">@if ($errors->has("file"))<span class="help-block"><small style="color: red;">{{ $errors->first("file") }}</small></span>@endif</div></div>';
                    if(number > 1)
                {
                    html += '<div class="row" style="width:100%;"><div class="offset-8 col-md-4"><button type="button" name="remove" id="remove" class="btn btn-danger remove" style="margin-bottom: 17px;margin-top: 22px;">Remove</button></div></div>';
                    $('#submitDiv').append(html);
                }
                else
                {   
                    html += '<div class="row" style="width:100%;"><div class="offset-8 col-md-4"><button type="button" name="add" id="add" class="btn btn-success" style="margin-bottom: 17px;margin-top: 22px;">Add</button></div></div>';
                    $('#submitDiv').html(html);
                }
            }

            $(document).on('click', '#add', function(){
            count++;
            dynamic_field(count);
            });

            $(document).on('click', '.remove', function(){
            count--;
            $(this).closest("#fieldDiv").remove();
            });

        

            });

   
</script>

@endsection