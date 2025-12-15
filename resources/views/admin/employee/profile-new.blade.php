@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">VJEC ERP / Employee /</span> Account </h4>
            
    <div class="row">
         <div class="col-xl-12">                  
            <div class="nav-align-left mb-4">
                    <ul class="nav nav-pills me-3" role="tablist">
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link active"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-pills-left-home"
                          aria-controls="navs-pills-left-home"
                          aria-selected="true">
                          Home
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-pills-left-qualification"
                          aria-controls="navs-pills-left-qualification"
                          aria-selected="false">
                          Qualifications
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-pills-left-experience"
                          aria-controls="navs-pills-left-experience"
                          aria-selected="false">
                          Experiences
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-pills-left-publications"
                          aria-controls="navs-pills-left-publications"
                          aria-selected="false">
                          Publications
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-pills-left-publications"
                          aria-controls="navs-pills-left-publications"
                          aria-selected="false">
                          Subjects Handled/Handling
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-pills-left-publications"
                          aria-controls="navs-pills-left-publications"
                          aria-selected="false">
                          Programs Coordinated
                        </button>
                      </li>
                      
                    </ul>
                    <div class="tab-content">
                      <div class="tab-pane fade show active" id="navs-pills-left-home" role="tabpanel">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h4>
                                            Personal Profile
                                        </h4>
                                    </div>
                                    <div class="col-md-6">
                                         <a href="{{url('admin/employee/settings/'.$employee->id)}}" class="btn btn-info" style="float:right;">Employee Configurations</a>                          
                                    </div>
                                </div>
                               
                                 </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        
                                        <div class="card-body">
                                            <div class="d-flex align-items-start align-items-sm-center gap-4">
                                            

                                                <img
                                                src="{{asset($employee->image)}}"
                                                alt="employee image"
                                                class="d-block w-px-100 h-px-100 rounded"
                                                id="uploadedAvatar" />
                                                <div class="button-wrapper">
                                                     <a href="{{url('admin/employees/crop-image/'.$employee->id)}}" class="btn btn-primary" target="_blank"> Update Image</a>
                                            

                                                     <div class="text-muted">Allowed JPG, GIF or PNG. Max size of 800K</div>
                                                </div>
                                            
                                            </div>
                                        </div>
                                        <hr class="my-0" />
                                        <div class="card-body">
                                            <form id="formAccountSettings" method="post" action="{{route('employees.update',$employee->id)}}" enctype="multipart/form-data">
                                             <div class="row">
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
                                                <div class="mb-3 col-md-4">
                                                    <label for="prefix" class="form-label">Salutation</label>
                                                    <select
                                                        id="form-repeater-1-1" class="form-select"
                                                        data-style="btn-transparent"
                                                        data-icon-base="ti"
                                                        data-tick-icon="ti-check text-white"
                                                        name="prefix"
                                                        > 
                                                    
                                                        <option value="" @if($employee->prefix == "") selected @endif>Select one</option>
                                                        <option value="Fr." @if($employee->prefix == "Fr.") selected @endif>Fr.</option>
                                                        <option value="Sr." @if($employee->prefix == "Sr.") selected @endif>Sr.</option>
                                                       
                                                        <option value="Dr." @if($employee->prefix == "Dr.") selected @endif>Dr.</option>
                                                        <option value="Prof." @if($employee->prefix == "Prof.") selected @endif>Prof.</option>
                                                    
                                                        <option value="Mr." @if($employee->prefix == "Mr.") selected @endif >Mr.</option>
                                                        <option value="Ms." @if($employee->prefix == "Ms.") selected @endif>Ms.</option>
                                                        
                                                    </select>
                                                </div>
                                                <div class="mb-3 col-md-8">
                                                    <label for="firstName" class="form-label">First Name</label>
                                                    <input
                                                    class="form-control"
                                                    type="text"
                                                    id="firstName"
                                                    name="firstName"
                                                    value="{{$employee->firstName}}"
                                                    autofocus />
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label for="lastName" class="form-label">Middle Name</label>
                                                    <input class="form-control" type="text" name="middleName" id="middleName" value="{{$employee->middleName}}" />
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label for="lastName" class="form-label">Last Name</label>
                                                    <input class="form-control" type="text" name="lastName" id="lastName" value="{{$employee->lastName}}" />
                                                </div>
                                                <div class="col-sm-6 mb-3">
                                                    <label for="staffId" class="form-label">Staff ID<span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" id="staffId" name="staffId" value="{{$employee->staffId}}" required>
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label for="email" class="form-label">E-mail</label>
                                                    <input
                                                    class="form-control"
                                                    type="text"
                                                    id="email"
                                                    name="email"
                                                    value="{{$employee->email}}"
                                                    />
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label for="phone" class="form-label">Phone</label>
                                                    <input
                                                    class="form-control"
                                                    type="text"
                                                    id="phone"
                                                    name="phone"
                                                    value="{{$employee->phone}}"
                                                    />
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label for="dob" class="form-label">Date of birth</label>
                                                    <input
                                                    class="form-control"
                                                    type="date"
                                                    id="dob"
                                                    name="dob"
                                                    value="{{Carbon\Carbon::parse($employee->dob)->toDateString() }}"
                                                    />
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label for="gender" class="form-label">Gender</label>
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
                                                        <option value="" @if(old('religion') == "") selected @endif>Select one</option>
                                                        <option value="Christian" @if($employee->religion == "Christian") selected @endif>Christian</option>
                                                        <option value="Hindu" @if($employee->religion == "Hindu") selected @endif>Hindu</option>
                                                        <option value="Muslim" @if($employee->religion == "Muslim") selected @endif>Muslim</option>
                                                        <option value="Other" @if($employee->religion == "Other") selected @endif>Other</option>
                                                
                                                    </select>
                                                </div> 

                                                <div class="col-sm-6 mb-3" id="otherReligion" @if($employee->religion == "Other") style="display:block;" @else style="display:none;" @endif>
                                                        <label class="form-label" for="newReligion">Religion </label>
                                                        <input
                                                            type="text"
                                                            name="newReligion"
                                                            id="newReligion"
                                                            class="form-control"
                                                                value="{{old('newReligion')}}"                    
                                                            aria-label="" /> 
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label" for="caste">Caste</label>
                                                    <input
                                                        type="text"
                                                        name="caste"
                                                        id="caste"
                                                        class="form-control"
                                                        value="{{$employee->caste}}"
                                                    
                                                        aria-label="" />
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label for="joinedDate" class="form-label">Date of joining</label>
                                                    <input
                                                    class="form-control"
                                                    type="date"
                                                    id="joinedDate"
                                                    name="joinedDate"
                                                    value="{{Carbon\Carbon::parse($employee->joinedDate)->toDateString() }}"
                                                    />
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                        <label class="form-label" for="parish">Parish  (If Christian)</label>
                                                    <input
                                                        type="text"
                                                        name="parish"
                                                        id="parish"
                                                        class="form-control"
                                                        value="{{$employee->parish}}"
                                                    
                                                        aria-label="" />
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                        <label class="form-label" for="diocese">Diocese (If Christian)</label>
                                                    <input
                                                        type="text"
                                                        name="diocese"
                                                        id="diocese"
                                                        class="form-control"
                                                        value="{{$employee->diocese}}"
                                                    
                                                        aria-label="" />
                                                </div>
                    
                                                <div class="mb-3 col-md-6">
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
                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label" for="addressline1">House name / number</label>
                                                    <input
                                                        type="text"
                                                        name="addressline1"
                                                        id="addressline1"
                                                        class="form-control"
                                                        value="{{$employee->addressLine1}}" 
                                                    
                                                        aria-label="" />
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label" for="addressline1">Post office</label>
                                                    <input
                                                        type="text"
                                                        name="addressline2"
                                                        id="addressline2"
                                                        class="form-control"
                                                        value="{{$employee->addressLine2}}" 
                                                    
                                                        aria-label="" />
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label" for="city">District</label>
                                                    <input
                                                        type="text"
                                                        name="city"
                                                        id="city"
                                                        class="form-control"
                                                        value="{{$employee->city}}" 
                                                    
                                                        aria-label="" />
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label" for="state">State</label>
                                                    <select
                                                        id="form-repeater-1-1" class="select2 form-select"
                                                        data-style="btn-transparent"
                                                        data-icon-base="ti"
                                                        data-tick-icon="ti-check text-white"
                                                        name="state"
                                                        >  
                                                        <option value="" @if($employee->state == "") selected @endif>Select one</option>
                                                        @foreach($states as $state)
                                                            <option value="{{$state->id}}" @if($employee->state == $state->id ) selected @endif>{{$state->title}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label for="zipCode" class="form-label">PIN CODE</label>
                                                    <input
                                                    type="text"
                                                    class="form-control"
                                                    id="zipCode"
                                                    name="zipCode"
                                                    value="{{$employee->zipcode}}"
                                                    placeholder="231465"
                                                    maxlength="6" />
                                                </div>
                                                
                                                <div class="mb-3 col-md-6">
                                                    <label for="code" class="form-label">Employment status </label>
                                                    <select class="form-control select2 js-example-basic-single " name="empStatus_id" id="empStatus_id">
                                                    <option value="0" >Select one</option>
                                                    
                                                    @foreach($employmentStatus as $empStatus)
                                                    <option value="{{$empStatus->id}}" @if($employee->emplymentStatus_id == $empStatus->id) selected @endif>{{$empStatus->title}}</option>
                                                    @endforeach
                                                    </select>  
                                                        @if ($errors->has('empStatus_id'))
                                                        <span class="help-block">
                                                            <small style="color: red;">{{ $errors->first('empStatus_id') }}</small>
                                                        </span>
                                                    @endif
                                                </div>
                                              
                                                <div class="mb-3 col-md-6">
                                                    <label for="code" class="form-label">Employee Type </label>
                                                    <select class="form-control select2 js-example-basic-single " name="empType_id" id="empType_id">
                                                    <option value="0" >Select one</option>                                                    
                                                    @foreach($employeeTypes as $empType)
                                                        <option value="{{$empType->id}}" @if($employee->employeeType_id  == $empType->id) selected @endif>{{$empType->title}}</option>
                                                    @endforeach
                                                    </select>  
                                                        @if ($errors->has('empType_id'))
                                                        <span class="help-block">
                                                            <small style="color: red;">{{ $errors->first('empType_id') }}</small>
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label for="code" class="form-label">Department </label>
                                                    <select class="form-control select2 js-example-basic-single " name="department_id" id="department_id">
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
                                                <!-- <div class="mb-3 col-md-6">                       
                                                    <label for="alliedBranch">Allied branch if:</label>
                                                    <select id="alliedBranch" name="alliedBranchId" disabled class="form-control select2 js-example-basic-single ">
                                                        <option value="" selected disabled>Select Allied Branch</option>
                                                    </select>
                                                        @if ($errors->has('alliedBranchId'))
                                                        <span class="help-block">
                                                            <small style="color: red;">{{ $errors->first('alliedBranchId') }}</small>
                                                        </span>
                                                    @endif
                                                </div> -->
                                                <div class="mb-3 col-md-6">
                                                    <label for="code" class="form-label">Designation </label>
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
                                                <div class="mb-3 col-md-6">
                                                    <label class="form-label" for="ktu_id">KTU Id</label>
                                                    <input
                                                    type="text"
                                                    name="ktu_id"
                                                    id="ktu_id"
                                                    class="form-control"
                                                    value="{{$employee->ktu_id}}"
                                                
                                                    aria-label="" />
                                                </div>
                                                        
                                                    
                                                <div class="mt-2">
                                                <button type="submit" class="btn btn-primary me-2">Save changes</button>
                                            
                                                </div>
                                            </form>
                                        </div>
                                        <div class="card">
                                                <h5 class="card-header">
                                                        Personal Details
                                                        <a href="{{route('employee.personal',$employee->id)}}" class="btn btn-primary" style="float:right;"><strong>
                                                            <i class="fa fa-plus"></i>
                                                            </strong>
                                                        </a> 

                                                </h5>
                                            
                                            <div class="card-body">
                                                <div class="table-responsive text-nowrap">
                                                    <table class="table table-striped">
                                                        <thead>
                                                            <tr>            
                                                                <th>#</th>
                                                                <th>Name</th>                                    
                                                                <th>Relation</th>  
                                                                <th>Profession</th>  
                                                                <th>Organization / Institution</th>  
                                                                <th>Contact details</th>                       
                                                                <th class="text-nowrap">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse($details as $detail)
                                                            <tr >
                                                                <td>{{$loop->index +1 }} </td>
                                                                <td>{{$detail->dependentName}}</td>
                                                                <td>{{$detail->relation}}</td>
                                                                <td>@if($detail->status == "studying") Studying @else {{$detail->profession}} @endif</td>
                                                                <td> {{$detail->organization}}
                                                                @if($detail->course) {{$detail->course}} @endif  @if($detail->institution)  {{$detail->institution}} @endif
                                                                {{$detail->place}}
                                                                </td>
                                                                <td>{{$detail->phone}} / {{$detail->email}}</td>
                                                                <td>
                                                                <a href="{{route('employee.familyUpdate',$detail->id)}}" class="btn btn-secondary" style="float:right;"><strong>
                                                                    <i class="fa fa-edit"></i>
                                                                    </strong>
                                                                </a> 
                                                                </td>
                                                            </tr>
                                                            @empty
                                                            @endforelse
                                                        </tbody>
                                                    </table>                                                            
                                                </div>
                                        
                                            </div>
                                        </div> 
                                    </div>
                                </div>
                            </div>
                        </div>
                      </div>
                    </div>
                     
                      <div class="tab-pane fade" id="navs-pills-left-qualification" role="tabpanel">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="row">
                                            <div class="col-md-8">
                                                    <h5>Qualification Details</h5>
                                            </div>
                                            <div class="col-md-4">
                                                    <a href="{{url('admin/employee/qualifications/create/'.$employee->id)}}" class="btn btn-primary">Add New</a>   
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <div class="card-body">
                                        <div class="card-datatable table-responsive">           
                                            <table class="table table-bordered table-responsive" id="sortable-table" data-model="EmployeeQualification" data-employee-id="{{ $employee->id }}">
                                            <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Degree</th>           
                                                        <th>Stream</th>
                                                        <th>University / Institution</th> 
                                                        <th>Percentage / CGPA</th>
                                                        <th>From - To</th>
                                                        <th>
                                                            Remarks
                                                        </th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="sortable" data-model="EmployeeQualification" data-employee-id="{{ $employee->id }}">
                                                    @forelse($empQualifications as $empQualification)
                                                    <tr data-id="{{ $empQualification->id }}">
                                                    <!-- <td>{{$loop->index +1 }} </td> -->
                                                    <td>
                                                        {{ $empQualification->priority }} 
                                                        </td>
                                                        <td>
                                                        {{$empQualification->viewDegree->title}}
                                                            
                                                        </td>
                                                        <td>
                                                        {{$empQualification->stream}} 
                                                        
                                                        </td>
                                                        <td>
                                                            {{$empQualification->institution}} /  {{$empQualification->university}} 
                                                        </td>
                                                        <td>
                                                        @if($empQualification->grade)
                                                            {{$empQualification->grade}}
                                                        @endif 
                                                        @if($empQualification->percentage)
                                                            {{$empQualification->percentage}} %
                                                        @endif
                                                        </td>
                                                        <td>
                                                        {{$empQualification->registrationYear}} @if($empQualification->yearOfPassing) to {{$empQualification->yearOfPassing}} @endif
                                                        </td>
                                                        <td>
                                                        {{$empQualification->remarks}} 
                                                        </td>
                                                        <td>
                                                        
                                                        <a href="{{url('admin/employee/qualification/edit/'.$empQualification->id)}}" class="btn btn-secondary"><i class="fa fa-edit"></i></a>
                                                        </td>
                                                        
                                                    
                                                    </tr>
                                                    @empty
                                                    @endforelse
                                                
                                                </tbody>
                                            </table>
                                            <div class="row" style="padding-top:5px;">
                                                <div class="col-md-6" >
                                                </div>
                                                    <div class="col-md-6" >
                                                    <button id="save-order" class="btn btn-primary" style="float: right;">Save Order</button>
                                                
                                                    </div>
                                                </div>
                                                    

                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                      </div>
                      <div class="tab-pane fade" id="navs-pills-left-experience" role="tabpanel">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <h5>Experience Details</h5>
                                            </div>
                                            <div class="col-md-4">
                                                <a href="{{url('admin/employee/experiences/create/'.$employee->id)}}" class="btn btn-primary">Add New</a>   
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="card-datatable table-responsive">           
                                            <table class="table table-bordered table-responsive" id="sortable-table" data-model="EmployeeExperience" data-employee-id="{{ $employee->id }}">
                                            <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Organization</th>           
                                                        <th>Designation </th>
                                                        <th>Duty Nature </th>
                                                        <th>Employment Nature</th>                                                                        
                                                        <th>From - To</th>                                                                      
                                                            <th> Status
                                                        </th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="sortable" data-model="EmployeeExperience" data-employee-id="{{ $employee->id }}">
                                                @forelse($empExpeiences as $empExpeience)
                                                <tr data-id="{{ $empExpeience->id }}" >
                                                <!-- <td>{{$loop->index +1 }} </td> -->
                                                    <td>
                                                    {{ $empExpeience->priority }} 
                                                    </td>
                                                    
                                                    <td>  {{$empExpeience->organizationName}}
                                                    
                                                    </td>
                                                    <td>
                                                    {{$empExpeience->designation}}
                                                    
                                                    </td>
                                                    <td>
                                                    {{$empExpeience->dutyNature}}
                                                    </td>
                                                    <td>
                                                    {{$empExpeience->employmentNature}}
                                                    </td>
                                                    <td>
                                                    {{$empExpeience->fromDate}} @if($empExpeience->toDate) to {{$empExpeience->toDate}} @endif
                                                    </td>
                                                    <td>
                                                    {{$empExpeience->status}} 
                                                    </td>
                                                    <td>
                                                    @if($empExpeience->certificate)
                                                    <a href="{{asset($empExpeience->certificate)}}" class="btn btn-primary"><i class="fa fa-eye" title="View certificate"></i></a>
                                                    @endif
                                                    <a href="{{url('admin/employee/experience/edit/'.$empExpeience->id)}}" class="btn btn-secondary"><i class="fa fa-edit"></i></a>
                                                    
                                                        
                                                    </td>
                                                    
                                                
                                                </tr>
                                                    @empty
                                                @endforelse
                                                
                                            </tbody>
                                            </table>
                                            <div class="row" style="padding-top:5px;">
                                            <div class="col-md-6" >
                                            </div>
                                                <div class="col-md-6" >
                                                <button id="save-order" class="btn btn-primary" style="float: right;">Save Order</button>
                                            
                                                </div>
                                            </div>
                                                

                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div> 
                      </div>
                      <div class="tab-pane fade" id="navs-pills-left-publications" role="tabpanel">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <h5>Publications Details</h5>
                                                </div>
                                                <div class="col-md-4">
                                                    <a href="{{url('admin/employee/publications/create/'.$employee->id)}}" class="btn btn-primary">Add New</a>   
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="card-datatable table-responsive">           
                                                <table class="table table-bordered table-responsive" id="sortable-table" data-model="Publication" data-employee-id="{{ $employee->id }}">
                                                <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th >Title</th>
                                                            <th>Type</th>
                                                            <th>Indexing</th>
                                                            <th>Link</th>
                                                            <th>Scholar link</th>
                                                            <th>Year</th>
                                                            <th>Action</th>
                                                            
                                                        </tr>
                                                    </thead>
                                                    <tbody id="sortable" data-model="Publication" data-employee-id="{{ $employee->id }}">
                                                    @forelse($publications as $publication)
                                                    <tr>
                                                    <td>{{$loop->index +1 }} </td>
                                                        <td>
                                                        {{$publication->title}}
                                                            
                                                        </td>
                                                        <td>
                                                        {{$publication->type}} 
                                                        
                                                        </td>
                                                        <td>
                                                            {{$publication->indexing}} 
                                                        </td>
                                                        <td>
                                                        
                                                            {{$publication->scopus_link}}
                                                        
                                                        </td>
                                                        <td>
                                                        {{$publication->scholar_link}} 
                                                        </td>
                                                        <td>
                                                        {{$publication->year}} 
                                                        </td>
                                                        <td>
                                                        
                                                        <a href="{{url('admin/employee/publication/edit/'.$publication->id)}}" class="btn btn-secondary"><i class="fa fa-edit"></i></a>
                                                        </td>
                                                        
                                                    
                                                    </tr>
                                                    @empty
                                                    @endforelse
                                                
                                                </tbody>
                                                </table>
                                                <div class="row" style="padding-top:5px;">
                                                <div class="col-md-6" >
                                                </div>
                                                    <div class="col-md-6" >
                                                    <button id="save-order" class="btn btn-primary" style="float: right;">Save Order</button>
                                                
                                                    </div>
                                                </div>
                                                    

                                            </div>
                                            
                                        </div>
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
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

<script>
    $(function () {
    // Make the table rows sortable
    $("#sortable").sortable({
        placeholder: "ui-state-highlight"
    });
    $("#sortable").disableSelection();

    // Save the new order
    $("#save-order").click(function () {
        let order = [];
        let model = $("#sortable").data("model"); // Fetch model name from the data attribute
        let employeeId = $("#sortable").data("employee-id");
        alert(model)
        $("#sortable tr").each(function (index, element) {
            order.push($(element).data("id"));
        });

        $.ajax({
            url: "{{ route('records.reorder') }}",
            method: "POST",
            data: {
                model: model,
                ids: order,
                employee_id: employeeId,
                _token: "{{ csrf_token() }}"
            },
            success: function (response) {
                if (response.success) {
                    alert(response.message);
                } else {
                    alert("An error occurred.");
                }
            },
            error: function () {
                alert("An error occurred while saving the order.");
            }
        });
    });
});

     function getNew() {
               
               var status = document.getElementById('religion').value;
               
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
