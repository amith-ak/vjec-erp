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
            <!-- <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="{{url('/')}}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="https://vjec.ac.in/">About</a></li>

                    <li class="nav-item"><a class="nav-link" href="https://vjec.ac.in/contact">Contact</a></li>

                     Profile Dropdown -->
                    <!-- <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @if($applicant)
                                <img src="{{ asset('assets/img/avatar.JPG') }}" alt="Profile" class="rounded-circle" width="30">
                                {{ $applicant->name }}
                            @else
                                <img src="{{ asset('assets/img/avatar.JPG') }}" alt="Profile" class="rounded-circle" width="30">
                                Guest
                            @endif

                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                            @if($applicant)
                                <li><a class="dropdown-item" href="#">Applicant ID: {{ $applicant->applicantId }}</a></li>
                                <li><a class="dropdown-item" href="{{ url('/') }}">{{ $applicant->mobile }}, {{ $applicant->email }}</a></li>
                            @else
                                <li><a class="dropdown-item" href="#">Applicant ID: N/A</a></li>
                                <li><a class="dropdown-item" href="{{ url('/') }}">No contact info</a></li>
                            @endif

                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="{{ url('/logout') }}">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav> --> 


   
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
                                        <tr>
                                            <th>Admission Category</th>
                                            <td>
                                                @if($applicant && $applicant->viewAdmissionCategory)
                                                    {{ optional($applicant->viewAdmissionCategory)->title ?? 'N/A' }}

                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                        </tr>
                                    

                                         @if($applicant)
                                            <tr><th>Admission For</th><td>{{ $applicant->admissionFor }}</td></tr>
                                            <tr><th>Name</th><td>{{ $applicant->prefix }}&nbsp;{{ $applicant->name }}</td></tr>
                                            <tr><th>Gender</th><td>{{ $applicant->gender }}</td></tr>
                                            <tr><th>Email</th><td>{{ $applicant->email }}</td></tr>
                                            <tr><th>Phone</th><td>{{ $applicant->mobile }}</td></tr>
                                            <tr><th>Religion</th><td>{{ $applicant->religion }}</td></tr>
                                            <tr><th>Caste</th><td>{{ $applicant->caste }} - {{ $applicant->casteCategory }}</td></tr>
                                            <tr>
                                                <th>Nationality & State</th>
                                                <td>
                                                    {{ $applicant->nationality }},
                                                    {{ $applicant->viewState?->title ?? 'N/A' }}
                                                </td>
                                            </tr>
                                            <tr><th>Aadhaar Number</th><td>{{ $applicant->aadharNo }}</td></tr>
                                            <tr><th>Blood Group</th><td>{{ $applicant->bloodGroup }}</td></tr>
                                            <tr><th>Address</th><td>{{ $applicant->address_res }}</td></tr>
                                        @else
                                            <tr><td colspan="2">Applicant details not available.</td></tr>
                                        @endif
                                    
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
                                        @if($applicant && $applicant->viewFamily)
                                            <tr><th>Father's Name</th><td>{{ $applicant->viewFamily->fatherName }}</td></tr>
                                            <tr><th>Father's Mobile</th><td>{{ $applicant->viewFamily->fatherMobile }}</td></tr>
                                            <tr><th>Father's Email</th><td>{{ $applicant->viewFamily->fatherEmail }}</td></tr>
                                            <tr><th>Father's Occupation</th><td>{{ $applicant->viewFamily->fatherOccup }}</td></tr>
                                            <tr><th>Permanent Address</th><td>{{ $applicant->viewFamily->addressPer }}</td></tr>
                                            <tr><th>Communication Address</th><td>{{ $applicant->viewFamily->addressComm }}</td></tr>
                                            <tr><th>Mother's Name</th><td>{{ $applicant->viewFamily->motherName }}</td></tr>
                                            <tr><th>Mother's Mobile</th><td>{{ $applicant->viewFamily->motherMobile }}</td></tr>
                                            <tr><th>Mother's Email</th><td>{{ $applicant->viewFamily->motherEmail }}</td></tr>
                                            <tr><th>Mother's Occupation</th><td>{{ $applicant->viewFamily->motherOccup }}</td></tr>
                                            <tr><th>Guardian's Name</th><td>{{ $applicant->viewFamily->guardName }}</td></tr>
                                            <tr><th>Guardian's Mobile</th><td>{{ $applicant->viewFamily->guardMobile }}</td></tr>
                                        @else
                                            <tr><td colspan="2">Family details not available.</td></tr>
                                        @endif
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
                                        <div class="col-md-6 text-end">
                                            <a href="{{ url('/') }}" class="btn btn-secondary">Edit</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">

                                        <tr>
                                            <th>Qualification</th>
                                            <td>{{ $applicant->viewEducation?->qualification ?? 'N/A' }}</td>
                                        </tr>

                                        <tr>
                                            <th>Institution</th>
                                            <td>{{ $applicant->viewEducation?->institution ?? 'N/A' }}</td>
                                        </tr>

                                        <tr>
                                            <th>University</th>
                                            <td>{{ $applicant->viewEducation?->university ?? 'N/A' }}</td>
                                        </tr>

                                        <tr>
                                            <th>Registration Number</th>
                                            <td>{{ $applicant->viewEducation?->registrationNo ?? 'N/A' }}</td>
                                        </tr>

                                        <tr>
                                            <th>Year of Passing</th>
                                            <td>{{ $applicant->viewEducation?->passYear ?? 'N/A' }}</td>
                                        </tr>

                                        <tr>
                                            <th>Achieved Marks</th>
                                            <td>{{ $applicant->viewEducation?->acheivedMarks ?? 'N/A' }}</td>
                                        </tr>

                                         @if($applicant && $applicant->viewEducation)
                                            <tr>
                                                <th>Physics Mark</th>
                                                <td>{{ $applicant->viewEducation->phyMarks }} / {{ $applicant->viewEducation->phyMax }}</td>
                                            </tr>
                                            <tr>
                                                <th>Chemistry Mark</th>
                                                <td>{{ $applicant->viewEducation->chemMarks }} / {{ $applicant->viewEducation->chemMax }}</td>
                                            </tr>
                                            <tr>
                                                <th>Maths Mark</th>
                                                <td>{{ $applicant->viewEducation->mathsMarks }} / {{ $applicant->viewEducation->mathMax }}</td>
                                            </tr>
                                            <tr>
                                                <th>PCM Mark</th>
                                                <td>{{ $applicant->viewEducation->pcm }}</td>
                                            </tr>
                                            <tr>
                                                <th>Percentage</th>
                                                <td>{{ $applicant->viewEducation->percentage }}</td>
                                            </tr>
                                            <tr>
                                                <th>Grade</th>
                                                <td>{{ $applicant->viewEducation->grade }}</td>
                                            </tr>
                                        @else
                                            <tr><td colspan="2">Education details not available</td></tr>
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
                                       @if($applicant && $applicant->viewPreference)
                                            @if($applicant->viewPreference->viewOption1)
                                                <tr><th>Option 1</th><td>{{ $applicant->viewPreference->viewOption1->title }}</td></tr>
                                            @endif
                                            @if($applicant->viewPreference->viewOption2)
                                                <tr><th>Option 2</th><td>{{ $applicant->viewPreference->viewOption2->title }}</td></tr>
                                            @endif
                                            @if($applicant->viewPreference->viewOption3)
                                                <tr><th>Option 3</th><td>{{ $applicant->viewPreference->viewOption3->title }}</td></tr>
                                            @endif
                                            @if($applicant->viewPreference->viewOption4)
                                                <tr><th>Option 4</th><td>{{ $applicant->viewPreference->viewOption4->title }}</td></tr>
                                            @endif
                                            @if($applicant->viewPreference->viewOption5)
                                                <tr><th>Option 5</th><td>{{ $applicant->viewPreference->viewOption5->title }}</td></tr>
                                            @endif
                                            @if($applicant->viewPreference->viewOption6)
                                                <tr><th>Option 6</th><td>{{ $applicant->viewPreference->viewOption6->title }}</td></tr>
                                            @endif
                                            @if($applicant->viewPreference->viewOption7)
                                                <tr><th>Option 7</th><td>{{ $applicant->viewPreference->viewOption7->title }}</td></tr>
                                            @endif
                                            @if($applicant->viewPreference->viewOption8)
                                                <tr><th>Option 8</th><td>{{ $applicant->viewPreference->viewOption8->title }}</td></tr>
                                            @endif
                                            @if($applicant->viewPreference->viewOption9)
                                                <tr><th>Option 9</th><td>{{ $applicant->viewPreference->viewOption9->title }}</td></tr>
                                            @endif
                                            @if($applicant->viewPreference->viewOption10)
                                                <tr><th>Option 10</th><td>{{ $applicant->viewPreference->viewOption10->title }}</td></tr>
                                            @endif
                                        @else
                                            <tr><td colspan="2">Preference data not available.</td></tr>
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
                                            @if($applicant && $applicant->viewEntrance && $applicant->viewEntrance->count())
                                                @foreach($applicant->viewEntrance as $entrance)
                                                    <tr>
                                                        <td>{{ $entrance->examType ?? 'N/A' }}</td>
                                                        <td>{{ $entrance->applicationNo ?? 'N/A' }}</td>
                                                        <td>{{ $entrance->rollNo ?? 'N/A' }}</td>
                                                        <td>{{ $entrance->normalized_score ?? 'N/A' }}</td>
                                                        <td>{{ $entrance->keam_percentile ?? 'N/A' }}</td>
                                                        <td>{{ $entrance->rank ?? 'N/A' }}</td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr><td colspan="6">No entrance exam details available.</td></tr>
                                            @endif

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
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#certificateStatus" aria-expanded="false" aria-controls="certificateStatus">
            Uploaded Certificates
        </button>
    </h2>
    <div id="certificateStatus" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">Uploaded Certificates</h5>
                                        <a href="{{ url('/') }}" class="btn btn-secondary">Edit</a>
                                    </div>
                                    <div class="card-body">
                                        @php
                                            $certificates = $applicant->viewCertificates->filter(function ($certificate) {
                                                return !empty($certificate->certificate) && $certificate->certificate != 0;
                                            });
                                        @endphp

                                        @if($certificates->isEmpty())
                                            <p>No certificates uploaded.</p>
                                        @else
                                            <table class="table table-bordered" id="certificateTable">
                                                <thead>
                                                    <tr>
                                                        <th>Certificate</th>
                                                        <th>Doc</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($certificates as $certificate)
                                                        <tr>
                                                            <td>{{ $certificate->title }}</td>
                                                            <td>
                                                                <a href="{{ asset($certificate->certificate) }}" target="_blank">View Doc</a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
                
    

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

</body>
</html>


    