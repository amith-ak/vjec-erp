@extends('layouts.admin.app')
@section('content')
{{-- <style>
    /* icon grid */
    #icons-container {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
    }

    /* uniform cards */
    .icon-card {
        width: 165px;
        height: 150px;          /* fixed height */
        border-radius: 8px;
        transition: transform 0.4s ease, box-shadow 0.4s ease;  /* slower hover animation */
        cursor: pointer;        /* indicates it's clickable */
    }

    /* center content perfectly */
    .icon-card .card-body {
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 10px;
    }

    /* uniform image */
    .icon-card img {
        width: 52px;
        height: 52px;
        object-fit: contain;
        margin-bottom: 8px;
        transition: transform 0.2s ease;  /* smooth image animation on click */
    }

    /* consistent text */
    .icon-name {
        font-size: 14px;
        font-weight: 500;
        line-height: 1.2;
        min-height: 34px;   /* keeps 1–2 lines equal */
    }

    /* hover effect */
    .icon-card:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 18px rgba(0,0,0,0.12);
    }

    /* click/tap animation */
    .icon-card:active {
        transform: scale(0.95);  /* shrinks slightly when clicked */
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        transition: transform 0.1s ease;  /* quick snap on click */
    }
    
    /* alternative: image bounce effect on click */
    .icon-card:active img {
        transform: scale(1.2);  /* image pops out when card is clicked */
    }
    
    /* another alternative: combined effect */
    .icon-card:active {
        transform: scale(0.98);  /* subtle shrink */
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .icon-card:active img {
        transform: scale(1.1);  /* image grows slightly */
    }
</style> --}}
<style>
    #icons-container {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
    }

    /* SECTION */
    .config-section {
        margin-bottom: 2rem;
    }

    /* TITLE */
    .section-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 12px;
        color: var(--bs-heading-color);
    }

    /* GLASS BOX (theme aware) */
    .glass-box {
        backdrop-filter: blur(12px);
        border-radius: 14px;
        /* padding: 10px; */

        /* background: rgba(var(--bs-body-bg-rgb), 0.6); */
        border: 1px solid rgba(var(--bs-border-color-rgb), 0.4);
    }

    /* GRID */
    .icon-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 24px;
    }

    /* CARD */
    /* .icon-card {
        width: 140px;
        height: 130px;
        border-radius: 12px;

        background: var(--bs-card-bg);
        border: 1px solid var(--bs-border-color);

        transition: all 0.25s ease;
    } */
    .icon-card {
        width: 155px;
        height: 155px;
        /* fixed height */
        border-radius: 8px;
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        /* slower hover animation */
        cursor: pointer;
        /* indicates it's clickable */
        background: var(--bs-card-bg);
        border: 1px solid var(--bs-border-color);
    }

    /* HOVER (Vuexy-style subtle lift) */
    /* .icon-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--bs-box-shadow);
    } */
    .icon-card:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.12);
    }

    /* CLICK */
    .icon-card:active {
        transform: scale(0.97);
    }

    /* BODY */
    .icon-card .card-body {
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    /* IMAGE */
    .icon-card img {
        width: 46px;
        height: 46px;
        margin-bottom: 6px;
    }

    /* TEXT */
    .icon-name {
        font-size: 13px;
        font-weight: 500;
        text-align: center;
        /* color: var(--bs-body-color); */
    }

    .icon-card::before {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;

        background: radial-gradient(circle at var(--x, 50%) var(--y, 40%),
                rgba(var(--bs-primary-rgb), 0.10),
                transparent 60%);

        opacity: 0;
        transition: opacity 0.2s;
    }

    .icon-card:hover::before {
        opacity: 1;
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}" class="d-inline-flex align-items-center">
                        <i class="icon-base ti tabler-smart-home"></i><span>Dashboard</span>
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    Configurations
                </li>
            </ol>
        </nav>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i>Back
        </a>
    </div>



    {{-- Organised cards  --}}
    <div class="mb-4 position-relative">
        <input type="text" id="configSearch" class="form-control pe-5" placeholder="Search">

        <span class="position-absolute"
            style="right: 12px; top: 50%; transform: translateY(-50%); opacity: 0.6; cursor:pointer;">

            <!-- Tabler Search Icon -->
            <svg xmlns="http://www.w3.org/2000/svg"
                width="18" height="18" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>

        </span>
    </div>
    <div id="noResults" class="text-center text-muted mt-4" style="display:none;">
        No settings found
    </div>
    <div class="config-section">
        <div class="section-title">HR & Employee Setup</div>

        <div class="glass-box">
            <div class="icon-grid">

                <div class="card icon-card">
                    <a href="{{url('admin/employment-status')}}">
                        <div class="card-body">
                            <img src="{{asset('images/emplStatus.webp')}}">
                            <p class="icon-name">Employment Status</p>
                        </div>
                    </a>
                </div>

                <div class="card icon-card">
                    <a href="{{url('admin/employeeTypes')}}">
                        <div class="card-body">
                            <img src="{{asset('images/employee.png')}}">
                            <p class="icon-name">Employee Type</p>
                        </div>
                    </a>
                </div>

                <div class="card icon-card">
                    <a href="{{url('admin/employeeTypes')}}">
                        <div class="card-body">
                            <img src="{{asset('images/employee.png')}}">
                            <p class="icon-name">Employee Type</p>
                        </div>
                    </a>
                </div>
                <!-- more cards -->

            </div>
        </div>
    </div>

    <div class="config-section">
        <div class="section-title">Academic</div>

        <div class="glass-box">
            <div class="icon-grid">

                <div class="card icon-card">
                    <a href="{{url('admin/employment-status')}}">
                        <div class="card-body">
                            <img src="{{asset('images/emplStatus.webp')}}">
                            <p class="icon-name">Employment Status</p>
                        </div>
                    </a>
                </div>

                <div class="card icon-card">
                    <a href="{{url('admin/employeeTypes')}}">
                        <div class="card-body">
                            <img src="{{asset('images/employee.png')}}">
                            <p class="icon-name">Employee Type</p>
                        </div>
                    </a>
                </div>

                <!-- more cards -->

            </div>
        </div>
    </div>

    <div class="config-section">
        <div class="section-title">Subject Configurations</div>
        <div class="glass-box">
            <div class="icon-grid">

                <div class="card icon-card">
                    <a href="{{ url('admin/correlations') }}">
                        <div class="card-body">
                            <img src="{{asset('images/correlation-circle.png')}}" style="height:60px;width:60px;"><br>
                            <p class="icon-name"> Correlation Values</p>
                        </div>
                    </a>
                </div>

                <div class="card icon-card">
                    <a href="{{ url('admin/subject-types') }}">
                        <div class="card-body">
                            <img src="{{asset('images/subject.png')}}" style="height:60px;width:60px;"><br>
                            <p class="icon-name">Subject types</p>
                        </div>
                    </a>
                </div>

                <div class="card icon-card">
                    <a href="{{ url('admin/subject-categories') }}">
                        <div class="card-body">
                            <img src="{{asset('images/subject.png')}}" style="height:60px;width:60px;"><br>
                            <p class="icon-name">Subject Categories</p>
                        </div>
                    </a>
                </div>

                <div class="card icon-card">
                    <a href="{{ url('admin/subjects') }}">
                        <div class="card-body">
                            <img src="{{asset('images/subject.png')}}" style="height:60px;width:60px;"><br>
                            <p class="icon-name">Subject Pool</p>
                        </div>
                    </a>
                </div>

                <div class="card icon-card">
                    <a href="{{ url('admin/branch-semester-subjects') }}">
                        <div class="card-body">
                            <img src="{{asset('images/subject.png')}}" style="height:60px;width:60px;"><br>
                            <p class="icon-name">Assign <br> Subject & Staffs</p>
                        </div>
                    </a>
                </div>

                <!-- more cards -->

            </div>
        </div>
    </div>

    {{-- /Organised cards  --}}


    <!-- Icon container -->
    <div class="d-flex flex-wrap" id="icons-container">
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/employment-status')}}">
                <div class="card-body">
                    <!-- <i class="fa-solid fa-briefcase" style="color: #0e2e4b;"></i>                        
                           -->
                    <img src="{{asset('images/emplStatus.webp')}}" style="height:52px;width:52px;"><br>


                    <p class="icon-name text-capitalize text-truncate mb-0">Employment Status</p>

                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/employeeTypes')}}">
                <div class="card-body">
                    <img src="{{asset('images/employee.png')}}" style="height:52px;width:52px;"><br>

                    <p class="icon-name text-capitalize text-truncate mb-0">Employee Type</p>

                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/branches')}}">
                <div class="card-body">
                    <img src="{{asset('images/branch.png')}}" style="height:52px;width:52px;"><br>

                    <!-- <i class="fa-solid fa-graduation-cap" style="color: #0e2e4b;"></i>
                       -->
                    <p class="icon-name text-capitalize text-truncate mb-0">Branch</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/scheme')}}">
                <div class="card-body">
                    <img src="{{asset('images/schemes.png')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Schemes</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/batches')}}">
                <div class="card-body">
                    <img src="{{asset('images/batch.png')}}" style="height:52px;width:52px;"><br>


                    <p class="icon-name text-capitalize text-truncate mb-0">Academic Batches</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/admission-categories')}}">
                <div class="card-body">
                    <img src="{{asset('images/documents.png')}}" style="height:52px;width:52px;"><br>


                    <p class="icon-name text-capitalize text-truncate mb-0">Admission Category</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/designation')}}">
                <div class="card-body">
                    <img src="{{asset('images/designation.avif')}}" style="height:52px;width:52px;"><br>

                    <!-- <i class="fa fa-level-up" aria-hidden="true" style="color: #0e2e4b;"></i> -->

                    <p class="icon-name text-capitalize text-truncate mb-0">Designations</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/department')}}">
                <div class="card-body">
                    <img src="{{asset('images/department.png')}}" style="height:52px;width:52px;"><br>

                    <!-- <i class="fa fa-university" aria-hidden="true" style="color: #0e2e4b;"></i> -->

                    <p class="icon-name text-capitalize text-truncate mb-0">Departments</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/country')}}">
                <div class="card-body">
                    <img src="{{asset('images/country.avif')}}" style="height:52px;width:52px;"><br>

                    <!-- <i class="fa fa-flag" aria-hidden="true" style="color: #0e2e4b;"></i> -->

                    <p class="icon-name text-capitalize text-truncate mb-0">Country</p>
                </div>
            </a>
        </div>

        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/state')}}">
                <div class="card-body">
                    <!-- <i class="fas fa-city" style="color: #0e2e4b;"></i>
                           -->
                    <img src="{{asset('images/state.jpg')}}" style="height:52px;width:52px;"><br>

                    <p class="icon-name text-capitalize text-truncate mb-0">State</p>
                </div>
            </a>

        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/grades')}}">
                <div class="card-body">
                    <img src="{{asset('images/grade.avif')}}" style="height:52px;width:52px;"><br>

                    <!-- <i class="fa-solid fa-scale-balanced" style="color: #0e2e4b;"></i>
                           -->
                    <p class="icon-name text-capitalize text-truncate mb-0">Grades</p>
                </div>
            </a>

        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/payscales')}}">
                <div class="card-body">
                    <img src="{{asset('images/employee.png')}}" style="height:52px;width:52px;"><br>

                    <!-- <i class="fa-solid fa-scale-balanced" style="color: #0e2e4b;"></i>
                           -->
                    <p class="icon-name text-capitalize text-truncate mb-0">Payscales</p>
                </div>
            </a>

        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{ url('admin/roles') }}">
                <div class="card-body">
                    <!-- <i class="fa-solid fa-calendar-days" style="color: #009688; font-size: 60px;"></i><br> -->
                    <img src="{{asset('images/role.avif')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Roles</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{ url('admin/modules') }}">
                <div class="card-body">
                    <!-- <i class="fa-solid fa-calendar-days" style="color: #009688; font-size: 60px;"></i><br> -->
                    <img src="{{asset('images/employee-leavepng.png')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Modules</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{ url('admin/work-sessions') }}">
                <div class="card-body">
                    <!-- <i class="fa-solid fa-calendar-days" style="color: #009688; font-size: 60px;"></i><br> -->
                    <img src="{{asset('images/shift.jpeg')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Work Sessions</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{ url('admin/global-settings') }}">
                <div class="card-body">
                    <!-- <i class="fa-solid fa-calendar-days" style="color: #009688; font-size: 60px;"></i><br> -->
                    <img src="{{asset('images/gear.png')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Global Settings</p>
                </div>
            </a>
        </div>

        <!-- Policy Types Card -->
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/policy-types')}}">
                <div class="card-body">
                    <img src="{{asset('images/policy.png')}}" style="height:52px;width:52px;"><br>

                    <!-- <i class="fa-solid fa-file-contract" style="color: #0e2e4b;"></i>
                            -->
                    <p class="icon-name text-capitalize text-truncate mb-0">Policy Types</p>
                </div>
            </a>
        </div>

        <!-- Policies Card -->
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/policies')}}">
                <div class="card-body">
                    <!-- <i class="fa-solid fa-book-open" style="color: #0e2e4b;"></i>
                           -->
                    <img src="{{asset('images/policy.png')}}" style="height:52px;width:52px;"><br>

                    <p class="icon-name text-capitalize text-truncate mb-0">Policies</p>
                </div>
            </a>
        </div>
        <!----- qualifications------>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/qualifications')}}">
                <div class="card-body">
                    <!-- <i class="fa-solid fa-book-open" style="color: #0e2e4b;"></i>
                           -->
                    <img src="{{asset('images/qualification.png')}}" style="height:60px;width:60px;"><br>

                    <p class="icon-name text-capitalize text-truncate mb-0">Qualifications</p>
                </div>
            </a>
        </div>
        <!----- degrees------>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/degree')}}">
                <div class="card-body">
                    <!-- <i class="fa-solid fa-book-open" style="color: #0e2e4b;"></i>
                           -->
                    <img src="{{asset('images/degree.png')}}" style="height:60px;width:60px;"><br>

                    <p class="icon-name text-capitalize text-truncate mb-0">Degrees</p>
                </div>
            </a>
        </div>

        <!-- Leave Types -->
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{ url('admin/leave-types') }}">
                <div class="card-body">
                    <!-- <i class="fa-solid fa-calendar-days" style="color: #009688; font-size: 60px;"></i><br> -->
                    <img src="{{asset('images/employee-leavepng.png')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Leave Type</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{ url('admin/leave-set-title') }}">
                <div class="card-body">
                    <!-- <i class="fa-solid fa-calendar-days" style="color: #009688; font-size: 60px;"></i><br> -->
                    <img src="{{asset('images/employee-leavepng.png')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Leave Sets</p>
                </div>
            </a>
        </div>


        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{ url('admin/leave-approvers') }}">
                <div class="card-body">
                    <img src="{{asset('images/employee-leavepng.png')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Leave Approvers</p>

                </div>
            </a>
        </div>

        <!-- Holidays -->
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{ url('admin/holiday') }}">
                <div class="card-body">
                    <!-- <i class="fa-solid fa-umbrella-beach" style="color: #f44336; font-size: 60px;"></i><br> -->
                    <img src="{{asset('images/graduationCap.jpg')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Holidays</p>
                </div>
            </a>
        </div>


        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{ url('admin/job') }}">
                <div class="card-body">
                    <!-- <i class="fa-solid fa-umbrella-beach" style="color: #f44336; font-size: 60px;"></i><br> -->
                    <img src="{{asset('images/graduationCap.jpg')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Job Vacancies</p>
                </div>
            </a>
        </div>
        <!-- <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/scheme')}}">
                <div class="card-body">
                    <img src="{{asset('images/graduationCap.jpg')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Schemes</p>
                </div>
            </a>
        </div> -->
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/semesters')}}">
                <div class="card-body">
                    <img src="{{asset('images/semester.png')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Semesters</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/degree-semesters')}}">
                <div class="card-body">
                    <img src="{{asset('images/degree-sem.png')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Degree Semester <br> Mapping</p>
                </div>
            </a>
        </div>

        <!-- <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/phDSpecialization')}}">
                <div class="card-body">
                    <img src="{{asset('images/graduationCap.jpg')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">PhD Specializations</p>
                </div>
            </a>
        </div> -->
        <!-- <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/batch-branches')}}">
                <div class="card-body">
                    <img src="{{asset('images/graduationCap.jpg')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Batch Branches</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/batch-branch-semesters')}}">
                <div class="card-body">
                    <img src="{{asset('images/graduationCap.jpg')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize mb-0">Batch Branch Semesters</p>
                </div>
            </a>
        </div> -->
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{ url('admin/subject-types') }}">
                <div class="card-body">
                    {{-- <i class="fa-solid fa-calendar-days" style="color: #009688; font-size: 60px;"></i><br> --}}
                    <img src="{{asset('images/subject.png')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Subject types</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{ url('admin/subject-categories') }}">
                <div class="card-body">
                    <!-- <i class="fa-solid fa-calendar-days" style="color: #009688; font-size: 60px;"></i><br> -->
                    <img src="{{asset('images/subject.png')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Subject Categories</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{ url('admin/subjects') }}">
                <div class="card-body">
                    <!-- <i class="fa-solid fa-calendar-days" style="color: #009688; font-size: 60px;"></i><br> -->
                    <img src="{{asset('images/subject.png')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Subject Pool</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{ url('admin/branch-semester-subjects') }}">
                <div class="card-body">
                    <!-- <i class="fa-solid fa-calendar-days" style="color: #009688; font-size: 60px;"></i><br> -->
                    <img src="{{asset('images/subject.png')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Assign <br> Subject & Staffs</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{ url('admin/bloom-levels') }}">
                <div class="card-body">
                    <!-- <i class="fa-solid fa-calendar-days" style="color: #009688; font-size: 60px;"></i><br> -->
                    <img src="{{asset('images/bloom.png')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0"> Bloom's Taxonomy</p>
                </div>
            </a>
        </div>

    </div>

    <!-- Buttons -->

</div>  
@endsection

@section('custom-scripts')

<script>
// $('#configSearch').on('keyup', function() {
//     let value = $(this).val().toLowerCase();
//     let visible = 0;

//     $('.icon-card').each(function() {
//         let text = $(this).text().toLowerCase();
//         let match = text.includes(value);
//         $(this).toggle(match);
//         if (match) visible++;
//     });

//     $('#noResults').toggle(visible === 0);
// });
$('#configSearch').on('keyup', function() {
    let value = $(this).val().toLowerCase();
    let totalVisible = 0;

    $('.config-section').each(function() {
        let sectionVisible = 0;

        $(this).find('.icon-card').each(function() {
            let text = $(this).text().toLowerCase();
            let match = text.includes(value);
            $(this).toggle(match);

            if (match) sectionVisible++;
        });

        // 🔥 hide whole section if no cards visible
        $(this).toggle(sectionVisible > 0);

        totalVisible += sectionVisible;
    });

    $('#noResults').toggle(totalVisible === 0);
});
</script>

@endsection