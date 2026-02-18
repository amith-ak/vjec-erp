<!doctype html>

<html
  lang="en"
  class="light-style layout-navbar-fixed layout-menu-fixed layout-compact"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="../../assets/"
  data-template="vertical-menu-template">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>VJEC | Application Submission</title>

    <meta name="description" content="" />

   <!-- Favicon -->
   <link rel="icon" type="image/x-icon" href="{{asset('assets/img/favicon/logo.png')}}"  />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&ampdisplay=swap"
      rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="{{asset('assets/vendor/fonts/fontawesome.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/fonts/tabler-icons.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/fonts/flag-icons.css')}}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{asset('assets/vendor/css/rtl/core.css')}}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{asset('assets/vendor/css/rtl/theme-default.css')}}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{asset('assets/css/demo.css')}}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/node-waves/node-waves.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/typeahead-js/typeahead.css')}}" />

    <!-- Page CSS -->
    <link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-faq.css')}}" />

    <!-- Helpers -->
    <script src="{{asset('assets/vendor/js/helpers.js')}}"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
    <script src="{{asset('assets/vendor/js/template-customizer.js')}}"></script>
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="{{asset('assets/js/config.js')}}"></script>
  </head>
  <style>
        body {
            background-color: #f8f9fa;
        }
        /* Sticky Header */
        .sticky-header {
            position: sticky;
            top: 0;
            background: white;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        /* Navbar Styling */
        .navbar {
            background: #3563a1; /* College theme color */
            padding: 10px;
        }
        .navbar-brand {
            display: flex;
            align-items: center;
            color: white;
            font-weight: bold;
        }
        .navbar-brand img {
            width: 50px;
            height: 50px;
            margin-right: 10px;
        }
        .navbar-nav .nav-link {
            color: white !important;
            font-weight: 500;
        }
        .navbar-nav .nav-link:hover {
            color: #ffd700 !important;
        }
        .college-details {
            text-align: center;
            padding: 10px;
        }
        .college-details h4 {
            margin: 5px 0;
            font-size: 22px;
            font-weight: bold;
            color: #004aad;
        }
        .college-details p {
            margin: 0;
            font-size: 14px;
            color: gray;
        }
        /* Responsive Navbar */
        @media print {
            .sticky-header, .print-btn { display: none; }
        }
    </style>

  <body>
  @include('sweetalert::alert')
  <!-- Sticky Header with Navbar -->
<header class="sticky-header">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <!-- College Logo and Name -->
            <a class="navbar-brand" href="#">
                <img src="{{asset('assets/img/logoNew.png')}}" alt="College Logo">  <!-- Replace with actual logo path -->
                Vimal Jyothi Engineering College
            </a>

            <!-- Navbar Toggle (For Mobile) -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon bg-light"></span>
            </button>

            <!-- Navbar Links -->
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="{{url('/')}}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="https://vjec.ac.in/">About</a></li>

                    <li class="nav-item"><a class="nav-link" href="https://vjec.ac.in/contact">Contact</a></li>

                    <!-- Profile Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{asset('assets/img/avatar.JPG')}}" alt="Profile" class="rounded-circle" width="30"> {{$applicant->name}}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                            <li><a class="dropdown-item" href="#">Applicant ID: {{$applicant->applicantId}}</a></li>
                            <li><a class="dropdown-item" href="{{url('/')}}">{{ $applicant->mobile }},
                            {{ $applicant->email }}</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="{{ url('/logout') }}">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


   
    <!-- <div class="college-details">
        <h4>Vimal Jyothi Engineering College</h4>
        <p>Chemperi, Kannur, Kerala - 670632</p>
    </div> -->
</header>
    <div class="layout-wrapper layout-content">
      <div class="layout-container">
      

        <!-- Layout container -->
        <div class="layout-page" style="padding-left: 87px;padding-right: 43px;">
       

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div >
              <div
                class="faq-header d-flex flex-column justify-content-center align-items-center rounded h-px-300 position-relative">
                <img
                  src="{{asset('assets/img/header.png')}}"
                  class="scaleX-n1-rtl faq-banner-img"
                  alt="background image"  style="padding-top: 14px;" />
                  <a href="{{url('/')}}" class="app-brand-link gap-2">
                    <span class="app-brand-logo ">
                        <img src="{{asset('assets/img/logoNew.png')}}">
                
                    </span>
                </a>
                <h3 class="text-center">Vimal Jyothi Engineering College</h3>
               
                <p class="text-center mb-0 px-3">Please Submit All the Details to Complete Registration</p>
              </div>

              <div class="row mt-4 pt-2">
                <!-- Navigation -->
                <div class="col-lg-4 col-md-4 col-12 mb-md-0 mb-3">
                   

                    <div class="row" style="padding-top:05px;">
                        <div class="card">
                            <div class="d-flex justify-content-between flex-column mb-2 mb-md-0">
                                <ul class="nav nav-align-left nav-pills flex-column" style="padding-top: 10px;">
                                    <li class="nav-item">
                                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#personal">
                                        <i class="ti ti-credit-card me-1 ti-sm"></i>
                                        <span class="align-middle fw-medium">Personal Information</span>
                                        </button>
                                    </li>
                                    <li class="nav-item">
                                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#preferences">
                                        <i class="ti ti-briefcase me-1 ti-sm"></i>
                                        <span class="align-middle fw-medium">Preferences</span>
                                        </button>
                                    </li>
                                    <li class="nav-item">
                                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#education">
                                        <i class="fa fa-graduation-cap"></i>
                                        <span class="align-middle fw-medium">Educations</span>
                                        </button>
                                    </li>
                                    <li class="nav-item">
                                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#entrance">
                                        <i class="ti ti-box me-1 ti-sm"></i>
                                        <span class="align-middle fw-medium">Entrance Status</span>
                                        </button>
                                    </li>
                                    <li class="nav-item">
                                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#certificates">
                                        <i class="ti ti-box me-1 ti-sm"></i>
                                        <span class="align-middle fw-medium">Upload Certificate</span>
                                        </button>
                                    </li>
                                    <li class="nav-item">
                                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#btechAdmission">
                                        <i class="ti ti-box me-1 ti-sm"></i>
                                        <span class="align-middle fw-medium">B.Tech Admission</span>
                                        </button>
                                    </li>
                                
                                </ul>
                                <div class="d-none d-md-block">
                                    <div class="mt-4">
                                        <img
                                        src="../../assets/img/illustrations/girl-sitting-with-laptop.png"
                                        class="img-fluid"
                                        width="270"
                                        alt="FAQ Image" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    
                    </div>
                </div>
                <!-- /Navigation -->

                <!-- FAQ's -->
                <div class="col-lg-8 col-md-8 col-12">
                  <div class="tab-content py-0">
                        <div class="tab-pane fade show active" id="personal" role="tabpanel">
                        <div class="col-md-12d-flex mb-3 gap-3">
                            
                            <div class="card">
                                <div class="card-header">
                                    <i class="fa fa-user"></i>Personal Informations
                                </div>
                                <div class="card-body">
                                    <form  method="post" action="{{route('step2.submit',$applicant->id)}}" enctype="multipart/form-data">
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
                                            
                                            <div class="col-sm-6 mb-3">
                                                <label for="name" class="form-label">Name of Student<span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="name" name="name" value="{{$applicant->name}}" required  oninput="this.value = this.value.toUpperCase();">
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="email" class="form-label">Email<span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="email" name="email" value="{{$applicant->email}}" required >
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="mobile" class="form-label">Mobile Number<span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="mobile" name="mobile" @if($applicant->mobile) value="{{$applicant->mobile}}" @else value="{{old('mobile')}}" @endif required>
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="dob" class="form-label">Date of Birth<span class="text-danger">*</span></label>
                                                <input type="date" class="form-control" id="dob" name="dob" @if($applicant->dob) value="{{Carbon\Carbon::parse($applicant->dob)->todateString()}}" @else value="{{old('dob')}}" @endif required>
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
                                                        <option value="" @if($applicant->gender == "") selected @endif>Select one</option>
                                                        <option value="female" @if($applicant->gender == "female") selected @endif >Female</option>
                                                        <option value="male" @if($applicant->gender == "male") selected @endif>Male</option>
                                                        <option value="other" @if($applicant->gender == "other") selected @endif>Other</option>
                                                    
                                                    </select>
                                                

                                            </div>
                                        
                                                <div class="col-sm-6 mb-3 form-group">
                                                    <label class="form-label" for="nationality">Nationality</label>
                                                    @if($applicant->nationality)
                                                        <select
                                                            id="nationality" class="select2 form-select"
                                                            data-style="btn-transparent"
                                                            data-icon-base="ti"
                                                            data-tick-icon="ti-check text-white"
                                                            name="nationality" onchange="getState()"
                                                            > 
                                                            <option value="" @if($applicant->nationality == "") selected @endif>Select one</option>
                                                            <option value="Indian" @if($applicant->nationality == "Indian") selected @endif >Indian</option>                                           
                                                            <option value="other" @if($applicant->nationality == "other") selected @endif>Other</option>
                                                        
                                                        </select>
                                                        @else
                                                        <select
                                                            id="nationality" class="select2 form-select"
                                                            data-style="btn-transparent"
                                                            data-icon-base="ti"
                                                            data-tick-icon="ti-check text-white"
                                                            name="nationality" 
                                                        onchange="getState()"
                                                            > 
                                                            <option value="" @if(old('nationality') == "") selected @endif>Select one</option>
                                                            <option value="Indian" @if(old('nationality') == "Indian") selected @endif >Indian</option>                                           
                                                            <option value="other" @if(old('nationality') == "other") selected @endif>Other</option>
                                                        
                                                        </select>
                                                        @endif
                                                    

                                                </div>
                                        
                                            
                                        
                                            <div class="col-sm-6 mb-3 form-group" id="stateDomicile" style="display:block;">
                                                <label class="form-label" for="Domicile">State of Domicile</label>
                                                @if($applicant->state_dominicle)
                                                    <select
                                                        id="Domicile" class="select2 form-select"
                                                        data-style="btn-transparent"
                                                        data-icon-base="ti"
                                                        data-tick-icon="ti-check text-white"
                                                        name="Domicile"
                                                        > 
                                                        <option value="" @if($applicant->state_dominicle == "") selected @endif>Select one</option>
                                                        @foreach($states as $state)
                                                        <option value="{{$state->id}}" @if($applicant->state_dominicle == $state->id) selected @endif >{{$state->title}}</option>
                                                        @endforeach
                                                    </select>
                                                    @else
                                                    <select
                                                        id="Domicile" class="select2 form-select"
                                                        data-style="btn-transparent"
                                                        data-icon-base="ti"
                                                        data-tick-icon="ti-check text-white"
                                                        name="Domicile"
                                                        > 
                                                        <option value="" @if(old('Domicile') == "") selected @endif>Select one</option>
                                                        @foreach($states as $state)
                                                        <option value="{{$state->id}}" @if(old('Domicile') == $state->id) selected @endif>{{$state->title}}</option>
                                                        @endforeach
                                                    </select>
                                                    @endif
                                                

                                            </div>
                                            <div class="col-sm-6 mb-3 form-group">
                                                <label class="form-label" for="admissionFor">Admission Seeking for</label>
                                                @if($applicant->admissionFor)
                                                    <select id="form-repeater-1-1" class="select2 form-select" data-style="btn-transparent" data-icon-base="ti" data-tick-icon="ti-check text-white" name="admissionFor"> 
                                                        <option value="" @if($applicant->admissionFor == "") selected @endif>Select one</option>
                                                        <option value="btech" @if($applicant->admissionFor == "btech") selected @endif >B.Tech</option>
                                                        <option value="mtech" @if($applicant->admissionFor == "mtech") selected @endif>M.Tech</option>
                                                        <option value="other" @if($applicant->admissionFor == "other") selected @endif>Other</option>
                                                    
                                                    </select>
                                                @else
                                                    <select id="form-repeater-1-1" class="select2 form-select" data-style="btn-transparent" data-icon-base="ti" data-tick-icon="ti-check text-white" name="admissionFor"> 
                                                        <option value="" @if(old('admissionFor') == "") selected @endif>Select one</option>
                                                        <option value="btech" @if(old('admissionFor') == "btech") selected @endif >B.Tech</option>
                                                        <option value="mtech" @if(old('admissionFor') == "mtech") selected @endif>M.Tech</option>
                                                        <option value="other" @if(old('admissionFor') == "other") selected @endif>Other</option>
                                                    
                                                    </select>
                                                @endif
                                                

                                            </div>
                                        
                                        
                                            <div class="col-sm-6 mb-3">
                                                <label for="branchId" class="form-label">Preferred Branch </label>
                                                <select class="form-control select2 js-example-basic-single" name="branchId" id="branchId" >
                                                    <option value="0" >Select one</option>
                                                    
                                                    @foreach($branches as $branch)
                                                    <option value="{{$branch->id}}" @if($applicant->branchId == $branch->id) selected @endif>{{$branch->title}}</option>
                                                    @endforeach
                                                </select>  
                                                    @if ($errors->has('branchId'))
                                                    <span class="help-block">
                                                        <small style="color: red;">{{ $errors->first('branchId') }}</small>
                                                    </span>
                                                @endif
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
                                                    <option value="" @if($applicant->religion == "") selected @endif>Select one</option>
                                                    <option value="Christian" @if($applicant->religion == "Christian") selected @endif>Christian</option>
                                                    <option value="Hindu" @if($applicant->religion == "Hindu") selected @endif>Hindu</option>
                                                    <option value="Muslim" @if($applicant->religion == "Muslim") selected @endif>Muslim</option>
                                                    <option value="Other" @if($applicant->religion == "Other") selected @endif>Other</option>
                                            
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
                                                        aria-label=""  oninput="this.value = this.value.toUpperCase();" /> 
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label class="form-label" for="caste">Caste</label>
                                                <input
                                                    type="text"
                                                    name="caste"
                                                    id="caste"
                                                    class="form-control"
                                                    value="{{$applicant->caste}}"
                                                
                                                    aria-label=""  oninput="this.value = this.value.toUpperCase();" />
                                            </div>  
                                            <div class="col-sm-6 mb-3">
                                                <label class="form-label" for="casteCategory">Category</label>
                                                <input  type="text"  name="casteCategory" id="casteCategory"  class="form-control" value="{{$applicant->casteCategory}}"  aria-label=""  oninput="this.value = this.value.toUpperCase();" />
                                            </div> 
                                            <div class="col-sm-6 mb-3">
                                                <label class="form-label" for="aadharNo">Aadhaar Number</label>
                                                <input  type="text"  name="aadharNo" id="aadharNo"  class="form-control" value="{{$applicant->aadharNo}}"  aria-label=""  oninput="this.value = this.value.toUpperCase();" />
                                            </div>  
                                            <div class="col-sm-6 mb-3">
                                                <label class="form-label" for="caste">Blood group</label>
                                                <select class="form-control select2 js-example-basic-single" name="bloodGroup" id="bloodGroup">
                                                    <option value="NA"  @if(old('blood_group') == "NA") selected @endif>NA</option>
                                                    <option value="A_positive"  @if(old('blood_group') == "A_positive") selected @endif>A +</option>            
                                                    <option value="A_negative" @if(old('blood_group') == "A_negative") selected @endif>A -</option> 
                                                    <option value="AB_positive"  @if(old('blood_group') == "AB_positive") selected @endif>AB +</option>            
                                                    <option value="AB_negative" @if(old('blood_group') == "AB_negative") selected @endif>AB -</option>      
                                                    <option value="B_positive"  @if(old('blood_group') == "B_positive") selected @endif>B +</option>            
                                                    <option value="B_negative" @if(old('blood_group') == "B_negative") selected @endif>B -</option> 
                                                    <option value="O_positive"  @if(old('blood_group') == "O_positive") selected @endif>O +</option>            
                                                    <option value="O_negative" @if(old('blood_group') == "O_negative") selected @endif>O -</option>                                                                                              
                                                </select>  
                                                @if ($errors->has('blood_group'))
                                                    <span class="help-block">
                                                        <small style="color: red;">{{ $errors->first('blood_group') }}</small>
                                                    </span>
                                                @endif
                                            </div>   
                                            <div class="col-sm-6 mb-3">
                                                <label class="form-label" for="address_res"> Address</label>
                                                <textarea class="form-control" name="address_res"  oninput="this.value = this.value.toUpperCase();">{{$applicant->address_res}}</textarea>
                                            </div>   
                                            
                                        </div>
                                        <div class="row">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5><i class="fa fa-users"></i>  Parent's Informations</h5>
                                                </div>
                                                 <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-sm-6 mb-3">
                                                            <label for="fatherName" class="form-label">Father's Name<span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" id="fatherName" name="fatherName"  @if($applicant->viewFamily) value="{{$applicant->viewFamily->fatherName}}" @else value="{{old('fatherName')}}" @endif required  oninput="this.value = this.value.toUpperCase();">
                                                        </div>
                                                        <div class="col-sm-6 mb-3">
                                                            <label for="fatherEmail" class="form-label">Father's Email<span class="text-danger"></span></label>
                                                            <input type="text" class="form-control" id="fatherEmail" name="fatherEmail" @if($applicant->viewFamily) value="{{$applicant->viewFamily->fatherEmail}}" @else value="{{old('fatherEmail')}}" @endif required >
                                                        </div>
                                                        <div class="col-sm-6 mb-3">
                                                            <label for="fatherMobile" class="form-label">Father's Mobile Number<span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" id="fatherMobile" name="fatherMobile" @if($applicant->viewFamily) value="{{$applicant->viewFamily->fatherMobile}}" @else value="{{old('fatherMobile')}}" @endif required>
                                                        </div>
                                                        <div class="col-sm-6 mb-3">
                                                            <label for="fatherOccup" class="form-label">Father's Occupiation<span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" id="fatherOccup" name="fatherOccup" @if($applicant->viewFamily) value="{{$applicant->viewFamily->fatherOccup}}" @else value="{{old('fatherOccup')}}" @endif required  oninput="this.value = this.value.toUpperCase();">
                                                        </div>
                                                        <div class="col-sm-6 mb-3">
                                                            <label for="motherName" class="form-label">Mother's Name<span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" id="motherName" name="motherName"  @if($applicant->viewFamily) value="{{$applicant->viewFamily->motherName}}" @else value="{{old('motherName')}}" @endif required  oninput="this.value = this.value.toUpperCase();">
                                                        </div>
                                                        <div class="col-sm-6 mb-3">
                                                            <label for="motherEmail" class="form-label">Mother's Email<span class="text-danger"></span></label>
                                                            <input type="text" class="form-control" id="motherEmail" name="motherEmail" @if($applicant->viewFamily) value="{{$applicant->viewFamily->motherEmail}}" @else value="{{old('motherEmail')}}" @endif required >
                                                        </div>
                                                        <div class="col-sm-6 mb-3">
                                                            <label for="motherMobile" class="form-label">Mother's Mobile Number<span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" id="motherMobile" name="motherMobile" @if($applicant->viewFamily) value="{{$applicant->viewFamily->motherMobile}}" @else value="{{old('motherMobile')}}" @endif required>
                                                        </div>
                                                        <div class="col-sm-6 mb-3">
                                                            <label for="motherOccup" class="form-label">Mother's Occupiation<span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" id="motherOccup" name="motherOccup" @if($applicant->viewFamily) value="{{$applicant->viewFamily->motherOccup}}" @else value="{{old('motherOccup')}}" @endif required  oninput="this.value = this.value.toUpperCase();">
                                                        </div>
                                                        <div class="col-sm-6 mb-3">
                                                            <label for="guardianName" class="form-label">Guardian's Name<span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" id="guardianName" name="guardianName"  @if($applicant->viewFamily) value="{{$applicant->viewFamily->guardName}}" @else value="{{old('guardianName')}}" @endif required  oninput="this.value = this.value.toUpperCase();">
                                                        </div>
                                                        <div class="col-sm-6 mb-3">
                                                            <label for="guardMobile" class="form-label">Guardian's Mobile<span class="text-danger"></span></label>
                                                            <input type="text" class="form-control" id="guardMobile" name="guardMobile" @if($applicant->viewFamily) value="{{$applicant->viewFamily->guardMobile}}" @else value="{{old('guardMobile')}}" @endif required >
                                                        </div>
                                                    
                                                        <div class="col-sm-6 mb-3">
                                                            <label class="form-label" for="address_res">Permanent Address</label>
                                                            <textarea class="form-control" name="parentAddress_res"  oninput="this.value = this.value.toUpperCase();"> @if($applicant->viewFamily)   {{$applicant->viewFamily->addressPer}}  @else {{$applicant->address_res}} @endif</textarea>
                                                        </div>
                                                        <div class="col-sm-6 mb-3">
                                                            <label class="form-label" for="parentAddress_comm">Communication Address</label>
                                                            <textarea class="form-control" name="parentAddress_comm"  oninput="this.value = this.value.toUpperCase();"> @if($applicant->viewFamily)   {{$applicant->viewFamily->addressComm}}  @else {{old('parentAddress_comm')}} @endif</textarea>
                                                        </div>   
                                                        
                                                    </div> 
                                                 </div>
                                            </div>
                                        </div>
                                        <div class="row" style="padding-top:25px;">
                                            <div class="col-md-4">

                                            </div>
                                            <div class="col-md-4"  style="padding-left: 169px;">
                                                <button type="submit" class="btn btn-primary"  style="float:center;">SAVE</button>
                                            </div>
                                            <div class="col-md-4">
                                                
                                            </div>
                                            
                                        </div>

                                    </form>
                                    
                                </div>
                            </div>
                        
                        </div>
                        
                        </div>
                        <div class="tab-pane fade" id="preferences" role="tabpanel">
                            <div class="d-flex mb-3 gap-3">
                                <div>
                                <span class="badge bg-label-primary rounded-2 p-2">
                                    <i class="ti ti-briefcase ti-lg"></i>
                                </span>
                                </div>
                                <div>
                                <h4 class="mb-0">
                                    <span class="align-middle">Preferences</span>
                                </h4>
                                <small>Please submit your prefernces</small>
                                </div>
                            </div>
                        <div class="card">
                        
                            <div class="card-body">
                                <div class="row">
                                    <form  method="post" action="{{route('applicant-preference.submit',$applicant->id)}}" enctype="multipart/form-data">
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
                                            
                                            <div class="col-sm-6 mb-3 form-group">
                                                <label class="form-label" for="admissionFor">Admission Seeking for</label>
                                                @if($applicant->admissionFor)
                                                    <select id="form-repeater-1-1" class="select2 form-select" data-style="btn-transparent" data-icon-base="ti" data-tick-icon="ti-check text-white" name="admissionFor"> 
                                                        <option value="" @if($applicant->admissionFor == "") selected @endif>Select one</option>
                                                        <option value="btech" @if($applicant->admissionFor == "btech") selected @endif >B.Tech</option>
                                                        <option value="mtech" @if($applicant->admissionFor == "mtech") selected @endif>M.Tech</option>
                                                        <option value="other" @if($applicant->admissionFor == "other") selected @endif>Other</option>
                                                    
                                                    </select>
                                                @else
                                                    <select id="form-repeater-1-1" class="select2 form-select" data-style="btn-transparent" data-icon-base="ti" data-tick-icon="ti-check text-white" name="admissionFor"> 
                                                        <option value="" @if(old('admissionFor') == "") selected @endif>Select one</option>
                                                        <option value="btech" @if(old('admissionFor') == "btech") selected @endif >B.Tech</option>
                                                        <option value="mtech" @if(old('admissionFor') == "mtech") selected @endif>M.Tech</option>
                                                        <option value="other" @if(old('admissionFor') == "other") selected @endif>Other</option>
                                                    
                                                    </select>
                                                @endif
                                                

                                            </div>
                                            <div class="col-sm-6 mb-3 form-group">
                                                <label class="form-label" for="admissionCategory">Admission Category</label>
                                                @if($applicant->viewPreference)
                                                    <select id="form-repeater-1-1" class="select2 form-select" data-style="btn-transparent" data-icon-base="ti" data-tick-icon="ti-check text-white" name="admissionCategory"> 
                                                            <option value="" @if(old('admissionCategory') == "") selected @endif>Select one</option>
                                                        @foreach($admissionCategories as $admissionCategory)
                                                            <option value="{{$admissionCategory->id}}" @if($applicant->viewPreference->admission_category_id == $admissionCategory->id) selected @endif >{{$admissionCategory->title}}</option>
                                                        @endforeach
                                                        
                                                    </select>
                                                @else
                                                    <select id="form-repeater-1-1" class="select2 form-select" data-style="btn-transparent" data-icon-base="ti" data-tick-icon="ti-check text-white" name="admissionCategory"> 
                                                            <option value="" @if(old('admissionCategory') == "") selected @endif>Select one</option>
                                                        @foreach($admissionCategories as $admissionCategory)
                                                            <option value="{{$admissionCategory->id}}" @if(old('admissionCategory') == $admissionCategory->id) selected @endif >{{$admissionCategory->title}}</option>
                                                        @endforeach
                                                        
                                                    </select>
                                                @endif    
                                                
                                                

                                            </div>
                                                                            
                                            <div class="col-sm-6 mb-3">
                                                <label for="branchId" class="form-label">Option 1 </label>
                                                <select class="form-control select2 js-example-basic-single" name="branchId" id="branchId" >
                                                    <option value="0" >Select one</option>
                                                    
                                                    @foreach($branches as $branch)
                                                    <option value="{{$branch->id}}" @if($applicant->branchId == $branch->id) selected @endif>{{$branch->title}}</option>
                                                    @endforeach
                                                </select>  
                                                    @if ($errors->has('branchId'))
                                                    <span class="help-block">
                                                        <small style="color: red;">{{ $errors->first('branchId') }}</small>
                                                    </span>
                                                @endif
                                            </div>
                                        <!------   Options           ------>
                                            <div class="col-sm-6 mb-3">
                                                <label for="option2" class="form-label">Option 2 </label>
                                                @if($applicant->viewPreference)
                                                    <select class="form-control select2 js-example-basic-single" name="option2" id="option2" >
                                                        <option value="0" >Select one</option>
                                                        @foreach($branches as $branch)
                                                        <option value="{{$branch->id}}" @if($applicant->viewPreference->option2 == $branch->id) selected @endif>{{$branch->title}}</option>
                                                        @endforeach
                                                    </select>  
                                                @else
                                                    <select class="form-control select2 js-example-basic-single" name="option2" id="option2" >
                                                        <option value="0" >Select one</option>
                                                        @foreach($branches as $branch)
                                                        <option value="{{$branch->id}}" @if(old('option2') == $branch->id) selected @endif>{{$branch->title}}</option>
                                                        @endforeach
                                                    </select>  
                                                @endif   
                                                    @if ($errors->has('option2'))
                                                    <span class="help-block">
                                                        <small style="color: red;">{{ $errors->first('option2') }}</small>
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="option3" class="form-label">Option 3 </label>
                                                @if($applicant->viewPreference)
                                                    <select class="form-control select2 js-example-basic-single" name="option3" id="option3" >
                                                        <option value="0" >Select one</option>
                                                        @foreach($branches as $branch)
                                                        <option value="{{$branch->id}}" @if($applicant->viewPreference->option3 == $branch->id) selected @endif>{{$branch->title}}</option>
                                                        @endforeach
                                                    </select>  
                                                @else
                                                    <select class="form-control select2 js-example-basic-single" name="option3" id="option3" >
                                                        <option value="0" >Select one</option>
                                                        @foreach($branches as $branch)
                                                        <option value="{{$branch->id}}" @if(old('option3') == $branch->id) selected @endif>{{$branch->title}}</option>
                                                        @endforeach
                                                    </select>  
                                                @endif   
                                                    @if ($errors->has('option3'))
                                                    <span class="help-block">
                                                        <small style="color: red;">{{ $errors->first('option3') }}</small>
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="option2" class="form-label">Option 4 </label>
                                                @if($applicant->viewPreference)
                                                    <select class="form-control select2 js-example-basic-single" name="option4" id="option4" >
                                                        <option value="0" >Select one</option>
                                                        @foreach($branches as $branch)
                                                        <option value="{{$branch->id}}" @if($applicant->viewPreference->option4 == $branch->id) selected @endif>{{$branch->title}}</option>
                                                        @endforeach
                                                    </select>  
                                                @else
                                                    <select class="form-control select2 js-example-basic-single" name="option4" id="option4" >
                                                        <option value="0" >Select one</option>
                                                        @foreach($branches as $branch)
                                                        <option value="{{$branch->id}}" @if(old('option4') == $branch->id) selected @endif>{{$branch->title}}</option>
                                                        @endforeach
                                                    </select>  
                                                @endif   
                                                    @if ($errors->has('option4'))
                                                    <span class="help-block">
                                                        <small style="color: red;">{{ $errors->first('option4') }}</small>
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="option5" class="form-label">Option 5 </label>
                                                @if($applicant->viewPreference)
                                                    <select class="form-control select2 js-example-basic-single" name="option5" id="option5" >
                                                        <option value="0" >Select one</option>
                                                        @foreach($branches as $branch)
                                                        <option value="{{$branch->id}}" @if($applicant->viewPreference->option5 == $branch->id) selected @endif>{{$branch->title}}</option>
                                                        @endforeach
                                                    </select>  
                                                @else
                                                    <select class="form-control select2 js-example-basic-single" name="option5" id="option5" >
                                                        <option value="0" >Select one</option>
                                                        @foreach($branches as $branch)
                                                        <option value="{{$branch->id}}" @if(old('option5') == $branch->id) selected @endif>{{$branch->title}}</option>
                                                        @endforeach
                                                    </select>  
                                                @endif   
                                                    @if ($errors->has('option5'))
                                                    <span class="help-block">
                                                        <small style="color: red;">{{ $errors->first('option5') }}</small>
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="option2" class="form-label">Option 6 </label>
                                                @if($applicant->viewPreference)
                                                    <select class="form-control select2 js-example-basic-single" name="option6" id="option6" >
                                                        <option value="0" >Select one</option>
                                                        @foreach($branches as $branch)
                                                        <option value="{{$branch->id}}" @if($applicant->viewPreference->option6 == $branch->id) selected @endif>{{$branch->title}}</option>
                                                        @endforeach
                                                    </select>  
                                                @else
                                                    <select class="form-control select2 js-example-basic-single" name="option6" id="option6" >
                                                        <option value="0" >Select one</option>
                                                        @foreach($branches as $branch)
                                                        <option value="{{$branch->id}}" @if(old('option6') == $branch->id) selected @endif>{{$branch->title}}</option>
                                                        @endforeach
                                                    </select>  
                                                @endif   
                                                    @if ($errors->has('option6'))
                                                    <span class="help-block">
                                                        <small style="color: red;">{{ $errors->first('option6') }}</small>
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="option3" class="form-label">Option 7 </label>
                                                @if($applicant->viewPreference)
                                                    <select class="form-control select2 js-example-basic-single" name="option7" id="option7" >
                                                        <option value="0" >Select one</option>
                                                        @foreach($branches as $branch)
                                                        <option value="{{$branch->id}}" @if($applicant->viewPreference->option7 == $branch->id) selected @endif>{{$branch->title}}</option>
                                                        @endforeach
                                                    </select>  
                                                @else
                                                    <select class="form-control select2 js-example-basic-single" name="option7" id="option7" >
                                                        <option value="0" >Select one</option>
                                                        @foreach($branches as $branch)
                                                        <option value="{{$branch->id}}" @if(old('option7') == $branch->id) selected @endif>{{$branch->title}}</option>
                                                        @endforeach
                                                    </select>  
                                                @endif   
                                                    @if ($errors->has('option7'))
                                                    <span class="help-block">
                                                        <small style="color: red;">{{ $errors->first('option7') }}</small>
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="option2" class="form-label">Option 8 </label>
                                                @if($applicant->viewPreference)
                                                    <select class="form-control select2 js-example-basic-single" name="option8" id="option8" >
                                                        <option value="0" >Select one</option>
                                                        @foreach($branches as $branch)
                                                        <option value="{{$branch->id}}" @if($applicant->viewPreference->option8 == $branch->id) selected @endif>{{$branch->title}}</option>
                                                        @endforeach
                                                    </select>  
                                                @else
                                                    <select class="form-control select2 js-example-basic-single" name="option8" id="option8" >
                                                        <option value="0" >Select one</option>
                                                        @foreach($branches as $branch)
                                                        <option value="{{$branch->id}}" @if(old('option8') == $branch->id) selected @endif>{{$branch->title}}</option>
                                                        @endforeach
                                                    </select>  
                                                @endif   
                                                    @if ($errors->has('option8'))
                                                    <span class="help-block">
                                                        <small style="color: red;">{{ $errors->first('option8') }}</small>
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="option5" class="form-label">Option 9 </label>
                                                @if($applicant->viewPreference)
                                                    <select class="form-control select2 js-example-basic-single" name="option9" id="option9" >
                                                        <option value="0" >Select one</option>
                                                        @foreach($branches as $branch)
                                                        <option value="{{$branch->id}}" @if($applicant->viewPreference->option9 == $branch->id) selected @endif>{{$branch->title}}</option>
                                                        @endforeach
                                                    </select>  
                                                @else
                                                    <select class="form-control select2 js-example-basic-single" name="option9" id="option9" >
                                                        <option value="0" >Select one</option>
                                                        @foreach($branches as $branch)
                                                        <option value="{{$branch->id}}" @if(old('option9') == $branch->id) selected @endif>{{$branch->title}}</option>
                                                        @endforeach
                                                    </select>  
                                                @endif   
                                                    @if ($errors->has('option9'))
                                                    <span class="help-block">
                                                        <small style="color: red;">{{ $errors->first('option9') }}</small>
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="option5" class="form-label">Option 10 </label>
                                                 @if($applicant->viewPreference)
                                                    <select class="form-control select2 js-example-basic-single" name="option10" id="option10" >
                                                        <option value="0" >Select one</option>
                                                        @foreach($branches as $branch)
                                                        <option value="{{$branch->id}}" @if($applicant->viewPreference->option10 == $branch->id) selected @endif>{{$branch->title}}</option>
                                                        @endforeach
                                                    </select>  
                                                 @else
                                                    <select class="form-control select2 js-example-basic-single" name="option10" id="option10" >
                                                        <option value="0" >Select one</option>
                                                        @foreach($branches as $branch)
                                                        <option value="{{$branch->id}}" @if(old('option10') == $branch->id) selected @endif>{{$branch->title}}</option>
                                                        @endforeach
                                                    </select>  
                                                  @endif   
                                                    @if ($errors->has('option10'))
                                                        <span class="help-block">
                                                            <small style="color: red;">{{ $errors->first('option10') }}</small>
                                                        </span>
                                                    @endif
                                            </div>
                                            
                                            <!------   Options  end         ------>
                                        </div>
                                        
                                        <div class="row" style="padding-top:25px;">
                                            <div class="col-md-4">

                                            </div>
                                            <div class="col-md-4"  style="padding-left: 169px;">
                                                    <button type="submit" class="btn btn-primary"  style="float:center;">SAVE</button>
                                            </div>
                                            <div class="col-md-4">
                                                
                                            </div>
                                            
                                        </div>

                                    </form> 
                                </div>
                            </div>
                        </div>
                        </div>
                        <div class="tab-pane fade" id="education" role="tabpanel">
                        <div class="d-flex mb-3 gap-3">
                            <div>
                            <span class="badge bg-label-primary rounded-2 p-2">
                            <i class="fa fa-graduation-cap"></i>
                            </span>
                            </div>
                            <div>
                            <h4 class="mb-0"><span class="align-middle">Education Details</span></h4>
                            <small>Enter Your Educationa Details </small>
                            </div>
                        </div>
                        <div class="card">
                        
                        <div class="card-body">
                            <div class="row">
                                <form  method="post" action="{{route('applicant-educations.submit',$applicant->id)}}" enctype="multipart/form-data">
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
                                    <div class="col-sm-6 mb-3 mb-3">
                                            <label for="admissionType" class="form-label">Admission Type</label>
                                            <select id="admissionType" class="form-select" name="admission_type" onchange="getAdmissionDetail()">
                                                <option value="first_year">Admission to First Year</option>
                                                <option value="lateral_entry">Admission to 2nd Year by Lateral Entry</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-6 mb-3 form-group">
                                            <label class="form-label" for="admissionCategory">Admission Category</label>
                                                <select id="form-repeater-1-1" class="select2 form-select" data-style="btn-transparent" data-icon-base="ti" data-tick-icon="ti-check text-white" name="admissionCategory"> 
                                                        <option value="" @if(old('admissionCategory') == "") selected @endif>Select one</option>
                                                    @foreach($admissionCategories as $admissionCategory)
                                                            <option value="{{$admissionCategory->id}}" @if(old('admissionCategory') == $admissionCategory->id) selected @endif >{{$admissionCategory->title}}</option>
                                                    @endforeach                                                   
                                                </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                            <div class="col-sm-6 mb-3">
                                                <label for="qualification" class="form-label">Qualification<span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="qualification" name="qualification" value="{{old('qualification')}}" required  oninput="this.value = this.value.toUpperCase();">
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="institution" class="form-label">Institution<span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="institution" name="institution" value="{{old('institution')}}" required  oninput="this.value = this.value.toUpperCase();">
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="university" class="form-label">University / Board<span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="university" name="university" value="{{old('university')}}" required oninput="this.value = this.value.toUpperCase();">
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="regNo" class="form-label">Registration Number<span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="regNo" name="regNo"  value="{{old('regNo')}}" required>
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="totalMark" class="form-label">Total Marks<span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="totalMark" name="totalMark"  value="{{old('totalMark')}}" required>
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="secMark" class="form-label">Achieved Marks<span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="secMark" name="secMark"  value="{{old('secMark')}}" required>
                                            </div>
                                        
                                            <div class="col-sm-6 mb-3">
                                                <label for="passYear" class="form-label">Year of Passout<span class="text-danger">*</span></label>
                                                <input type="date" class="form-control" id="passYear" name="passYear"  value="{{old('passYear')}}" >
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="percentage" class="form-label">Percentage<span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="percentage" name="percentage"  value="{{old('percentage')}}" required>
                                            </div>
                                            <div class="col-sm-6 mb-3">
                                                <label for="grade" class="form-label">Grade<span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="grade" name="grade"  value="{{old('grade')}}" required>
                                            </div>
                                        </div>
                                        <div class="row" id="regularDiv" style="display:none;">
                                            <div class="col-md-12">
                                                <div class="row" id="boardDiv" style="padding-top:8px;">
                                                    <div class="col-md-4">
                                                    <label><strong>Select Your Board:</strong></label><br>
                                                
                                                    </div>
                                                    <div class="col-md-8">
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="board" id="cbse" value="CBSE" onchange="updateMaxMarks()" checked>
                                                        <label class="form-check-label" for="cbse">CBSE</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="board" id="icse" value="ICSE" onchange="updateMaxMarks()">
                                                        <label class="form-check-label" for="icse">ICSE</label>
                                                    </div>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="board" id="state" value="State Board" onchange="updateMaxMarks()">
                                                        <label class="form-check-label" for="state">State Board</label>
                                                    </div> 
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="board" id="other" value="Other Board" onchange="updateMaxMarks()">
                                                        <label class="form-check-label" for="other">Other Board</label>
                                                    </div> 
                                                    </div>
                                                
                                                </div>
                                            
                                                <div class="table-responsive" style="padding-top:8px;">
                                                    <table class="table table-bordered">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th>Subject</th>
                                                                <th>Marks Obtained</th>
                                                                <th>Maximum Marks</th>
                                                                <th>Percentage</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach(['physics', 'chemistry', 'maths'] as $subject)
                                                            <tr>
                                                                <td><strong>{{ ucfirst($subject) }}</strong></td>
                                                                <td><input type="number" class="form-control" name="{{ $subject }}_marks" id="{{ $subject }}_marks" oninput="calculatePercentage('{{ $subject }}')"></td>
                                                                <td><input type="number" class="form-control" name="{{ $subject }}_max" id="{{ $subject }}_max_{{ $subject }}" ></td>
                                                                <td><input type="text" class="form-control" name="{{ $subject }}_percentage" id="{{ $subject }}_percentage" readonly></td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered">
                                                        <tr>
                                                            <td><strong>Total PCM Marks Obtained</strong></td>
                                                            <td><input type="number" class="form-control" id="pcm_total" name="pcm_total" readonly></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Total PCM Percentage</strong></td>
                                                            <td><input type="text" class="form-control" id="pcm_percentage" name="pcm_percentage" readonly></td>
                                                        </tr>
                                                    </table>
                                                </div>

                                            </div>
                                            <div class="row" id="entranceDiv" style="padding-top:25px;display:block;">
                                                    <div class="col-md-6">
                                                    <label><strong>Have you attended for JEE/KEAM /Both ?</strong></label><br>
                                                
                                                    </div>
                                                    <div class="col-md-6">
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="JEE" name="entrance1">
                                                        <label class="form-check-label" for="inlineCheckbox1">JEE</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="checkbox" id="inlineCheckbox2" value="KEAM" name="entrance2">
                                                        <label class="form-check-label" for="inlineCheckbox2">KEAM</label>
                                                        </div>
                                                    
                                                
                                                    </div>
                                                
                                                </div>
                                        </div>
                                    

                                    <div class="row" style="padding-top:25px;">
                                        <div class="col-md-4">

                                        </div>
                                        <div class="col-md-4"  style="padding-left: 169px;">
                                                <button type="submit" class="btn btn-primary"  style="float:center;">SAVE</button>
                                        </div>
                                        <div class="col-md-4">
                                            
                                        </div>
                                        
                                    </div>

                                </form> 
                            </div>
                        </div>
                        </div>
                        </div>
                        <div class="tab-pane fade" id="entrance" role="tabpanel">
                        <div class="d-flex mb-12 gap-12">
                            <div >
                            <span class="badge bg-label-primary rounded-2 p-2">
                                <i class="ti ti-box ti-lg"></i>
                            </span>
                            </div>
                            <div class="col-md-6" >
                            
                                    <h4 class="mb-0">
                                        <span class="align-middle">Entrance Status</span>
                                    </h4>
                                        <small>Please update your entrance status.</small>                         
                            </div>
                            <div class="col-md-4">
                        
                            </div>
                        </div>
                        
                        <div class="card">                       
                            <div class="card-body">
                                    <div class="row">
                                    <form action="{{ isset($keamStatus) ? route('entranceStatus.update', $applicant->id) : route('entranceStatus.submit', $applicant->id) }}" method="POST">
                                        @csrf
                                        @if(isset($keamStatus)) 
                                            @method('PUT')  {{-- Use PUT method for editing --}}
                                        @endif

                                        <div class="mb-3">
                                            <label for="exam_type"><strong>Exam Type</strong></label><br>
                                            <div class="form-check form-check-inline">
                                                <input type="radio" class="form-check-input" name="exam_type" id="keam" value="KEAM" 
                                                    {{ isset($keamStatus) && $keamStatus->examType == 'KEAM' ? 'checked' : '' }} onclick="toggleExamFields()">
                                                <label class="form-check-label" for="keam">KEAM</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input type="radio" class="form-check-input" name="exam_type" id="jee" value="JEE" 
                                                    {{ isset($jeeStatus) && $jeeStatus->examType == 'JEE' ? 'checked' : '' }} onclick="toggleExamFields()">
                                                <label class="form-check-label" for="jee">JEE</label>
                                            </div>
                                        </div>

                                        {{-- KEAM Fields --}}
                                        
                                        <div id="keamFields">
                                            <div class="mb-3">
                                                <label for="applicationNo">Application Number</label>
                                                <input type="text" class="form-control" name="application_number" id="applicationNo"
                                                value="{{isset($keamStatus) ? $keamStatus->applicationNo : old('application_number')}}">
                                            </div>
                                            <div class="mb-3">
                                                <label for="rollNo">Roll Number</label>
                                                <input type="text" class="form-control" name="roll_no" id="rollNo"                                               
                                                    value="{{isset($keamStatus) ? $keamStatus->rollNo : old('roll_no')}}" >
                                            </div>
                                            <div class="mb-3">
                                                <label for="normalized_score">Normalized Score</label>
                                                <input type="text" class="form-control" name="normalized_score" 
                                                value="{{isset($keamStatus) ? $keamStatus->normalized_score : old('normalized_score')}}">
                                                
                                            </div>
                                            <div class="mb-3">
                                                <label for="percentile">Percentile</label>
                                                <input type="text" class="form-control" name="percentile" 
                                                value="{{isset($keamStatus) ? $keamStatus->percentile : old('percentile')}}">
                                            </div>
                                            <div class="mb-3">
                                                <label for="keamRank">Rank</label>
                                                <input type="text" class="form-control" name="keamRank" id="keamRank"
                                                    value="{{ isset($keamStatus) && $keamStatus->examType == 'KEAM' ? $keamStatus->rank : old('keamRank') }}">
                                            </div>
                                        </div>

                                        {{-- JEE Fields --}}
                                        <div id="jeeFields">
                                            <div class="mb-3">
                                                <label for="jee_applicationNo">Application Number</label>
                                                <input type="text" class="form-control" name="jee_application_number" id="jee_applicationNo"
                                                    value="{{ isset($jeeStatus) ? $jeeStatus->applicationNo : old('jee_application_number') }}">
                                            </div>
                                            <div class="mb-3">
                                                <label for="jee_rollNo">Roll Number</label>
                                                <input type="text" class="form-control" name="jee_roll_no" id="jee_rollNo"
                                                    value="{{ isset($jeeStatus) ? $jeeStatus->rollNo : old('roll_no') }}">
                                            </div>

                                            {{-- JEE Marks Table --}}
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Subject</th>
                                                            <th>Session 1 Marks</th>
                                                            <th>Session 2 Marks</th>
                                                            <th>Final Marks</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach(['maths', 'physics', 'chemistry'] as $subject)
                                                    <tr>
                                                        <td><strong>{{ ucfirst($subject) }}</strong></td>
                                                        <td><input type="text" class="form-control" name="{{ $subject }}_mark_session1" 
                                                                id="{{ $subject }}_mark_session1" value="{{ isset($jeeStatus) ? $jeeStatus->{$subject.'_session1'} : old($subject.'_mark_session1') }}" oninput="calculateFinalMarks()"></td>
                                                        <td><input type="text" class="form-control" name="{{ $subject }}_mark_session2" 
                                                                id="{{ $subject }}_mark_session2" value="{{ isset($jeeStatus) ? $jeeStatus->{$subject.'_session2'} : old($subject.'_mark_session2') }}" oninput="calculateFinalMarks()"></td>
                                                        <td><input type="text" class="form-control" name="{{ $subject }}_final" id="{{ $subject }}_final" readonly></td>
                                                    </tr>
                                                    @endforeach
                                                    </tbody>
                                                    <tr>
                                                                <td><strong>Total Marks</strong></td>
                                                                <td><input type="decimal" class="form-control" name="total_session1" id="total_session1" value="{{ old('total_session1') }}" oninput="calculateFinalMarks()"></td>
                                                                <td><input type="decimal" class="form-control" name="total_session2" id="total_session2" value="{{ old('total_session2') }}" oninput="calculateFinalMarks()"></td>
                                                                <td><input type="decimal" class="form-control" name="final_total" id="final_total" readonly></td>
                                                            </tr>
                                                </table>
                                            </div>

                                            <div class="mb-3">
                                                <label for="nta_score">NTA Score</label>
                                                <input type="text" class="form-control" name="nta_score" 
                                                    value="{{ isset($jeeStatus) ? $jeeStatus->nta_score : old('nta_score') }}">
                                            </div>
                                            <div class="mb-3">
                                                <label for="jeeRank">Rank</label>
                                                <input type="text" class="form-control" name="jeeRank" id="jeeRank"
                                                    value="{{isset($jeeStatus) ? $jeeStatus->rank : old('rank') }}">
                                            </div>
                                        </div>

                                    

                                        <button type="submit" class="btn btn-primary">
                                            {{ isset($keamStatus) ? 'Update' : 'Submit' }}
                                        </button>
                                    </form>

                                    </div>
                            </div>
                        </div>
                        </div>
                        <div class="tab-pane fade" id="certificates" role="tabpanel">
                            <div class="d-flex mb-3 gap-3">
                                <div>
                                <span class="badge bg-label-primary rounded-2 p-2">
                                    <i class="ti ti-camera ti-lg"></i>
                                </span>
                                </div>
                                <div>
                                <h4 class="mb-0">
                                    <span class="align-middle">Upload Certificate </span>
                                </h4>
                                <small>Documents</small>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    Upload Certificates
                                </div>
                                <div class="card-body">
                                <form method="post" action="{{ route('applicant.certificates', $applicant->id) }}" enctype="multipart/form-data">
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

                                    @php
                                        $certificates = [
                                            'sslc' => 'SSLC / Equivalent certificate',
                                            'hse' => 'HSE / Equivalent',
                                            'entrance_ScoreCard' => 'KEAM / JEE Data Sheet / Score Card',
                                            'allotmentMemo' => 'Allotment Memo (For Govt Admission)',
                                            'tc' => 'TC & Conduct Certificate',
                                            'aadharCard' => 'Copy of Aadhar Card',
                                            'keamAllotment' => 'Copy of KEAM Allotment Memo',
                                            'sponsorFrom' => 'NRI Sponsor Form',
                                            'validVisa' => 'Copy of Valid Visa',
                                            'passport' => 'Copy of Valid Passport',
                                            'passBook' => 'Copy of Valid NRI Bank A/c Pass Book',
                                            'photo' => 'Passport Size Photo'
                                        ];
                                    @endphp

                                    @foreach($certificates as $key => $label)
                                        <div class="row">
                                            <div class="col-sm-6 mb-3"> 
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="certificates[]" value="{{ $key }}" id="{{ $key }}_check" onclick="toggleFileInput('{{ $key }}')">
                                                    <label class="form-check-label" for="{{ $key }}_check">
                                                        {{ $label }}
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 mb-3"> 
                                                <input type="file" class="form-control" id="{{ $key }}" name="{{ $key }}" disabled>
                                            </div> 
                                        </div>
                                    @endforeach

                                    <div class="row" style="padding-top: 25px;">
                                        <div class="col-md-8 text-center">
                                            <button type="submit" class="btn btn-primary">SAVE</button>
                                        </div>
                                        <div class="col-md-4 text-center">
                                            <a  class="btn btn-success" href="{{url('applicant/review/applications/'.$applicant->id)}}">REVIEW & SUBMIT</a>
                                        </div>
                                    </div>   
                                </form>

                                    
                                </div>
                            </div>
                    
                        </div>
                        <div class="tab-pane fade" id="btechAdmission" role="tabpanel">
                            <div class="d-flex mb-3 gap-3">
                                <div>
                                    <span class="badge bg-label-primary rounded-2 p-2">
                                        <i class="ti ti-camera ti-lg"></i>
                                    </span>
                                </div>
                                <div>
                                    <h4 class="mb-0">
                                        <span class="align-middle">B.Tech Admission</span>
                                    </h4>
                                    <small>General Informations</small>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                Admission Details
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <a href="#" style="padding-left: 70px;" ><span class="badge bg-label-primary">KEAM PROSPECTUS</span></a>
                                        </div>
                                        <div class="col-md-4">
                                            <a href="#" style="padding-left: 70px;"><span class="badge bg-label-primary">VJEC PROSPECTUS</span></a>
                                        </div>
                                        <div class="col-md-4">
                                            <a href="#" style="padding-left: 70px;"><span class="badge bg-label-primary">Apply Online</span></a>
                                        </div>
                                    </div>
                                    <div id="accordionPayment" class="accordion" style="padding-top: 20px;">
                                        <div class="card accordion-item active">
                                            <h2 class="accordion-header">
                                                <button
                                                class="accordion-button"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                aria-expanded="true"
                                                data-bs-target="#importantDates"
                                                aria-controls="accordionPayment-1">
                                                <h5><strong>
                                                Important Dates
                                                </strong> </h5>
                                                </button>
                                            </h2>

                                            <div id="importantDates" class="accordion-collapse collapse show">
                                                <div class="accordion-body">
                                                    <table class="table table-bordered">
                                                        <tr><td>1.</td><td>Issue of Application Form(Online Only)</td><td>The Next Day after KEAM Result</td></tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card accordion-item">
                                            <h2 class="accordion-header">
                                                <button
                                                class="accordion-button collapsed"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#btechDoc"
                                                aria-controls="accordionPayment-2">
                                                <h5><strong>
                                                Documents to be submitted at the time of B.Tech Admission
                                                </strong> </h5>
                                            
                                                </button>
                                            </h2>
                                            <div id="btechDoc" class="accordion-collapse collapse">
                                                <div class="accordion-body">
                                                    <table class="table table-bordered">
                                                        <tr><td>1.</td><td>Printout of Application form uploaded in the website</td></tr>
                                                        <tr><td>2.</td><td>SSLC/Equivalent certificate - Original with 3 Copies</td></tr>
                                                        <tr><td>3.</td><td>HSE/Equivalent certificate - Original with 3 Copies</td></tr>
                                                        <tr><td>4.</td><td>KEAM 2024 Data Sheet/Score Card - Original with 3 Copies</td></tr>
                                                        <tr><td>5.</td><td>TC & Conduct Certificate - Original</td></tr>
                                                        <tr><td>6.</td><td>Copy of Aadhaar Card</td></tr>
                                                        <tr><td>7.</td><td>Copy of KEAM Allotment Memo – For Govt Seat Only</td></tr>
                                                        <tr><td>8.</td><td>Passport Size Photo - 3 Copies</td></tr>
                                                        <tr><td>9.</td><td>For NRI Seat Only</td></tr>
                                                        <tr><td>9.1.</td><td>NRI sponsored form</td></tr>
                                                        <tr><td>9.2.</td><td>Copy of Valid Visa- 2 Copies</td></tr>
                                                        <tr><td>9.3</td><td>Copy of Valid Passport- 2 Copies</td></tr>
                                                        <tr><td>9.4.</td><td>Copy of Valid NRI Bank A/C passbook / Bank Statement</td></tr>
                                                        <tr><td colspan="3" style="color: #dc1136;">* .After submitting documents at the admission desk, you will receive an Admission Number. With obtained Admission Number you can pay the first year fee through online mode.</td></tr>
                                                    
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card accordion-item">
                                            <h2 class="accordion-header">
                                                <button
                                                class="accordion-button collapsed"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#scheduleNotice"
                                                aria-controls="accordionPayment-3">
                                            
                                            <h5><strong>
                                            Admission Schedule - Notice
                                                </strong> </h5>
                                                </button>
                                            </h2>
                                            <div id="scheduleNotice" class="accordion-collapse collapse">
                                                <div class="accordion-body">
                                                    <ul>
                                                        <li>
                                                        All applicants are requested to frequently visit the website .
                                                        </li>
                                                        <li>
                                                        The Admission process will be on merit basis and seats will be allotted based on the Open Merit rank  
                                                        </li>
                                                        <li>
                                                        Candidates should wait for the call from the admission cell of Vimal Jyothi at the stipulated time frame as per their rank and branch preference. Counseling may get delayed due to unprecedented incidents.  
                                                        </li>
                                                        <li>
                                                        Candidates who are provisionally admitted after the counseling should confirm their seat by remitting the fees through the link provided in the respective candidate login or at campus using multiple payment modes and by submitting the required documents at the college office. 
                                                        </li>
                                                        <li>
                                                        Non-payment of fee within the stipulated time frame will result in the forfeit of the confirmed seat. 
                                                        </li>

                                                        <li>
                                                        The admission process will be completed only when the allotted candidates complete the fee payment with submission of the documents.  
                                                        </li>
                                                    </ul>

                                                </div>
                                            </div>
                                        </div>

                                    

                                        <div class="card accordion-item">
                                            <h2 class="accordion-header">
                                                <button
                                                class="accordion-button collapsed"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#generalInfo"
                                                aria-controls="accordionPayment-5">
                                                <h5><strong>
                                            Geneal Information
                                                </strong> </h5>
                                                </button>
                                            </h2>
                                            <div id="generalInfo" class="accordion-collapse collapse">
                                                <div class="accordion-body">
                                            
                                                    <div class="card accordion-item">
                                                        <h2 class="accordion-header">
                                                            <button
                                                            class="accordion-button collapsed"
                                                            type="button"
                                                            data-bs-toggle="collapse"
                                                            data-bs-target="#btechgeneral"
                                                            aria-controls="accordionPayment-5">
                                                            <h5><strong>
                                                                B.Tech Courses & Seats
                                                            </strong> </h5>
                                                            </button>
                                                        </h2>
                                                        <div id="btechgeneral" class="accordion-collapse collapse">
                                                            <div class="accordion-body">
                                                                <table class="table table-bordered">
                                                                    <thead>
                                                                        <th>
                                                                            No
                                                                        </th>
                                                                        <th>
                                                                            Branch
                                                                        </th>
                                                                        <th>
                                                                            Duration
                                                                        </th>
                                                                        <th>
                                                                            Intake
                                                                        </th>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td>
                                                                                1

                                                                            </td>
                                                                            <td>
                                                                            Computer Science & Engineering-(CS) 
                                                                            </td>
                                                                            <td>
                                                                            4
                                                                            </td>

                                                                            <td>
                                                                            240
                                                                            </td>

                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                                2

                                                                            </td>
                                                                            <td>
                                                                            Computer Science and Design-(CG)
                                                                            </td>
                                                                            <td>
                                                                            4
                                                                            </td>

                                                                            <td>
                                                                            30
                                                                            </td>

                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                                3

                                                                            </td>
                                                                            <td>
                                                                            Artificial Intelligence & Data Science(AD)
                                                                            </td>
                                                                            <td>
                                                                            4
                                                                            </td>

                                                                            <td>
                                                                        120
                                                                            </td>

                                                                        </tr>
                                                                    
                                                                        <tr>
                                                                            <td>
                                                                                4

                                                                            </td>
                                                                            <td>
                                                                            Computer Science and Engineering(Cyber Security)-(CY)
                                                                            </td>
                                                                            <td>
                                                                            4
                                                                            </td>

                                                                            <td>
                                                                            60
                                                                            </td>

                                                                        </tr>
                                                                    
                                                                        <tr>
                                                                            <td>
                                                                                5

                                                                            </td>
                                                                            <td>
                                                                            Computer Science and Engineering and Business Systems-(BE)
                                                                            </td>
                                                                            <td>
                                                                            4
                                                                            </td>

                                                                            <td>
                                                                            60
                                                                            </td>

                                                                        </tr>
                                                                    
                                                                        <tr>
                                                                            <td>
                                                                            6

                                                                            </td>
                                                                            <td>
                                                                            Mechanical Engineering-(ME)
                                                                            </td>
                                                                            <td>
                                                                            4
                                                                            </td>

                                                                            <td>
                                                                            30
                                                                            </td>

                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                            7

                                                                            </td>
                                                                            <td>
                                                                            Electronics & Communication Engineering-(EC)
                                                                            </td>
                                                                            <td>
                                                                            4
                                                                            </td>

                                                                            <td>
                                                                            60
                                                                            </td>

                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                            8

                                                                            </td>
                                                                            <td>
                                                                            Electrical & Electronics Engineering-(EE)
                                                                            </td>
                                                                            <td>
                                                                            4
                                                                            </td>

                                                                            <td>
                                                                            60
                                                                            </td>

                                                                        </tr>
                                                                        <tr>
                                                                            <td>
                                                                            9

                                                                            </td>
                                                                            <td>
                                                                            Civil Engineering-(CE)
                                                                            </td>
                                                                            <td>
                                                                            4
                                                                            </td>

                                                                            <td>
                                                                            30
                                                                            </td>

                                                                        </tr>
                                                                    </tbody>
                                                                
                                                                </table>
                                                        
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card accordion-item">
                                                        <h2 class="accordion-header">
                                                            <button
                                                            class="accordion-button collapsed"
                                                            type="button"
                                                            data-bs-toggle="collapse"
                                                            data-bs-target="#btecheligibility"
                                                            aria-controls="accordionPayment-5">
                                                            <h5><strong>
                                                            Eligibility 
                                                            </strong> </h5>
                                                            </button>
                                                        </h2>
                                                        <div id="btecheligibility" class="accordion-collapse collapse">
                                                            <div class="accordion-body">
                                                                <h5>Eligibility criteria for B Tech Admission</h5>
                                                                <ul>
                                                                    <li>
                                                                        <strong>
                                                                        Nationality :

                                                                        </strong>  Candidates must be citizens of India / Persons of Indian origin (PIO) / Overseas citizen of India (OCI). PIO /OCI candidates are not eligible for any kind of reservation.
                                                                    </li>
                                                                    <li>
                                                                    <strong>
                                                                    Academic Requirements: 
                                                                    </strong> 
                                                                        Candidates who have passed Higher Secondary Examination, Kerala, or Examinations recognized as equivalent there to, with Physics and Mathematics as Compulsory subjects and Chemistry as one of the optional subject with at least 45% marks put together are eligible for admission.
                                                                    </li>
                                                                    <li>
                                                                    <strong>
                                                                    Entrance Examination:
                                                                    </strong> 
                                                                    Candidates should qualify in the Kerala Engineering Entrance Examination 2024 (KEAM 2024) conducted by the Commissioner of Entrance Exams, Govt. of Kerala are eligible (Candidates should have scored minimum of 10 marks each in Paper I and Paper II) Government allotment as well as management seats. Candidates who have not qualified in KEAM 2024 are eligible for admission in NRI seat only.
                                                                    </li>
                                                                    <li>
                                                                    <strong>
                                                                    NRI allotment:
                                                                    </strong> 
                                                                    Score in the entrance is not required for NRI allotment. However they have to fulfil the academic eligibility as per norms.
                                                                    </li>
                                                                    <li>
                                                                        <strong>
                                                                        Age
                                                                        </strong>
                                                                        Applicants should have completed 17 years of age on 31st December 2022. No relaxation of age will be allowed
                                                                    </li>
                                                                </ul>
                                                        
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="card accordion-item">
                                                        <h2 class="accordion-header">
                                                            <button
                                                            class="accordion-button collapsed"
                                                            type="button"
                                                            data-bs-toggle="collapse"
                                                            data-bs-target="#btecheligibility"
                                                            aria-controls="accordionPayment-5">
                                                            <h5><strong>
                                                            Admission procedure 
                                                            </strong> </h5>
                                                            </button>
                                                        </h2>
                                                        <div id="btecheligibility" class="accordion-collapse collapse">
                                                            <div class="accordion-body">
                                                                <p>The admission procedure at VJEC is as per the government regulations and the policies of the KCECMA association declared in the prospectus.</p>
                                                                <ul>
                                                                    <li>
                                                                        <strong>
                                                                        Government allotment:

                                                                        </strong>  50% of the total seats in each branch will be filled by the government allotment.
                                                                    </li>
                                                                    <li>
                                                                    <strong>
                                                                    Community seats in Govt allotment:
                                                                    </strong> 
                                                                    10% of the seats in each branch are allotted on community basis by the government. Applicants have to submit the relevant docs to prove their community as per the direction.
                                                                    </li>
                                                                    <li>
                                                                    <strong>
                                                                    NRI Seats: 
                                                                    </strong> 
                                                                    15% of the seats are allotted to the NRI category as per norms
                                                                    </li>
                                                                    <li>
                                                                    <strong>
                                                                    Management allotment: 
                                                                    </strong> 
                                                                    35% of the seats are allotted under management category on pure merit from the rank list published by the Vimal Jyothi College.  </li>
                                                                
                                                                </ul>
                                                        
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

                                <!-- Contact -->
                                <div class="row mt-5">
                                    <div class="col-12 text-center mb-4">
                                    <div class="badge bg-label-primary">Question?</div>
                                    <h4 class="my-2">You still have a question?</h4>
                                    <p>If you can't find question in our FAQ, you can contact us. We'll answer you shortly!</p>
                                    </div>
                                </div>
                                <div class="row text-center justify-content-center gap-sm-0 gap-3">
                                    <div class="col-sm-6">
                                    <div class="py-3 rounded bg-faq-section text-center">
                                        <span class="badge bg-label-primary my-3 rounded-2 p-2">
                                        <i class="ti ti-phone ti-md"></i>
                                        </span>
                                        <h4 class="mb-2"><a class="text-body" href="tel:+(810)25482568">+ (810) 2548 2568</a></h4>
                                        <p>We are always happy to help</p>
                                    </div>
                                    </div>
                                    <div class="col-sm-6">
                                    <div class="py-3 rounded bg-faq-section text-center">
                                        <span class="badge bg-label-primary my-3 rounded-2 p-2">
                                        <i class="ti ti-mail ti-md"></i>
                                        </span>
                                        <h4 class="mb-2"><a class="text-body" href="mailto:admission@vjec.ac.in">admission@vjec.ac.in</a></h4>
                                        <p>Best way to get a quick answer</p>
                                    </div>
                                    </div>
                                </div>
                                <!-- /Contact -->
                                </div>
                                <!-- / Content -->
                               
                                <!-- Footer -->
                                <footer class="content-footer footer bg-footer-theme">
                                    <div class="container-xxl">
                                        <div
                                        class="footer-container d-flex align-items-center justify-content-between py-2 flex-md-row flex-column">
                                        <div>
                                            ©
                                            <script>
                                            document.write(new Date().getFullYear());
                                            </script>
                                            ,Software Development Session ,All Rights Reserved 
                                        </div>
                                        <div class="d-none d-lg-inline-block">
                                        powered by
                                            <a href="https://vjec.ac.in/" target="_blank" class="footer-link text-primary fw-medium"
                                            >Vimal Jyothi Engineering College</a> 
                                            </div>
                                        </div>
                                    </div>
                                </footer>
                                <!-- / Footer -->

                                <div class="content-backdrop fade"></div>
                            </div>
                            <!-- Content wrapper -->
                            </div>
                            <!-- / Layout page -->
                        </div>

                        <!-- Overlay -->
                        <div class="layout-overlay layout-menu-toggle"></div>

                        <!-- Drag Target Area To SlideIn Menu On Small Screens -->
                        <div class="drag-target"></div>
                        </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
 
  
    <script>
   function toggleFileInput(id) {
    let checkbox = document.getElementById(id + "_check");
    let fileInput = document.getElementById(id);

    if (checkbox.checked) {
        fileInput.removeAttribute("disabled"); // Enable file input
    } else {
        fileInput.value = ""; // Clear file input
        fileInput.setAttribute("disabled", "disabled"); // Disable file input
    }
}
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    toggleExamFields(); // Ensure correct fields are shown
    calculateFinalMarks(); // Calculate marks in edit mode
    updateRankField(); // Ensure correct rank is displayed

    // Event listeners for exam type selection
    document.querySelectorAll('input[name="exam_type"]').forEach(radio => {
        radio.addEventListener("change", function() {
            toggleExamFields();
            updateRankField();
        });
    });
});

// Function to toggle KEAM & JEE fields
function toggleExamFields() {
    let examTypeInput = document.querySelector('input[name="exam_type"]:checked');
    let examType = examTypeInput ? examTypeInput.value : "KEAM"; // Default to KEAM

    document.getElementById('keamFields').style.display = (examType === "KEAM") ? "block" : "none";
    document.getElementById('jeeFields').style.display = (examType === "JEE") ? "block" : "none";
}

// Function to update Rank field dynamically
function updateRankField() {
    let examType = document.querySelector('input[name="exam_type"]:checked').value;
    let rankField = document.getElementById('rank');

    // KEAM & JEE rank values from the Blade template
    let keamRank = "{{ isset($keamStatus) ? $keamStatus->rank : '' }}";
    let jeeRank = "{{ isset($jeeStatus) ? $jeeStatus->rank : '' }}";

    // Assign correct rank based on exam type
    document.getElementById('rank').value = (examType === "JEE") ? jeeRank : keamRank;
}

// Function to calculate final marks for JEE

function calculateFinalMarksxcxcc()
    {
            let subjects = ['maths', 'physics', 'chemistry'];

            // Get manually entered total session marks
            let totalSession1 = parseFloat(document.getElementById('total_session1').value) || 0;
            let totalSession2 = parseFloat(document.getElementById('total_session2').value) || 0;

            // Determine which session has the higher total marks
            let bestSession = (totalSession1 >= totalSession2) ? 'session1' : 'session2';

            // Set the final total marks as the highest session total
            document.getElementById('final_total').value = Math.max(totalSession1, totalSession2);

            // Assign final marks from the best session
            subjects.forEach(subject => {
                let finalMarks = bestSession === 'session1' ? 
                    parseFloat(document.getElementById(subject + '_mark_session1').value) || 0 :
                    parseFloat(document.getElementById(subject + '_mark_session2').value) || 0;
                document.getElementById(subject + '_final').value = finalMarks;
            });
    }
    function calculateFinalMarks()
     {
          let subjects = ['maths', 'physics', 'chemistry'];

        // Ensure the total session inputs exist before accessing their values
        let totalSession1Element = document.getElementById('total_session1');
        let totalSession2Element = document.getElementById('total_session2');

        let totalSession1 = totalSession1Element ? parseFloat(totalSession1Element.value) || 0 : 0;
        let totalSession2 = totalSession2Element ? parseFloat(totalSession2Element.value) || 0 : 0;

        // Determine which session has the higher total marks
        let bestSession = (totalSession1 >= totalSession2) ? 'session1' : 'session2';

        // Set the final total marks as the highest session total if the final total field exists
        let finalTotalElement = document.getElementById('final_total');
        if (finalTotalElement) {
            finalTotalElement.value = Math.max(totalSession1, totalSession2);
        }

        // Assign final marks from the best session
        subjects.forEach(subject => {
            let session1Field = document.getElementById(subject + '_mark_session1');
            let session2Field = document.getElementById(subject + '_mark_session2');
            let finalField = document.getElementById(subject + '_final');

            if (finalField) {
                let finalMarks = bestSession === 'session1' ? 
                    (session1Field ? parseFloat(session1Field.value) || 0 : 0) :
                    (session2Field ? parseFloat(session2Field.value) || 0 : 0);

                finalField.value = finalMarks;
            }
        });
}



</script>


  
    
    <script>
       function getAdmissionDetail() {
            let admissionType = document.getElementById('admissionType').value;
            let regularDiv = document.getElementById('regularDiv');

            if (admissionType === "first_year") {
                regularDiv.style.display = "block"; 
            } else {
                regularDiv.style.display = "none"; 
            }
        }
        document.addEventListener("DOMContentLoaded", function() {
                updateMaxMarks(); // Set default values on page load
                getAdmissionDetail();
            });

            function updateMaxMarks() {
                let selectedBoard = document.querySelector('input[name="board"]:checked').value;

                let maxMarks = {
                    "CBSE": { "physics": 100, "chemistry": 100, "maths": 100 },
                    "ICSE": { "physics": 100, "chemistry": 100, "maths": 100 },
                    "State Board": { "physics": 120, "chemistry": 120, "maths": 120 },
                    "VHSE": { "physics": 100, "chemistry": 100, "maths": 100 },
                    'other': { "physics": 100, "chemistry": 100, "maths": 100 },

                };

                ["physics", "chemistry", "maths"].forEach(subject => {
                    document.getElementById(subject + "_max_" + subject).value = maxMarks[selectedBoard][subject];
                    calculatePercentage(subject); // Update percentage if marks are entered
                });
            }

            function calculatePercentage(subject) {
                let marks = document.getElementById(subject + "_marks").value;
                let maxMarks = document.getElementById(subject + "_max_" + subject).value;

                if (marks && maxMarks) {
                    let percentage = ((marks / maxMarks) * 100).toFixed(2);
                    document.getElementById(subject + "_percentage").value = percentage + "%";
                } else {
                    document.getElementById(subject + "_percentage").value = "";
                }
                calculateTotalPCM(); 
            }
            function calculateTotalPCM() {
                let physics = parseFloat(document.getElementById("physics_marks").value) || 0;
                let chemistry = parseFloat(document.getElementById("chemistry_marks").value) || 0;
                let maths = parseFloat(document.getElementById("maths_marks").value) || 0;

                let totalPCM = physics + chemistry + maths;
                document.getElementById("pcm_total").value = totalPCM;

                let maxPhysics = parseFloat(document.getElementById("physics_max_physics").value) || 0;
                let maxChemistry = parseFloat(document.getElementById("chemistry_max_chemistry").value) || 0;
                let maxMaths = parseFloat(document.getElementById("maths_max_maths").value) || 0;

                let totalMaxPCM = maxPhysics + maxChemistry + maxMaths;
                let pcmPercentage = ((totalPCM / totalMaxPCM) * 100).toFixed(2);

                document.getElementById("pcm_percentage").value = pcmPercentage + "%";
            }

    </script>

    <script>
        function getState()
        {
            if(document.getElementById('nationality').value == "other")
            {
                document.getElementById('stateDomicile').style.display = "none;"
                
            }
            else
            {
                document.getElementById('stateDomicile').style.display = "block;"
            }
        }

    </script>

    <script src="{{asset('assets/vendor/libs/jquery/jquery.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/popper/popper.js')}}"></script>
    <script src="{{asset('assets/vendor/js/bootstrap.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/node-waves/node-waves.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/hammer/hammer.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/i18n/i18n.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/typeahead-js/typeahead.js')}}"></script>
    <script src="{{asset('assets/vendor/js/menu.js')}}"></script>

   
   
    <script src="{{asset('assets/js/main.js')}}"></script>
    

   
  </body>
</html>
