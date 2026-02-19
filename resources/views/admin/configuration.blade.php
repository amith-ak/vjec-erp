@extends('layouts.admin.app')
@section('content')
<style>
    /* ICON GRID */
#icons-container {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
}

/* CARD SIZE FIX */
.icon-card {
    width: 160px;          /* same width */
    height: 160px;         /* same height */
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

/* FULL CLICKABLE AREA */
.icon-card a {
    width: 100%;
    height: 100%;
    text-decoration: none;
    /* color: inherit; */
}

/* CENTER CONTENT */
.icon-card .card-body {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 10px;
}

/* ICON IMAGE FIX */
.icon-card img {
    max-height: 60px;
    width: auto;
    margin-bottom: 8px;
}

/* TEXT FIX */
.icon-name {
    font-size: 14px;
    text-align: center;
    line-height: 1.2;
    font-weight: bold;
}

/* HOVER EFFECT */
.icon-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
}

.icon-title{
    line-height: 1.3;
    word-break: break-word;
    white-space: normal;
    max-width: 100%;
}


</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">VJEC ERP /</span> Configurations</h4>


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
                    <img src="{{asset('images/employee.PNG')}}" style="height:52px;width:52px;"><br>

                    <p class="icon-name text-capitalize text-truncate mb-0">Employee Type</p>

                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/branches')}}">
                <div class="card-body">
                    <img src="{{asset('images/branches.AVIF')}}" style="height:52px;width:52px;"><br>

                    <!-- <i class="fa-solid fa-graduation-cap" style="color: #0e2e4b;"></i>
                       -->
                    <p class="icon-name text-capitalize text-truncate mb-0">Branch</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/batches')}}">
                <div class="card-body">
                    <img src="{{asset('images/documents.PNG')}}" style="height:52px;width:52px;"><br>


                    <p class="icon-name text-capitalize text-truncate mb-0">Academic Batches</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/admission-categories')}}">
                <div class="card-body">
                    <img src="{{asset('images/documents.PNG')}}" style="height:52px;width:52px;"><br>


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
                    <img src="{{asset('images/department.avif')}}" style="height:52px;width:52px;"><br>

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
                    <img src="{{asset('images/state.JPG')}}" style="height:52px;width:52px;"><br>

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
                    <img src="{{asset('images/employee.PNG')}}" style="height:52px;width:52px;"><br>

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
                    <img src="{{asset('images/role.AVIF')}}" style="height:60px;width:60px;"><br>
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
                    <img src="{{asset('images/shift.JPEG')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Work Sessions</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{ url('admin/global-settings') }}">
                <div class="card-body">
                    <!-- <i class="fa-solid fa-calendar-days" style="color: #009688; font-size: 60px;"></i><br> -->
                    <img src="{{asset('images/gear.avif')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Global Settings</p>
                </div>
            </a>
        </div>

        <!-- Policy Types Card -->
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/policy-types')}}">
                <div class="card-body">
                    <img src="{{asset('images/policy.PNG')}}" style="height:52px;width:52px;"><br>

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
                    <img src="{{asset('images/policy.PNG')}}" style="height:52px;width:52px;"><br>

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
                    <img src="{{asset('images/graduationCap.JPG')}}" style="height:60px;width:60px;"><br>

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
                    <img src="{{asset('images/graduationCap.JPG')}}" style="height:60px;width:60px;"><br>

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
                    <img src="{{asset('images/graduationCap.JPG')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Holidays</p>
                </div>
            </a>
        </div>


        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{ url('admin/job') }}">
                <div class="card-body">
                    <!-- <i class="fa-solid fa-umbrella-beach" style="color: #f44336; font-size: 60px;"></i><br> -->
                    <img src="{{asset('images/graduationCap.JPG')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Job Vacancies</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/scheme')}}">
                <div class="card-body">
                    <img src="{{asset('images/graduationCap.JPG')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Schemes</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/semesters')}}">
                <div class="card-body">
                    <img src="{{asset('images/graduationCap.JPG')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Semesters</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/degree-semesters')}}">
                <div class="card-body">
                    <img src="{{asset('images/graduationCap.JPG')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Degree Semesters</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/batch-branches')}}">
                <div class="card-body">
                    <img src="{{asset('images/graduationCap.JPG')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize text-truncate mb-0">Batch Branches</p>
                </div>
            </a>
        </div>
        <div class="card icon-card cursor-pointer text-center mb-4 mx-2">
            <a href="{{url('admin/batch-branche-semesters')}}">
                <div class="card-body">
                    <img src="{{asset('images/graduationCap.JPG')}}" style="height:60px;width:60px;"><br>
                    <p class="icon-name text-capitalize mb-0">Batch Branch Semesters</p>
                </div>
            </a>
        </div>





    </div>

    <!-- Buttons -->

</div>
@endsection