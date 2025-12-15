<!doctype html>

<html
  lang="en"
  class="light-style layout-wide customizer-hide"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="../../assets/"
  data-template="vertical-menu-template">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>VJEC | Admission Enquiry</title>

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
    <!-- Vendor -->
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/@form-validation/form-validation.css')}}" />

    <!-- Page CSS -->
    <!-- Page -->
    <link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-auth.css')}}" />

    <!-- Helpers -->
    <script src="{{asset('assets/vendor/js/helpers.js')}}"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Template customizer: To hide customizer set displayCustomizer value false in config.js.  -->
    <script src="{{asset('assets/vendor/js/template-customizer.js')}}"></script>
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="{{asset('assets/js/config.js')}}"></script>
  </head>

  <body>
    <!-- Content -->

    <div class="authentication-wrapper authentication-cover authentication-bg">
      <div class="authentication-inner row">
        <!-- /Left Text -->
        <div class="d-none d-lg-flex col-lg-6 p-0">
          <div class="auth-cover-bg auth-cover-bg-color d-flex justify-content-center align-items-center">
            <img
              src="../../assets/img/illustrations/auth-register-illustration-light.png"
              alt="auth-register-cover"
              class="img-fluid my-5 auth-illustration"
              data-app-light-img="illustrations/auth-register-illustration-light.png"
              data-app-dark-img="illustrations/auth-register-illustration-dark.png" />

            <img
              src="../../assets/img/illustrations/bg-shape-image-light.png"
              alt="auth-register-cover"
              class="platform-bg"
              data-app-light-img="illustrations/bg-shape-image-light.png"
              data-app-dark-img="illustrations/bg-shape-image-dark.png" />
          </div>
        </div>
        <!-- /Left Text -->

        <!-- Register -->
        <div class="d-flex col-12 col-lg-6 align-items-center p-sm-5 p-4">
          <div class="w-px-800 mx-auto">
            <!-- Logo -->
            <div class="app-brand mb-4">
              <a href="{{url('/')}}" class="app-brand-link gap-2">
                <span class="app-brand-logo ">
                    <img src="{{asset('assets/img/logoNew.png')}}">
              
                </span>
              </a>
            </div>
            <!-- /Logo -->
            <h3 class="mb-1">Admission {{Carbon\Carbon::parse(now())->year}}</h3>
            <p class="mb-4">Please register here </p>

            <div class="row">
                <div class="col-xl-12">
                    <form  enctype="multipart/form-data"  method="post" action="{{route('admissionEnquiry-step1.submit')}}">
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
                                    <input type="text" class="form-control" id="name" name="name" value="{{old('name')}}" required  oninput="this.value = this.value.toUpperCase();">
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <label for="email" class="form-label">Email<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="email" name="email" value="{{old('email')}}" required >
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <label for="mobile" class="form-label">Mobile Number<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="mobile" name="mobile" value="{{old('mobile')}}" required>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <label for="parent" class="form-label">Name of Parent / Guardian<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="parent" name="parent" value="{{old('parent')}}" required  oninput="this.value = this.value.toUpperCase();">
                                </div>
                                
                                <div class="col-sm-6 mb-3">
                                    <label for="mobile" class="form-label">Parent's Mobile Number<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="mobile" name="parentMobile" value="{{old('parentMobile')}}" required>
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
                                <div class="col-sm-6 mb-3 form-group">
                                    <label class="form-label" for="admissionFor">Admission Seeking for</label>
                                        <select
                                            id="form-repeater-1-1" class="select2 form-select"
                                            data-style="btn-transparent"
                                            data-icon-base="ti"
                                            data-tick-icon="ti-check text-white"
                                            name="admissionFor"
                                            > 
                                            <option value="" @if(old('admissionFor') == "") selected @endif>Select one</option>
                                            <option value="btech" @if(old('admissionFor') == "btech") selected @endif >B.Tech</option>
                                            <option value="mtech" @if(old('admissionFor') == "mtech") selected @endif>M.Tech</option>
                                            <option value="other" @if(old('gender') == "other") selected @endif>Other</option>
                                        
                                        </select>
                                    

                                </div>
                                
                            
                            
                            
                                <div class="col-sm-6 mb-3">
                                    <label for="branchId" class="form-label">Preferred Branch </label>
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
                                    <label class="form-label" for="religion">Religion</label>
                                    <select
                                        name="religion" class="select2 form-select"
                                        data-style="btn-transparent"
                                        data-icon-base="ti"
                                        data-tick-icon="ti-check text-white"
                                        id="religion" onchange="toggleChristianFields()"

                                        >  
                                        <option value="" @if(old('religion') == "") selected @endif>Select one</option>
                                        <option value="Christian" @if(old('religion') == "Christian") selected @endif>Christian</option>
                                        <option value="Hindu" @if(old('religion') == "Hindu") selected @endif>Hindu</option>
                                        <option value="Muslim" @if(old('religion') == "Muslim") selected @endif>Muslim</option>
                                        <option value="Other" @if(old('religion') == "Other") selected @endif>Other</option>
                                
                                    </select>
                                    
                                </div> 
                                <div class="col-sm-6 mb-3" id="otherReligion" style="display:none;">
                                        <label class="form-label" for="newReligion">Religion(new) </label>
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
                                        value="{{old('caste')}}"
                                    
                                        aria-label=""  oninput="this.value = this.value.toUpperCase();" />
                                </div>
                               
                                <div id="christian-fields" style="display: none;">
                                  <div class="row">
 <div class="col-sm-6 mb-3">
                                        <label class="form-label" for="parish">Parish</label>
                                        <input
                                            type="text"
                                            name="parish"
                                            id="parish"
                                            class="form-control"
                                            value="{{ old('parish') }}"
                                            oninput="this.value = this.value.toUpperCase();"
                                            placeholder="Enter Parish"
                                        />
                                    </div>

                                    <div class="col-sm-6 mb-3">
                                        <label class="form-label" for="diocese">Diocese</label>
                                        <input
                                            type="text"
                                            name="diocese"
                                            id="diocese"
                                            class="form-control"
                                            value="{{ old('diocese') }}"
                                            oninput="this.value = this.value.toUpperCase();"
                                            placeholder="Enter Diocese"
                                        />
                                    </div>
                                  </div>
                                   
                                </div>

                            
                                
                            
                                <div class="col-sm-6 mb-3">
                                    <label class="form-label" for="address_res"> Address</label>
                                    <textarea class="form-control" name="address_res"  oninput="this.value = this.value.toUpperCase();">{{old('address_res')}}</textarea>
                                </div>   
                                
                            </div>
                            <div class="row">
                                <div class="col-md-4">

                                </div>
                                <div class="col-md-4">
                                <button type="submit" class="btn btn-primary">SAVE</button>
                                </div>
                                <div class="col-md-4">
                                    
                                </div>
                                
                            </div>
                    </form>      

                </div>
            </div>

            <p class="text-center">
              <span>Already have an account?</span>
              <a href="{{url('/')}}">
                <span>Sign in instead</span>
              </a>
            </p>

            <div class="divider my-4">
              <div class="divider-text">or</div>
            </div>

            <div class="d-flex justify-content-center">
              <a href="javascript:;" class="btn btn-icon btn-label-facebook me-3">
                <i class="tf-icons fa-brands fa-facebook-f fs-5"></i>
              </a>

              <a href="javascript:;" class="btn btn-icon btn-label-google-plus me-3">
                <i class="tf-icons fa-brands fa-google fs-5"></i>
              </a>

              <a href="javascript:;" class="btn btn-icon btn-label-twitter">
                <i class="tf-icons fa-brands fa-twitter fs-5"></i>
              </a>
            </div>
          </div>
        </div>
        <!-- /Register -->
      </div>
    </div>
<script>
  function toggleChristianFields() {
    var religion = document.getElementById("religion").value;
    var christianFields = document.getElementById("christian-fields"); // ✅ match the actual ID

    if (religion === "Christian") {
      christianFields.style.display = "block";
    } else {
      christianFields.style.display = "none";
    }

    // Show/hide "Other" religion field
    var otherReligion = document.getElementById("otherReligion");
    if (religion === "Other") {
      otherReligion.style.display = "block";
    } else {
      otherReligion.style.display = "none";
    }
  }

  // Run on page load for pre-filled values
  window.onload = toggleChristianFields;
</script>

    <!-- / Content -->
   
    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->

    <script src="{{asset('assets/vendor/libs/jquery/jquery.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/popper/popper.js')}}"></script>
    <script src="{{asset('assets/vendor/js/bootstrap.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/node-waves/node-waves.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/hammer/hammer.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/i18n/i18n.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/typeahead-js/typeahead.js')}}"></script>
    <script src="{{asset('assets/vendor/js/menu.js')}}"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{asset('assets/vendor/libs/@form-validation/popular.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/bootstrap5.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/@form-validation/auto-focus.js')}}"></script>

    <!-- Main JS -->
    <script src="{{asset('assets/js/main.js')}}"></script>

    <!-- Page JS -->
    <script src="{{asset('assets/js/pages-auth.js')}}"></script>
   
  </body>
</html>
