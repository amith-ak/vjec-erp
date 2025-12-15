@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="py-3 mb-4"><span class="text-muted fw-light">VJEC /</span> Settings</h4>

              <div class="row g-4">
                <!-- Navigation -->
                <div class="col-12 col-lg-4">
                  <div class="d-flex justify-content-between flex-column mb-3 mb-md-0">
                    <ul class="nav nav-align-left nav-pills flex-column">
                      <li class="nav-item mb-1">
                        <a class="nav-link py-2 active" href="javascript:void(0);">
                          <i class="ti ti-building-store me-2"></i>
                          <span class="align-middle">Configurations</span>
                        </a>
                      </li>
                      <li class="nav-item mb-1">
                        <a class="nav-link py-2" href="app-ecommerce-settings-payments.html">
                          <i class="ti ti-credit-card me-2"></i>
                          <span class="align-middle">Vision & Mission</span>
                        </a>
                      </li>
                      <li class="nav-item mb-1">
                        <a class="nav-link py-2" href="app-ecommerce-settings-checkout.html">
                          <i class="ti ti-shopping-cart me-2"></i>
                          <span class="align-middle">Contact Details</span>
                        </a>
                      </li>
                      <li class="nav-item mb-1">
                        <a class="nav-link py-2" href="{{route('device.info')}}">
                          <i class="ti ti-discount-2 me-2"></i>
                          <span class="align-middle">Device Information</span>
                        </a>
                      </li>
                      <li class="nav-item mb-1">
                        <a class="nav-link py-2" href="app-ecommerce-settings-locations.html">
                          <i class="ti ti-map-pin me-2"></i>
                          <span class="align-middle">Settings-5</span>
                        </a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link py-2" href="app-ecommerce-settings-notifications.html">
                          <i class="ti ti-bell-ringing me-2"></i>
                          <span class="align-middle">Settings-6</span>
                        </a>
                      </li>
                    </ul>
                  </div>
                </div>
                <!-- /Navigation -->

                <!-- Options -->
                <div class="col-12 col-lg-8 pt-4 pt-lg-0">
                  <div class="tab-content p-0">
                    <!-- Store Details Tab -->
                    <div class="tab-pane fade show active" id="store_details" role="tabpanel">
                      <div class="card mb-4">
                        <div class="card-header">
                          <h5 class="card-title m-0">Principal</h5>
                          <a href="{{route('principal.assign')}}" class="btn btn-primary" style="float:right;">Assign</a>
                        </div>
                        <div class="card-body">
                        <style>
                                .profile-img {
                                width: 150px;
                                height: 150px;
                                border-radius: 50%;
                                }
                                .about-info {
                                font-size: 1.2rem;
                                }
                                .counter {
                                padding: 20px;
                                background-color: #f8f9fa;
                                border-radius: 10px;
                                text-align: center;
                                }
                                .counter h2 {
                                font-size: 2rem;
                                margin: 0;
                                }
                                .counter span {
                                display: block;
                                margin-top: 5px;
                                font-size: 1rem;
                                color: #6c757d;
                                }
                            </style>
                          <div class="row mb-3 g-3">
                           <div class="card p-4">
                                <div class="row ">
                                    <!-- Profile Picture and About Heading on the Same Line -->
                                    <div class="col-md-4 text-center">
                                        <img src="{{asset($principal->viewEmployee->image)}}" alt="Profile Picture" class="profile-img img-fluid rounded-circle">
                                        <h4>
                                        {{$principal->viewEmployee->prefix}} {{$principal->viewEmployee->firstName}} {{$principal->viewEmployee->middleName}} {{$principal->viewEmployee->lastName}}
                                        </h4>
                                        <h5>
                                        @foreach($principal->viewEmployee->viewQualifications as $qualification)
                                        <strong>
                                            {{$qualification->viewQualification->title}} in {{$qualification->stream}}
                                        </strong> 
                                        @endforeach
                                        </h5>
                                    </div>

                                    <!-- About Me Heading and Details -->
                                    <div class="col-md-8">
                                        <div class="d-flex align-items-center">
                                            <h2 class="me-3">About</h2>
                                            <!-- Here you can add any additional elements on the same line -->
                                        </div>

                                        <!-- Description about the principal -->
                                        <p class="about-info mt-3">
                                            Dr.Jerrin Yomas has obtained his B.E. (Civil Engineering) from REC (Tiruchirapalli) and M.Tech 
                                            (Environmental Engineering) from College of Engineering (Trivandrum), Subsequently he has earned his 
                                            doctorate in Civil Engineering from College of Engineering, Guindy (Anna University, Chennai). Dr. 
                                            Benny Joseph has a total of 31 years of experience in teaching, academic leadership and research. He has 
                                            got 4 text books and 25 papers to his credit.
                                        </p>

                                        <!-- About Me Table -->
                                        <table class="table table-sm table-striped table-hover">
                                            <tbody>
                                                <tr>
                                                    <td><strong>Phone :</strong></td>
                                                    <td>{{$principal->viewEmployee->phone}}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Email :</strong></td>
                                                    <td>{{$principal->viewEmployee->email}}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Address :</strong></td>
                                                    <td>{{$principal->viewEmployee->address}}</td>
                                                </tr>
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
                <!-- /Options-->
              </div>
            </div>
@endsection