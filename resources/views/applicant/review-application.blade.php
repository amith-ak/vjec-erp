<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applicant Review | Vimal Jyothi Engineering College</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
</head>
<body>
@include('sweetalert::alert')
@php
    $user = Auth::user();
    $applicant = $user->viewApplicant;
@endphp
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

<div class="container mt-4">
    <!-- <button class="btn btn-primary print-btn mt-2" onclick="window.print()">Print</button> -->

    <!-- Accordion for Sections -->
    <div class="accordion mt-3" id="reviewAccordion">

        <!-- Personal Details -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#personalDetails">
                   
                        Personal Details
                       
                   
                   
                </button>
            </h2>
            <div id="personalDetails" class="accordion-collapse collapse show">
                <div class="accordion-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-6">
                                          <h5>Personal Informations</h5>
                                        </div>
                                        <div class="col-md-6">
                                            <a href="{{url('/')}}" class="btn btn-secondary">Edit</a>
                            
                                        </div>
                                    </div>
                                   
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr><th>Admission Category</th><td> {{$applicant->viewAdmissionCategory->title}}</td></tr>
                                        <tr><th>Admission For </th><td>{{$applicant->admissionFor}}</td></tr>
                                        <tr><th>Name</th><td>{{$applicant->prefix}}&nbsp;{{$applicant->name}}</td></tr>
                                        <tr><th>Gender</th><td>{{$applicant->gender}}</td></tr>
                                        <tr><th>Email</th><td>{{$applicant->email}}</td></tr>
                                        <tr><th>Phone</th><td>{{$applicant->mobile}}</td></tr>
                                        <tr><th>Religion</th><td>{{$applicant->religion}}</td></tr>
                                        <tr><th>Caste</th><td>{{$applicant->caste}}-{{$applicant->casteCategory}}</td></tr>
                                        <tr><th>Nationality & State</th><td>{{$applicant->nationality}},@if($applicant->viewState) {{$applicant->viewState->title}} @endif</td></tr>
                                        <tr><th>Aadhaar Number</th><td>{{$applicant->aadharNo}}</td></tr>
                                        <tr><th>Blood Group</th><td>{{$applicant->bloodGroup}}</td></tr>
                                        <tr><th>Address</th><td>{{$applicant->address_res}}</td></tr>
                                    
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-6">
                                        <h5>Parent's Informations</h5>
                                        </div>
                                        <div class="col-md-6">
                                        <a href="{{url('/')}}" class="btn btn-secondary">Edit</a>
                              
                                        </div>
                                    </div>
                                   
                                   
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr><th>Father's Name</th><td> {{$applicant->viewFamily->fatherName}}</td></tr>
                                        <tr><th>Father's Mobile </th><td>{{$applicant->viewFamily->fatherMobile}}</td></tr>
                                        <tr><th>Father's Email</th><td>{{$applicant->viewFamily->fatherEmail}}</td></tr>
                                        <tr><th>Father's Occupiation</th><td>{{$applicant->viewFamily->fatherOccup}}</td></tr>
                                        <tr><th>Permanent Address</th><td>{{$applicant->viewFamily->addressPer}}</td></tr>
                                        <tr><th>Communication Address</th><td>{{$applicant->viewFamily->addressComm}}</td></tr>                                  
                                        <tr><th>Mother's Name</th><td> {{$applicant->viewFamily->motherName}}</td></tr>
                                        <tr><th>Mother's Mobile </th><td>{{$applicant->viewFamily->motherMobile}}</td></tr>
                                        <tr><th>Mother's Email</th><td>{{$applicant->viewFamily->motherEmail}}</td></tr>
                                        <tr><th>Mother's Occupiation</th><td>{{$applicant->viewFamily->motherOccup}}</td></tr>
                                        <tr><th>Guardian's Name</th><td>{{$applicant->viewFamily->guardName}}</td></tr>
                                        <tr><th>Guardian's Mobile</th><td>{{$applicant->viewFamily->guardMobile}}</td></tr>
                                    
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Educational Details -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#educationDetails">
                    Educational Details
                </button>
            </h2>
            <div id="educationDetails" class="accordion-collapse collapse">
                <div class="accordion-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-6">
                                          <h5>Educational Informations</h5>
                                        </div>
                                        <div class="col-md-6">
                                            <a href="{{url('/')}}" class="btn btn-secondary">Edit</a>
                            
                                        </div>
                                    </div>
                                   
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr><th>Qualification</th><td> {{$applicant->viewEducation->qualification}}</td></tr>
                                        <tr><th>Institution </th><td>{{$applicant->viewEducation->institution}}</td></tr>
                                        <tr><th>University / Board</th><td>{{$applicant->viewEducation->university}}</td></tr>
                                        <tr><th>Registration No</th><td>{{$applicant->viewEducation->registrationNo}}</td></tr>
                                        <tr><th>Year of pass out</th><td>{{$applicant->viewEducation->passYear}}</td></tr>
                                       
                                        <tr><th>Achieved Marks</th><td>{{$applicant->viewEducation->acheivedMarks}} / {{$applicant->viewEducation->totalMarks}}</td></tr>
                                        
                                        <tr><th>Physics Mark</th><td>{{$applicant->viewEducation->phyMarks}} / {{$applicant->viewEducation->phyMax}} </td></tr>
                                        <tr><th>Chemistry Mark</th><td>{{$applicant->viewEducation->chemMarks}} / {{$applicant->viewEducation->chemMax}} </td></tr>
                                        <tr><th>Physics Mark</th><td>{{$applicant->viewEducation->mathsMarks}} / {{$applicant->viewEducation->mathMax}} </td></tr>
                                        <tr><th>PCM Mark</th><td>{{$applicant->viewEducation->pcm}}  </td></tr>
                                        @if($applicant->viewEducation->percentage)
                                        <tr><th>Percentage</th><td>{{$applicant->viewEducation->percentage}}%  </td></tr>
                                        @endif
                                        @if($applicant->viewEducation->grade)
                                        <tr><th>Grade</th><td>{{$applicant->viewEducation->grade}}  </td></tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                        </div>
                       
                    </div>
                </div>
            </div>
        </div>

        <!-- Preferences -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#preferences">
                    Preferences
                </button>
            </h2>
            <div id="preferences" class="accordion-collapse collapse">
                <div class="accordion-body">
                <div class="accordion-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-6">
                                          <h5>Preferences</h5>
                                        </div>
                                        <div class="col-md-6">
                                            <a href="{{url('/')}}" class="btn btn-secondary">Edit</a>
                            
                                        </div>
                                    </div>
                                   
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr><th>Option 1</th><td> {{$applicant->viewPreference->viewOption1->title}}</td></tr>
                                       @if($applicant->viewPreference->viewOption2)
                                         <tr><th>Option 2</th><td> {{$applicant->viewPreference->viewOption2->title}}</td></tr>
                                       @endif
                                       @if($applicant->viewPreference->viewOption3)
                                        <tr><th>Option 3</th><td> {{$applicant->viewPreference->viewOption3->title}}</td></tr>
                                        @endif
                                        @if($applicant->viewPreference->viewOption4)
                                        <tr><th>Option 4</th><td> {{$applicant->viewPreference->viewOption4->title}}</td></tr>
                                        @endif
                                       @if($applicant->viewPreference->viewOption5)
                                        <tr><th>Option 5</th><td> {{$applicant->viewPreference->viewOption5->title}}</td></tr>
                                        @endif
                                        @if($applicant->viewPreference->viewOption6)
                                        <tr><th>Option 6</th><td> {{$applicant->viewPreference->viewOption6->title}}</td></tr>
                                        @endif
                                        @if($applicant->viewPreference->viewOption7)
                                        <tr><th>Option 7</th><td> {{$applicant->viewPreference->viewOption7->title}}</td></tr>
                                        @endif
                                        @if($applicant->viewPreference->viewOption8)
                                        <tr><th>Option 8</th><td> {{$applicant->viewPreference->viewOption8->title}}</td></tr>
                                        @endif
                                        @if($applicant->viewPreference->viewOption9)
                                        <tr><th>Option 9</th><td> {{$applicant->viewPreference->viewOption9->title}}</td></tr>
                                        @endif
                                        @if($applicant->viewPreference->viewOption10)
                                        <tr><th>Option 10</th><td> {{$applicant->viewPreference->viewOption10->title}}</td></tr>
                                        @endif
                                      
                                       
                                    </table>
                                </div>
                            </div>
                        </div>
                       
                    </div>
                </div>
                </div>
            </div>
        </div>
         <!-- Entrance Status -->
         <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#entranceStatus">
                    Entrance Status
                </button>
            </h2>
            <div id="entranceStatus" class="accordion-collapse collapse">
                <div class="accordion-body">
                <div class="accordion-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-6">
                                          <h5>Entrance Status</h5>
                                        </div>
                                        <div class="col-md-6">
                                            <a href="{{url('/')}}" class="btn btn-secondary">Edit</a>
                            
                                        </div>
                                    </div>
                                   
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <thead>
                                            <th>Exam</th>
                                            <th>Application Number</th>
                                            <th>Roll Number</th>
                                            <th>NTA / Normalized Score</th>
                                            <th>KEAM Percentile</th>
                                            <th>Rank</th>
                                        </thead>
                                        <tbody>
                                            @foreach($applicant->viewEntrance as $entrance)
                                            <tr>
                                                <td>{{$entrance->examType}}</td>
                                                <td>{{$entrance->applicationNo}}</td>
                                                <td>{{$entrance->rollNo}}</td>
                                                <td>
                                                    @if($entrance->examType == "JEE")
                                                    {{$entrance->nta_score}}
                                                    @endif
                                                    @if($entrance->examType == "KEAM")
                                                    {{$entrance->normalized_score}}
                                                    @endif
                                                </td>
                                                <td>
                                                   @if($entrance->examType == "KEAM")
                                                    {{$entrance->keam_percentile}}
                                                    @endif
                                                </td>
                                                <td> {{$entrance->rank}}</td>
                                             
                                            </tr>
                                            @endforeach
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
         <!-- Certificate Status -->
         <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#certificateStatus">
                  Uploaded Certificates 
                </button>
              </h2>
            <div id="certificateStatus" class="accordion-collapse collapse">
                <div class="accordion-body">
                <div class="accordion-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-6">
                                          <h5>Uploaded Certificates</h5>

                                        </div>
                                        <div class="col-md-6">
                                            <a href="{{url('/')}}" class="btn btn-secondary">Edit</a>
                                            <!-- <button class="btn btn-primary" onclick="printCertificates()">Print</button>
                 -->
                                        </div>
                                    </div>
                                   
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered" id="certificateTable">
                                        <thead>
                                            <th>Certificate</th>
                                            <th>Doc</th>
                                           
                                        </thead>
                                        <tbody>
                                            @foreach($applicant->viewCertificates as $certificate)
                                                @if($certificate->certificate != 0)
                                                <tr>
                                                    <td>{{$certificate->title}}</td>
                                                    <td><a href="{{asset($certificate->certificate)}}" target="_blank">View Doc</a></td>
                                                
                                                </tr>
                                                @endif
                                            @endforeach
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

    </div> <!-- End Accordion -->
    <div class="container mt-5">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" id="declarationCheckbox" required @if($applicant->terms =="yes") checked @endif>
            <label class="form-check-label" for="declarationCheckbox">
                I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#declarationModal">Declaration</a>
            </label>
        </div>
    </div>
    <div class="modal fade" id="declarationModal" tabindex="-1" aria-labelledby="declarationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
            <style>
                /* Ensuring A4 page size */
                @media print {
                    body {
                        width: 210mm;
                        height: 297mm;
                        margin: 0;
                    }
                    .print-btn {
                        display: none; /* Hide print button when printing */
                    }
                }
                 /* A4 Page Styling */
        .declaration-page {
            width: 21cm;
            min-height: 29.7cm;
            padding: 2cm;
            margin: auto;
            background: white;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }
            </style>
        <div class="declaration-page printableDeclaration modal-content">
            <div class="modal-header">
                <div class="text-end m-3">
                </div>
                <div class="header">
                    <!-- <div class="row">
                        <div class="col-md-10"></div>
                        <div class="col-md-2" style="float:right;">
                            <button class="btn btn-primary print-btn" onclick="window.print()" style="float:right;"><i class="fa fa-print"></i></button>
                        </div>
                    </div> -->
                    <div class="row">
                        
                        <div class="col-md-4">
                        <img src="{{asset('assets/img/logoNew.png')}}" alt="College Logo"> <!-- Replace with actual logo URL -->
                
                        </div>
                        <div class="col-md-8">
                        <h4>Vimal Jyothi Engineering College</h4>
                            <p  style="font-size: 12px;">JYOTHI NAGAR, CHEMPERI, KANNUR D.T, KERALA - 670632</p>
                            <p  style="font-size: 12px;">Email: info@vjec.ac.in | Phone: +91 1234567890</p>
                        
                        </div>
                    </div>
                </div><br>
                
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <style>
       

        /* Ensure everything fits well for print */
        @media print {
            body {
                background: none;
            }
            
        }
    </style>
            <div class="modal-body">
            <div >
                  <!-- Header Section -->
                  

            <form enctype="multipart/form-data" id="declaration_Form" action="{{ url('applicant/declarationForm/submit/'.$applicant->id) }}" method="POST">      
            @csrf
               
                <p style="font-size: 12px;">
                        I have carefully read the academic and administrative rules and regulations of the B.Tech. Programme as given in the Information Brochure,
                Application Material & Prospectus and agree to abide by the same. I understand that these rules are only indicative and the complete list of rules and
                regulations as updated from time to time will be given to me on my admission in the form of Student Handbook and / or any other communication
                issued from time to time. I also understand that Vimal Jyothi Engineering College reserves the right to change/modify the rules and regulations from
                time to time and I agree to abide by the same. I agree to pay the fee as per the schedule of fee payment stipulated. I hereby declare that the information
                provided by me in the Application is true and correct to the best of my knowledge. My signature below certifies that I have read, understood and
                agreed to the rules and regulations of Vimal Jyothi Engineering College including 'Disclosure and Legal Aspects' (given on the last page), and my
                financial responsibilities.I also will abide by the rules and regulations of the AICTE, university and state regarding the ragging, discipline, admission
                and separation.
                                
            </p>
            <div class="row mt-4">
                    <!-- Left Side: Candidate's Details -->
                    <div class="col-md-6">
                        <label>Place:</label>
                        <input type="text" name="place" class="form-control mb-2" placeholder="Enter Place" @if($applicant->place) value="{{$applicant->place}}" @else value="{{old('place')}}" @endif>
                        <input type="hidden" name="applicant_id" class="form-control mb-2" value="{{$applicant->id}}">

                        <label>Date:</label>
                        <input type="date" class="form-control mb-3" name="date" @if($applicant->finalSubdate) value="{{$applicant->finalSubdate}}" @else value="{{old('date')}}" @endif>

                        <div class="text-center mt-3">
                            <label><strong>Candidate's Signature</strong></label>
                           <input type="file" class="form-control" name="candiSign">
                           @if($applicant->candSign)
                           <img src="{{asset($applicant->candSign)}}" style="max-width:32px;">
                           @endif
                        </div>
                    </div>

                    <!-- Right Side: Parent's Signature -->
                    <div class="col-md-6">
                        <div class="text-center">
                            <label><strong>Parent's Signature</strong></label>
                            <input type="file" class="form-control" name="parentSign">
                            @if($applicant->parentSign)
                            <img src="{{asset($applicant->parentSign)}}" style="max-width:32px;">
                            @endif
                        </div>
                    </div>
                </div>
               

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-success" id="agree-btn">Agree & Submit</button>
                  </div>
            <h5>For Office Use Only</h5>
            <hr class="my-4">
            <p>Certificate Verified</p>
            <p>Name & Signature Of the Verified Official</p>
            <p>Admission Granted/Not Granted</p>
            <p>Admission Number </p>
            <p>Date of Admission -</p>
            <div class="row" style="padding-top:20px;">
                <div class="col-md-6">
                    <h5>Principal</h5>
                </div>
                <div class="col-md-6">
                <h5 style="float:right;">Manager</h5> 
               </div>
            </div>
             </form>
            </div>
        </div>
    </div>
</div>
</div> <!-- End Container -->



<!-- Bootstrap 5 Scripts -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
