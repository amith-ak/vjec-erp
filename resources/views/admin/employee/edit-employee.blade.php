@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">VJEC /</span> Employee / Create</h4>
    
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Create Employee</h5>
        </div>
        <div class="card-body">
            <form action="{{route('employees.update',$employee->id)}}" method="POST" enctype="multipart/form-data">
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
                            <select id="form-repeater-1-1" class="select2 form-select" data-style="btn-transparent" data-icon-base="ti" data-tick-icon="ti-check text-white"  name="prefix" > 
                                <option value="" @if($employee->prefix == "") selected @endif>Select one</option>
                                <option value="Fr." @if($employee->prefix == "Fr.") selected @endif>Fr.</option>
                                <option value="Sr." @if($employee->prefix == "Sr.") selected @endif>Sr.</option>
                                                       
                                <option value="Dr." @if($employee->prefix == "Dr.") selected @endif>Dr.</option>                            
                                <option value="Mr." @if($employee->prefix == "Mr.") selected @endif >Mr.</option>
                                <option value="Ms." @if($employee->prefix == "Ms.") selected @endif>Ms.</option>  
                                <option value="Prof." @if($employee->prefix == "Prof.") selected @endif>Prof.</option>  
                                                             
                            </select>
                        

                    </div>
                    <div class="col-sm-5 mb-3">
                        <label for="firstName" class="form-label">First Name<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="firstName" name="firstName" value="{{$employee->firstName}}" required>
                    </div>
                    <div class="col-sm-5 mb-3">
                        <label for="middleName" class="form-label">Middle Name<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="middleName" name="middleName" value="{{$employee->middleName}}" >
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <label for="lastName" class="form-label">Last Name<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="lastName" name="lastName" value="{{$employee->lastName}}" required>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="image" class="form-label">Image <span class="text-danger">* (Allowed JPG, GIF or PNG. Max size of 800K)</span></label>
                        <input type="file" class="form-control" id="image" name="image" value="{{old('image')}}" required>
                        <img src="{{asset($employee->image)}}" style="max-width:72px;">
                       
                    </div>
                   
                  
                </div>
                <div class="row">
                    <div class="col-sm-6 mb-3 form-group">
                        <label class="form-label" for="maritalStatus">Marital Status</label>
                            <select
                                id="maritalStatus" class="form-control select2 form-select"
                                data-style="btn-transparent"
                                data-icon-base="ti"
                                data-tick-icon="ti-check text-white"
                                name="maritalStatus"
                                > 
                                <option value="" @if($employee->maritalStatus == "") selected @endif>Select one</option>
                                <option value="married" @if($employee->maritalStatus == "married") selected @endif >Married</option>
                                <option value="single" @if($employee->maritalStatus == "single") selected @endif>Single</option>
                                <option value="other" @if($employee->maritalStatus == "other") selected @endif>Other</option>
                            
                            </select>
                        

                    </div>
                     <div class="col-sm-6 mb-3">
                        <label for="phone" class="form-label">Phone Number<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="phone" name="phone" value="{{$employee->phone}}" required>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="email" class="form-label">Email<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="email" name="email" value="{{$employee->email}}" required>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="designation" class="form-label">Designations </label>
                        <select class="form-control select2 js-example-basic-single " name="designation_id" id="designation_id">
                        <option value="0" >Select one</option>
                        
                        @foreach($designations as $designation)
                        <option value="{{$designation->id}}" @if($employee->designation_id == $designation->id) selected @endif>{{$designation->title}}</option>
                        @endforeach
                        </select>  
                            @if ($errors->has('designation_id'))
                            <span class="help-block">
                                <small style="color: red;">{{ $errors->first('designation_id') }}</small>
                            </span>
                        @endif
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="department" class="form-label">Department </label>
                        <select class="form-control select2 js-example-basic-single " name="department_id" id="department_id" >
                        <option value="0" >Select one</option>
                        
                        @foreach($departments as $department)
                        <option value="{{$department->id}}" @if($employee->department_id == $department->id) selected @endif>{{$department->title}}</option>
                        @endforeach
                        </select>  
                            @if ($errors->has('department_id'))
                            <span class="help-block">
                                <small style="color: red;">{{ $errors->first('department_id') }}</small>
                            </span>
                        @endif
                    </div>
                    <div class="col-sm-6 mb-3">                        
                        <label for="alliedBranch">Allied  (if)</label>
                        <select id="alliedBranch" name="alliedBranchId" disabled class="form-control select2 js-example-basic-single ">
                            <option value="" selected disabled>Select Allied Branch</option>
                        </select>
                            @if ($errors->has('alliedBranchId'))
                            <span class="help-block">
                                <small style="color: red;">{{ $errors->first('alliedBranchId') }}</small>
                            </span>
                        @endif
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="joinedDate" class="form-label">Joining date<span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="joinedDate" name="joinedDate" value="{{$employee->joinedDate}}" required>
                    </div>  
                    <div class="col-sm-6 mb-3">
                        <label for="dob" class="form-label">Date of birth<span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="dob" name="dob" value="{{$employee->dob}}" required>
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
                                <option value="" @if($employee->gender == "") selected @endif>Select one</option>
                                <option value="female" @if($employee->gender == "female") selected @endif >Female</option>
                                <option value="male" @if($employee->gender == "male") selected @endif>Male</option>
                                <option value="other" @if($employee->gender == "other") selected @endif>Other</option>
                            
                            </select>
                        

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
                            <option value="" @if($employee->religion == "") selected @endif>Select one</option>
                            <option value="Christian" @if($employee->religion == "Christian") selected @endif>Christian</option>
                            <option value="Hindu" @if($employee->religion == "Hindu") selected @endif>Hindu</option>
                            <option value="Muslim" @if($employee->religion == "Muslim") selected @endif>Muslim</option>
                            <option value="Other" @if($employee->religion == "Other") selected @endif>Other</option>
                       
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
                            value="{{$employee->caste}}"
                        
                            aria-label="" />
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="parish">Parish (If Christian)</label>
                        <input
                            type="text"
                            name="parish"
                            id="parish"
                            class="form-control"
                            value="{{$employee->parish}}"
                        
                            aria-label="" />
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="diocese">Diocese (If Christian)</label>
                        <input
                            type="text"
                            name="diocese"
                            id="diocese"
                            class="form-control"
                            value="{{$employee->diocese}}"
                        
                            aria-label="" />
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
                            <option value="" @if($employee->nationality == "") selected @endif>Select one</option>
                            <option value="Indian" @if($employee->nationality == "Indian") selected @endif>Indian</option>
                                <option value="Other" @if($employee->nationality == "Other") selected @endif>Other</option>
                        </select>
                    </div> 
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="addressline1">House name / number</label>
                        <input
                            type="text"
                            name="addressline1"
                            id="addressline1"
                            class="form-control"
                            value="{{$employee->addressline1}}" 
                        
                            aria-label="" />
                    </div>   
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="addressline2">Post office</label>
                        <input
                            type="text"
                            name="addressline2"
                            id="addressline2"
                            class="form-control"
                                value="{{$employee->addressline2}}" 
                        
                            aria-label="" />
                    </div> 
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="city">District</label>
                        <input
                            type="text"
                            name="city"
                            id="city"
                            class="form-control"
                                value="{{$employee->city}}" 
                        
                            aria-label="" />
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label class="form-label" for="state">State</label>
                        <select
                            id="form-repeater-1-1" class="select2 form-select"
                            data-style="btn-transparent"
                            data-icon-base="ti"
                            data-tick-icon="ti-check text-white"
                            name="state"
                            >                                               
                            
                            
                            <option value="" @if(old('state') == "") selected @endif>Select one</option>
                            @foreach($states as $state)                          
                                <option value="{{$state->id}}" @if($employee->state == $state->id) selected @endif >{{$state->title}}</option>
                            @endforeach
                        </select>
                    </div> 
                    <div class="col-sm-6">
                        <label class="form-label" for="zipcode">Pincode</label>
                        <input type="text" name="zipcode" id="zipcode" class="form-control"
                            value="{{$employee->zipcode}}"                         
                            aria-label="" />
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="code" class="form-label">Employee type </label>
                        <select class="form-control select2 js-example-basic-single " name="employeeType_id" id="employeeType_id">
                        <option value="0" >Select one</option>
                        
                        @foreach($employeeTypes as $employeeType)
                        <option value="{{$employeeType->id}}" @if($employee->employeeType_id  == $employeeType->id) selected @endif>{{$employeeType->title}}</option>
                        @endforeach
                        </select>  
                            @if ($errors->has('employeeType_id'))
                            <span class="help-block">
                                <small style="color: red;">{{ $errors->first('employeeType_id') }}</small>
                            </span>
                        @endif
                    </div> 
                    <div class="col-sm-6 mb-3">
                        <label for="code" class="form-label">Employment status </label>
                        <select class="form-control select2 js-example-basic-single " name="empStatus_id" id="empStatus_id">
                        <option value="0" >Select one</option>
                        
                        @foreach($employmentStatus as $empStatus)
                        <option value="{{$empStatus->id}}" @if($employee->emplymentStatus_id  == $empStatus->id) selected @endif>{{$empStatus->title}}</option>
                        @endforeach
                        </select>  
                            @if ($errors->has('empStatus_id'))
                            <span class="help-block">
                                <small style="color: red;">{{ $errors->first('empStatus_id') }}</small>
                            </span>
                        @endif
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="ktu_id">KTU Id</label>
                        <input
                            type="text"
                            name="ktu_id"
                            id="ktu_id"
                            class="form-control"
                            value="{{$employee->ktu_id}}"
                        
                            aria-label="" />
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
      $(document).ready(function () {
        

            // When the department_id dropdown changes
            $('#department_id').on('change', function () {
                var departmentId = $(this).val();

                // Check if a category was selected
                if (departmentId) {
                    // Make an AJAX request to the server to get subcategories
                    $.ajax({
                        url: '/admin/get-allied/' + departmentId, // URL for getting subcategories
                        type: 'GET',
                        dataType: 'json',
                        success: function (data) {
                          
                            $('#alliedBranch').prop('disabled', false);                          
                            $('#alliedBranch').empty();                           
                            $('#alliedBranch').append('<option value="" disabled selected>Select Subcategory</option>');
                           
                            $.each(data, function (key, subcategory) {
                                $('#alliedBranch').append('<option value="' + subcategory.id + '">' + subcategory.title + '</option>');
                            });
                        }
                    });
                } else {
                    // If no category is selected, disable the subcategory dropdown
                    $('#alliedBranch').prop('disabled', true);
                    $('#alliedBranch').empty();
                    $('#alliedBranch').append('<option value="" disabled selected>Select Subcategory</option>');
                }
            });
        });
</script>
@endsection