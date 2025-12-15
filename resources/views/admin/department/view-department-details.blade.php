@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="py-3 mb-4"><span class="text-muted fw-light">VJEC / Department /</span> Profile</h4>

              <!-- Header -->
              <div class="row">
              <div class="col-12">
                <div class="card mb-4">
                    <div class="user-profile-header-banner position-relative">
                    <!-- Banner Image -->
                    <img src="{{ asset('assets/img/banner.JPG') }}" 
                        alt="Banner image" 
                        class="rounded-top" 
                        style=" width: 100%;" />

                    <!-- Overlay Content at the Bottom -->
                    <div class="overlay-content position-absolute bottom-0 start-0 w-100 text-white p-3" 
                        style="background: rgba(0, 0, 0, 0);">
                        <h4 class="mb-0" style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.8);">
                        {{$department->title}}
                        </h4>
                        <p class="mb-0">
                        Established: {{ Carbon\Carbon::parse($department->establishedDate)->format('F j, Y') }}
                        </p>
                    </div>
                    </div>
                    <div class="user-profile-header d-flex flex-column flex-sm-row text-sm-start text-center mb-4">
                    <div class="flex-grow-1 mt-3 mt-sm-5">
                        <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-4 flex-md-row flex-column gap-4">
                        <div class="user-profile-info">
                            <ul class="list-inline mb-0 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-2">
                            <li class="list-inline-item d-flex gap-1">
                                <i class="ti ti-color-swatch"></i><strong>Department Code : {{$department->code}}</strong>
                            </li>
                            <li class="list-inline-item d-flex gap-1">
                            <i class="ti ti-map-pin"></i><strong>Location : {{$department->location}}</strong>
                            </li>
                           
                            </ul>
                        </div>
                       
                        </div>
                    </div>
                    </div>
                </div>
              </div>



              </div>
              <!--/ Header -->

              <!-- Navbar pills -->
              <div class="row">
                <div class="col-md-12">
                  <ul class="nav nav-pills flex-column flex-sm-row mb-4">
                    <li class="nav-item">
                      <a class="nav-link active" href="javascript:void(0);"
                        ><i class="ti-xs ti ti-user-check me-1"></i> Profile</a
                      >
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="{{route('department.employees',$department->id)}}"
                        ><i class="ti-xs ti ti-users me-1"></i> Teams</a
                      >
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="pages-profile-projects.html"
                        ><i class="ti-xs ti ti-layout-grid me-1"></i> Projects</a
                      >
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="pages-profile-connections.html"
                        ><i class="ti-xs ti ti-link me-1"></i> Connections</a
                      >
                    </li>
                  </ul>
                </div>
              </div>
              <!--/ Navbar pills -->

              <!-- User Profile Content -->
              <div class="row">
                <div class="col-xl-4 col-lg-5 col-md-5">
                  <!-- Customer-detail Card -->
                  <div class="card mb-4">
                    <div class="card-body">
                      <div class="customer-avatar-section">
                        <div class="d-flex align-items-center flex-column">
                          <img
                            class="img-fluid rounded my-3"
                            src="{{asset($hod->viewEmployee->image)}}"
                            height="110"
                            width="110"
                            alt="User avatar" />
                          <div class="customer-info text-center">
                            <h4 class="mb-1">{{$hod->viewEmployee->prefix}}{{$hod->viewEmployee->firstName}}{{$hod->viewEmployee->middleName}}{{$hod->viewEmployee->lastName}}</h4>
                            <h5 class="mb-1">Head of the Department</h5>
                            <small>Staff ID {{$hod->viewEmployee->staffId_prefix}}-{{$hod->viewEmployee->staffId}}</small>
                          </div>
                        </div>
                      </div>
                      <!-- <div class="d-flex justify-content-around flex-wrap my-4">
                        <div class="d-flex align-items-center gap-2">
                          <div class="avatar">
                            <div class="avatar-initial rounded bg-label-primary">
                              <i class="ti ti-shopping-cart ti-md"></i>
                            </div>
                          </div>
                          <div class="gap-0 d-flex flex-column">
                            <p class="mb-0 fw-medium">184</p>
                            <small>Orders</small>
                          </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                          <div class="avatar">
                            <div class="avatar-initial rounded bg-label-primary">
                              <i class="ti ti-currency-dollar ti-md"></i>
                            </div>
                          </div>
                          <div class="gap-0 d-flex flex-column">
                            <p class="mb-0 fw-medium">$12,378</p>
                            <small>Spent</small>
                          </div>
                        </div>
                      </div> -->

                      <div class="info-container">
                        <small class="d-block pt-4 border-top fw-normal text-uppercase text-muted my-3">DETAILS</small>
                        <ul class="list-unstyled">
                        <li class="mb-3">   
                          <span class="fw-medium me-2">Qualifications:</span>                        
                            <span>
                                @foreach($hod->viewEmployee->viewQualifications as $qualification)
                                <strong>
                                    {{$qualification->viewQualification->title}} in {{$qualification->stream}}
                                </strong> 
                                @endforeach
                            </span>
                          </li>
                          <li class="mb-3">
                            <span class="fw-medium me-2">Phone:</span>
                            <span>{{$hod->viewEmployee->phone}}</span>
                          </li>
                          <li class="mb-3">
                            <span class="fw-medium me-2">Email:</span>
                            <span>{{$hod->viewEmployee->email}}</span>
                          </li>
                          <li class="mb-3">
                            <span class="fw-medium me-2">Status:</span>
                            <span class="badge bg-label-success">Active</span>
                          </li>
                         

                          
                        </ul>
                        <div class="d-flex justify-content-center">
                          <a
                            href="javascript:;"
                            class="btn btn-primary me-3"
                            data-bs-target="#editUser"
                            data-bs-toggle="modal"
                            >Edit Details</a
                          >
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- /Customer-detail Card -->
                  <!-- Plan Card -->

                  <div class="card mb-4 ">
                    <div class="card-header">
                      <h5>Department Details</h5>
                    </div>
                    <div class="card-body">
                      <table class="table table-bordered">                     
                      <tbody>
                        <tr>
                         
                          <td>Phone :</td>
                         
                          <td>@if($deptDetail) {{$deptDetail->phone}} @else -- @endif</td>
                        </tr>
                        <tr>
                         
                         <td>Address :</td>
                        
                         <td>@if($deptDetail)  {{$deptDetail->address}} @endif</td>
                       </tr>
                      </tbody>
                      </table>
                    </div>
                   
                  </div>

                  <!-- /Plan Card -->
                </div>
                <div class="col-xl-8 col-lg-7 col-md-7">
                    <div class="card h-100">
                        <div class="card-header">
                        <div class="d-flex justify-content-between mb-3">
                            <h3 class="card-title mb-0"> Mission , Vision and Goals</h3>
                            
                        </div>
                        </div>
                        @if($deptDetail)
                        <div class="card-body">
                            <div class="row mb-5">
                                
                                <div class="col-md-6 col-lg-6">
                                  <div class="card text-center mb-3" style="height: 299px;">
                                      <div class="card-body">
                                  
                                      <img src="{{asset('assets/img/vission.png')}}">
                                      <p class="card-text">  {{$deptDetail->vision}}</p>
                                      
                                      </div>
                                  </div>
                                </div>
                                <div class="col-md-6 col-lg-6">
                                  <div class="card text-center mb-3">
                                      <div class="card-body">
                                      <img src="{{asset('assets/img/mission.png')}}">
                                      <p class="card-text">{{$deptDetail->mission}}</p>
                                      
                                      </div>
                                  </div>
                                </div>
                                
                            </div>
                            @if($deptDetail->longGoals)
                            <div class="row mb-5">
                                <div class="col-md-12 col-lg-12">
                                <div class="card text-center mb-3">
                                  <div class="card-header">
                                    Long Term Goals
                                  </div>
                                      <div class="card-body">
                                     
                                      <p class="card-text">{!!$deptDetail->longGoals!!}</p>
                                      
                                      </div>
                                  </div>
                                </div>
                            </div>
                            @endif
                            @if($deptDetail->shortGoals)
                            <div class="row mb-5">
                                <div class="col-md-12 col-lg-12">
                                <div class="card text-center mb-3">
                                  <div class="card-header">
                                    Short Term Goals
                                  </div>
                                      <div class="card-body">
                                     
                                      <p class="card-text">{!!$deptDetail->shortGoals!!}</p>
                                      
                                      </div>
                                  </div>
                                </div>
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
              <!--/ User Profile Content -->
            </div>
@endsection