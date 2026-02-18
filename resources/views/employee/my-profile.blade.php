@extends('layouts.employee.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
<!-- <h4 class="py-3 mb-4"><span >VJEC /</span> {{$employee->prefix}}{{$employee->firstName}}@if($employee->middleName)&nbsp;{{$employee->middleName}} @endif @if($employee->lastName)&nbsp;{{$employee->lastName}} @endif / Profile</h4> -->
 
           
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('employee.dashboard') }}">
                    <i class="fa-solid fa-house-crack"></i> VJEC 
                </a>
            </li>

            <li class="breadcrumb-item">
                <a href="">{{$employee->prefix}}{{$employee->firstName}}@if($employee->middleName)&nbsp;{{$employee->middleName}} @endif @if($employee->lastName)&nbsp;{{$employee->lastName}} @endif</a>
            </li>

            <li class="breadcrumb-item active" aria-current="page">Profile</li>

            <li class="ms-auto">
                <a href="javascript:history.back()" class="btn btn-sm btn-outline-secondary">
                    <i class="fa-solid fa-backward"></i> Back
                </a>
            </li>
        </ol>
    </nav>

              <div class="row">
              
                <div class="col-xl-12">
               
                  <div class="nav-align-left nav-tabs-shadow mb-4">
                    <ul class="nav nav-tabs" role="tablist">
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link active"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-left-home"
                          aria-controls="navs-left-home"
                          aria-selected="true">
                        <strong>
                         Home
                        </strong>  
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link "
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-left-qualification"
                          aria-controls="navs-left-qualification"
                          aria-selected="false">
                          
                          <strong>
                          Qualification
                        </strong>  
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link "
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-left-experience"
                          aria-controls="navs-left-experience"
                          aria-selected="false">
                          
                          <strong>
                          Experience
                        </strong>  
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-left-publications"
                          aria-controls="navs-left-publications"
                          aria-selected="false">
                          
                          <strong>
                          Publications
                        </strong>  
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-left-subjects"
                          aria-controls="navs-left-subjects"
                          aria-selected="false">
                       
                          <strong>
                          Subjects Handled/Handling
                        </strong>  
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-left-programs"
                          aria-controls="navs-left-programs"
                          aria-selected="false">
                         
                          <strong>
                          Programs Cordinated 
                        </strong>  
                        </button>
                      </li>
                    </ul>
                    <div class="tab-content">
                      <div class="tab-pane fade show active" id="navs-left-home">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h4>
                                            Personal Profile
                                        </h4>
                                    </div>
                                    <div class="col-md-6">
                                         <a href="{{url('employee/leave-management/')}}" class="btn rounded-pill btn-primary waves-effect waves-light" style="float:right;">Leave Management</a>                          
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
                                                     <a href="{{url('employee/crop-image')}}" class="btn btn-primary" target="_blank"> Update Image</a>
                                            

                                          <div class="text-muted">Allowed JPG, GIF or PNG. Max size of 800K</div>
                                                </div>
                                            
                                            </div>
                                        </div>
                                          <hr class="my-0" />
                                        <div class="card-body">
                                            <form id="formAccountSettings" method="post" action="{{route('profile.update')}}" enctype="multipart/form-data">
                                             <div class="row">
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
                                                    <input type="text" class="form-control" id="staffId" name="staffId" value="{{$employee->staffId_prefix}}-{{$employee->staffId}}"  readonly>
                                                </div>
                                                <div class="mb-3 col-md-6">
                                                    <label for="email" class="form-label">E-mail</label>
                                                    <input
                                                    class="form-control"
                                                    type="text"
                                                    id="email"
                                                    name="email"
                                                    value="{{$employee->email}}" readonly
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
                                                    value="{{Carbon\Carbon::parse($employee->joinedDate)->toDateString() }}" readonly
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
                                                    <select class="form-control select2 js-example-basic-single " name="empStatus_id" id="empStatus_id" disabled>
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
                                                    <select class="form-control select2 js-example-basic-single " name="empType_id" id="empType_id" disabled>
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
                                                    <select class="form-control select2 js-example-basic-single " name="department_id" id="department_id" disabled >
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
                                              
                                                <div class="mb-3 col-md-6">
                                                    <label for="code" class="form-label">Designation </label>
                                                    <select class="form-control select2 js-example-basic-single " name="designation_id" id="designation_id" disabled>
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
                                       
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">

                        </div>
                      </div>
                    </div>
                      <div class="tab-pane fade" id="navs-left-qualification">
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
                                                        
                                                        <a href="{{url('admin/employee/qualification/edit/'.$empQualification->id)}}" class="btn btn-secondary"><i class="fa fa-edit"></i>Edit</a>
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
                      <div class="tab-pane fade" id="navs-left-experience">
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
                      <div class="tab-pane fade" id="navs-left-publications">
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
                      
                      <div class="tab-pane fade" id="navs-left-subjects">
                        <p>
                          Oat cake chupa chups dragée donut toffee. Sweet cotton candy jelly beans macaroon gummies
                          cupcake gummi bears cake chocolate.
                        </p>
                        <p class="mb-0">
                          Cake chocolate bar cotton candy apple pie tootsie roll ice cream apple pie brownie cake. Sweet
                          roll icing sesame snaps caramels danish toffee. Brownie biscuit dessert dessert. Pudding jelly
                          jelly-o tart brownie jelly.
                        </p>
                      </div>
                      <div class="tab-pane fade" id="navs-left-programs">
                        <p>
                          Oat cake chupa chups dragée donut toffee. Sweet cotton candy jelly beans macaroon gummies
                          cupcake gummi bears cake chocolate.
                        </p>
                        <p class="mb-0">
                          Cake chocolate bar cotton candy apple pie tootsie roll ice cream apple pie brownie cake. Sweet
                          roll icing sesame snaps caramels danish toffee. Brownie biscuit dessert dessert. Pudding jelly
                          jelly-o tart brownie jelly.
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
               
              </div>
              <!-- Tabs --> 
 </div>
@endsection
@section('custom-scripts')


@endsection