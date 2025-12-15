@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
<h4 class="py-3 mb-4"><span class="text-muted fw-light">VJEC /</span> {{$employee->prefix}} {{$employee->firstName}}@if($employee->middleName)&nbsp;{{$employee->middleName}} @endif @if($employee->lastName)&nbsp;{{$employee->lastName}} @endif / Configure</h4>
  
              <div class="row">
                <!-- User Sidebar -->
                <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
                  <!-- User Card -->
                  <div class="card mb-4">
                    <div class="card-body">
                      <div class="user-avatar-section">
                        <div class="d-flex align-items-center flex-column">
                          <img
                            class="img-fluid rounded mb-3 pt-1 mt-4"
                            src="{{asset($employee->image)}}"
                            height="100"
                            width="100"
                            alt="User avatar" />
                          <div class="user-info text-center">
                            <h4 class="mb-2">{{$employee->prefix}}{{$employee->firstName}}@if($employee->middleName)&nbsp;{{$employee->middleName}} @endif @if($employee->lastName)&nbsp;{{$employee->lastName}} @endif</h4>
                            <span class="badge bg-label-danger mt-1">@if($employee->viewDesignation) {{$employee->viewDesignation->title}} @endif</span>
                          </div>
                        </div>
                      </div>
                      <!-- <div class="d-flex justify-content-around flex-wrap mt-3 pt-3 pb-4 border-bottom">
                       -->
                      <!-- <div class="d-flex align-items-start me-4 mt-3 gap-2">
                          <span class="badge bg-label-primary p-2 rounded"><i class="ti ti-checkbox ti-sm"></i></span>
                          <div>
                            <p class="mb-0 fw-medium">1.23k</p>
                            <small>Tasks Done</small>
                          </div>
                        </div> -->
                        <!-- <div class="d-flex align-items-start mt-3 gap-2">
                          <span class="badge bg-label-primary p-2 rounded"><i class="ti ti-briefcase ti-sm"></i></span>
                          <div>
                            <p class="mb-0 fw-medium">568</p>
                            <small>Projects Done</small>
                          </div>
                        </div> -->
                      <!-- </div> -->
                      <div class="info-container">
                        <div class="col-md-12">
                            <table class="table table-striped">
                            
                                <tbody>
                                <tr>
                                        <td>
                                            <h6>Staff Id :</h6>
                                        </td>
                                        <td>
                                            {{$employee->staffId_prefix}}-{{$employee->staffId}}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h6>Department :</h6>
                                        </td>
                                        <td>
                                           @if($employee->viewDepartment) {{$employee->viewDepartment->title}} @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h6>Phone :</h6>
                                        </td>
                                        <td>
                                            {{$employee->phone}}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h6>Email :</h6>
                                        </td>
                                        <td>
                                            {{$employee->email}}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h6>Joined Date :</h6>
                                        </td>
                                        <td>
                                            {{Carbon\Carbon::parse($employee->joinedDate)->toFormattedDateString()}}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h6>Employee type :</h6>
                                        </td>
                                        <td>
                                          @if($employee->viewemployeeType)
                                            {{$employee->viewemployeeType->title}}
                                          @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <h6>Employment Status :</h6>
                                        </td>
                                        <td>
                                            {{$employee->viewEmploymentStatus->title}}
                                        </td>
                                    </tr>
                                
                                </tbody>
                            </table>
                        </div>
                        <!-- <ul class="list-unstyled">
                          <li class="mb-2">
                            <span class="fw-medium me-1">Username:</span>
                            <span>violet.dev</span>
                          </li>
                          <li class="mb-2 pt-1">
                            <span class="fw-medium me-1">Email:</span>
                            <span>vafgot@vultukir.org</span>
                          </li>
                          <li class="mb-2 pt-1">
                            <span class="fw-medium me-1">Status:</span>
                            <span class="badge bg-label-success">Active</span>
                          </li>
                          <li class="mb-2 pt-1">
                            <span class="fw-medium me-1">Role:</span>
                            <span>Author</span>
                          </li>
                          <li class="mb-2 pt-1">
                            <span class="fw-medium me-1">Tax id:</span>
                            <span>Tax-8965</span>
                          </li>
                          <li class="mb-2 pt-1">
                            <span class="fw-medium me-1">Contact:</span>
                            <span>(123) 456-7890</span>
                          </li>
                          <li class="mb-2 pt-1">
                            <span class="fw-medium me-1">Languages:</span>
                            <span>French</span>
                          </li>
                          <li class="pt-1">
                            <span class="fw-medium me-1">Country:</span>
                            <span>England</span>
                          </li>
                        </ul> -->
                        <br>
                        <div class="d-flex justify-content-center">
                          <a  href="javascript:;" class="btn btn-primary me-3" data-bs-target="#editUser" data-bs-toggle="modal" >Edit</a>
                          <a href="javascript:;" class="btn btn-label-danger suspend-user">Suspended</a>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- /User Card -->
                  <!-- Plan Card -->
                  <!-- <div class="card mb-4">
                    <div class="card-body">
                      <div class="d-flex justify-content-between align-items-start">
                        <span class="badge bg-label-primary">Standard</span>
                        <div class="d-flex justify-content-center">
                          <sup class="h6 pricing-currency mt-3 mb-0 me-1 text-primary fw-normal">$</sup>
                          <h1 class="mb-0 text-primary">99</h1>
                          <sub class="h6 pricing-duration mt-auto mb-2 text-muted fw-normal">/month</sub>
                        </div>
                      </div>
                      <ul class="ps-3 g-2 my-3">
                        <li class="mb-2">10 Users</li>
                        <li class="mb-2">Up to 10 GB storage</li>
                        <li>Basic Support</li>
                      </ul>
                      <div class="d-flex justify-content-between align-items-center mb-1 fw-medium text-heading">
                        <span>Days</span>
                        <span>65% Completed</span>
                      </div>
                      <div class="progress mb-1" style="height: 8px">
                        <div
                          class="progress-bar"
                          role="progressbar"
                          style="width: 65%"
                          aria-valuenow="65"
                          aria-valuemin="0"
                          aria-valuemax="100"></div>
                      </div>
                      <span>4 days remaining</span>
                      <div class="d-grid w-100 mt-4">
                        <button class="btn btn-primary" data-bs-target="#upgradePlanModal" data-bs-toggle="modal">
                          Upgrade Plan
                        </button>
                      </div>
                    </div>
                  </div> -->
                  <!-- /Plan Card -->
                </div>
                <!--/ User Sidebar -->

                <!-- User Content -->
                <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
              
                  <div class="nav-align-top mb-4">
                    <ul class="nav nav-pills mb-3" role="tablist">
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link active"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-pills-top-leave"
                          aria-controls="navs-pills-top-leave"
                          aria-selected="true">
                          Leave Status
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-pills-top-profile"
                          aria-controls="navs-pills-top-profile"
                          aria-selected="false">
                          Biometric Status
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-pills-top-bank"
                          aria-controls="navs-pills-top-bank"
                          aria-selected="false">
                          Bank Details
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-pills-top-role"
                          aria-controls="navs-pills-top-role"
                          aria-selected="false">
                          Roles
                        </button>
                      </li>
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#navs-pills-top-appointments"
                          aria-controls="navs-pills-top-appointments"
                          aria-selected="false">
                          Appointments
                        </button>
                      </li>
                    </ul>
                    <div class="tab-content">
                      <div class="tab-pane fade show active" id="navs-pills-top-leave" role="tabpanel">
                        <div class="col-md-12">
                          <div class="card">
                              <div class="card-header">
                                  <div class="row">
                                      <div class="col-md-6">
                                          <h6>
                                          
                                              Leave Set :@if($empLeaveset) <span class="badge bg-label-info">{{$empLeaveset->viewTitle->title}}</span>  @else <h6>
                                              Not Assigned
                                              </h6> @endif
                                          </h6> 
                                      </div>
                                      <div class="col-md-6" >
                                      <button
                                          type="button"
                                          class="btn btn-primary"
                                          data-bs-toggle="modal"
                                          data-bs-target="#getLeaveSet" style="float:right;">
                                      @if(App\Models\EmployeeLeaveSet::where('employee_id',$employee->id)->exists()) Change Leave Set @else  Assign Leave Set @endif
                                          </button>
                                      </div>
                                  </div>
                              
                              </div>
                              <div class="card-body">
                                  <div class="col-md-12">
                                      <table class="table table-striped">
                                      
                                          <thead>
                                              <tr>
                                                  <th>#</th>
                                                  <th>Title</th>
                                                  <th>Count</th>                                                   
                                              
                                              </tr>
                                          </thead>
                                      
                                          <tbody>
                                          @if(App\Models\EmployeeLeaveSet::where('employee_id',$employee->id)->exists())
                                              @foreach($leaveSets as $leaveset)
                                              <tr>
                                                  <td>{{$loop->index +1 }} </td>
                                                  <td>
                                                  {{$leaveset->viewCategory->title}}
                                                  </td>
                                                  <td>
                                                      {{$leaveset->count}}
                                                  </td>
                                              
                                              </tr>
                                              @endforeach
                                          @endif
                                          
                                          
                                          </tbody>
                                      </table>
                                  </div>
                              </div>
                              <div class="modal fade" id="getLeaveSet" tabindex="-1" aria-hidden="true">
                                  <div class="modal-dialog" role="document">
                                      <div class="modal-content">
                                      <div class="modal-header">
                                          <h5 class="modal-title" id="exampleModalLabel1">Assign Leave Set </h5>
                                          <button
                                          type="button"
                                          class="btn-close"
                                          data-bs-dismiss="modal"
                                          aria-label="Close"></button>
                                      </div>
                                      <form id="leaveSetForm" name="leaveSetForm" class="form-horizontal" method="post" action="{{route('employee-leaveset.store',$employee->id)}}">
                                          {{csrf_field()}}
                                              @if ($errors->any())
                                                  <div class="alert alert-warning" role="alert">
                                                      <ul>
                                                          @foreach ($errors->all() as $error)
                                                              <li>{{ $error }}</li>
                                                          @endforeach
                                                      </ul>
                                                  </div>
                                              @endif
                                          <div class="modal-body">
                                      
                                              <div class="row">
                                                  <div class="col mb-3">
                                                      <label for="leaveSet" class="form-label">leaveSet</label>
                                                      <select name="leaveSet_id" id="leaveSet" class="form-control"  >
                                                          @foreach ($leaveSetTitles as $leaveSetTitle)
                                                              <option value="{{ $leaveSetTitle->id }}" {{ old('leaveSet_id') == $leaveSetTitle->id ? 'selected' : '' }}>
                                                                  {{ $leaveSetTitle->title }}
                                                              </option>
                                                          @endforeach
                                                      </select>
                                                  </div>
                                              </div>

                                          
                                          </div>
                                          <div class="modal-footer">
                                              <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                                              Close
                                              </button>
                                              <button type="submit" class="btn btn-primary">Save changes</button>
                                          </div>
                                      </form>
                                      </div>
                                  </div>
                              </div>
                          
                          </div>
                          <div class="card">
                            <div class="card-header">
                              <div class="row">
                                <div class="col-md-6">
                                   <h5><strong>
                                   Leave Approvers
                                   </strong></h5>
                                </div>                               
                              </div> 
                            </div>
                            <form method="post" action="{{url('admin/leave-approvers/assign/'.$employee->id)}}" enctype="multipart/form-data">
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
                              <div class="card-body">
                              
                                  <div class="row">
                                   
                                    <div class="col-sm-6 mb-3 form-group">
                                        <label for="approver1" class="form-label">Approver#1<span class="text-danger">*</span></label>
                                          <select name="approver1" id="approver1" class="form-control"  >
                                                  <option value="0" {{old('approver1') == "Select" ? 'selected' : '' }}>
                                                      Select One
                                                  </option>
                                                  @foreach($approvers as $approver)
                                                  <?php
                                                  $emp1 = App\Models\Employee::find($approver->employee_id);
                                                  ?>
                                                  @if($emp1->id  != $employee->id)
                                                    <option value="{{$emp1->id}}" {{old('approver2') == $approver->employee_id ? 'selected' : '' }}>
                                                    {{$emp1->prefix}}{{$emp1->firstName}} {{$emp1->middleName}} {{$emp1->lastName}}
                                                    </option>
                                                  @endif
                                                  @endforeach
                                                 
                                            
                                          </select> 
                                    </div>
                                    <div class="col-sm-6 mb-3 form-group">
                                      <label for="qualification_id" class="form-label">Approver#2<span class="text-danger"></span></label>
                                      <select name="approver2" id="approver2" class="form-control"  >
                                                <option value="0" {{old('approver2') == "Select" ? 'selected' : '' }}>
                                                    Select One
                                                </option>
                                                @foreach($approvers as $approver)
                                                  <?php
                                                  $emp2 = App\Models\Employee::find($approver->employee_id);
                                                  ?>
                                                  @if($emp2->id  != $employee->id)
                                                    <option value="{{$emp2->id}}" {{old('approver2') == $approver->employee_id ? 'selected' : '' }}>
                                                    {{$emp2->prefix}} {{$emp2->firstName}} {{$emp2->middleName}} {{$emp2->lastName}}
                                                    </option>
                                                  @endif
                                                @endforeach
                                          
                                        </select> 
                                    </div>
                                    <div class="col-sm-6 mb-3 form-group">
                                      <label for="approver3" class="form-label">Approver#3<span class="text-danger"></span></label>
                                        <select name="approver3" id="approver3" class="form-control"  >
                                              <option value="0" {{old('approver3') == "Select" ? 'selected' : '' }}>
                                                    Select One
                                                </option>
                                                @foreach($approvers as $approver)
                                                <?php
                                                  $emp3 = App\Models\Employee::find($approver->employee_id);
                                                  ?>
                                                  @if($emp3->id != $employee->id)
                                                    <option value="{{$emp3->id}}" {{old('approver3') == $approver->employee_id ? 'selected' : '' }}>
                                                    {{$emp3->prefix}}  {{$emp3->firstName}} {{$emp3->middleName}} {{$emp3->lastName}}
                                                    </option>
                                                  @endif
                                                  @endforeach
                                          
                                        </select>
                                    </div>
                                   


                                   

                                  </div>
                              
                              
                                
                              </div>
                              <div class="card-footer">
                                <div class="row">
                                  <div class="col-md-4">

                                  </div>
                                  <div class="col-md-4" style="padding-left: 57px;">
                                    <button type="submit" class="btn btn-success" >Assign</button>
                               
                                  </div>
                                  <div class="col-md-4">

                                  </div>
                                </div>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                      <div class="tab-pane fade" id="navs-pills-top-profile" role="tabpanel">
                        <p>
                          Donut dragée jelly pie halvah. Danish gingerbread bonbon cookie wafer candy oat cake ice
                          cream. Gummies halvah tootsie roll muffin biscuit icing dessert gingerbread. Pastry ice cream
                          cheesecake fruitcake.
                        </p>
                        <p class="mb-0">
                          Jelly-o jelly beans icing pastry cake cake lemon drops. Muffin muffin pie tiramisu halvah
                          cotton candy liquorice caramels.
                        </p>
                      </div>
                      <div class="tab-pane fade" id="navs-pills-top-bank" role="tabpanel">
                         <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6>Bank Details                                              
                                                
                                            </h6> 
                                        </div>
                                        <div class="col-md-6" >
                                            <a href="{{url('admin/employee/bankDetails/add/'.$employee->id)}}" class="btn btn-primary"  style="float:right;">
                                                  @if(App\Models\EmployeeBank::where('employee_id',$employee->id)->exists()) Change Bank Details @else  Add Bank Details @endif
                                            </a>
                                        </div>
                                    </div>
                                   
                                </div>
                                <div class="card-body">
                                    <div class="col-md-12">
                                        <table class="table table-striped">                                          
                                            <tbody>
                                            @if(App\Models\EmployeeBank::where('employee_id',$employee->id)->exists())
                                              <tr>
                                                <td>Bank Name: </td>
                                                <td>
                                                  @if($empBank != null)
                                                  {{$empBank->bankName}}
                                                  @else
                                                  --
                                                  @endif
                                                </td>
                                              </tr>
                                              <tr>
                                                <td>Branch: </td>
                                                <td>
                                                @if($empBank != null)
                                                  {{$empBank->branch}}
                                                  @else
                                                  --
                                                  @endif

                                                </td>
                                              </tr>
                                              <tr>
                                                <td>Account Number: </td>
                                                <td>
                                                @if($empBank != null)
                                                  {{$empBank->accountNo}}
                                                  @else
                                                  --
                                                  @endif
                                                </td>
                                              </tr>
                                              <tr>
                                                <td>Aadhar Number: </td>
                                                <td>
                                                @if($empBank != null)
                                                  {{$empBank->aadharNo}}
                                                  <a href="{{asset($empBank->aadharCard)}}"target="_blank" style="float:right;"><i class="fa fa-eye"></i></a>
                                                  @else
                                                  --
                                                  @endif 
                                                </td>
                                              </tr>
                                              <tr>
                                                <td>Pan Number: </td>
                                                <td>
                                                @if($empBank != null)
                                                  {{$empBank->panNo}}
                                                  <a href="{{asset($empBank->panCard)}}" target="_blank" style="float:right;"><i class="fa fa-eye"></i></a>
                                                  @else
                                                  --
                                                  @endif 
                                                </td>
                                              </tr>
                                               
                                            @endif
                                            
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="modal fade" id="getLeaveSet" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel1">Assign Leave Set </h5>
                                            <button
                                            type="button"
                                            class="btn-close"
                                            data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                        </div>
                                        <form id="leaveSetForm" name="leaveSetForm" class="form-horizontal" method="post" action="{{route('employee-leaveset.store',$employee->id)}}">
                                            {{csrf_field()}}
                                                @if ($errors->any())
                                                    <div class="alert alert-warning" role="alert">
                                                        <ul>
                                                            @foreach ($errors->all() as $error)
                                                                <li>{{ $error }}</li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @endif
                                            <div class="modal-body">
                                        
                                                <div class="row">
                                                    <div class="col mb-3">
                                                        <label for="leaveSet" class="form-label">leaveSet</label>
                                                        <select name="leaveSet_id" id="leaveSet" class="form-control select2 js-example-basic-single ">                                                         
                                                                <option value="0">Select one</option>
                                                            @foreach ($leaveSetTitles as $leaveSetTitle)
                                                                <option value="{{ $leaveSetTitle->id }}" {{ old('leaveSet_id') == $leaveSetTitle->id ? 'selected' : '' }}>
                                                                    {{ $leaveSetTitle->title }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                            
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                                                Close
                                                </button>
                                                <button type="submit" class="btn btn-primary">Save changes</button>
                                            </div>
                                        </form>
                                        </div>
                                    </div>
                                </div>
                               
                            </div>
                         </div>
                      </div>
                      <div class="tab-pane fade" id="navs-pills-top-role" role="tabpanel">
                         <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6>Roles Details                                              
                                                
                                            </h6> 
                                        </div>
                                        <div class="col-md-6" style="float: right;" >
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                          data-bs-target="#roleModal">
                                          Assign Roles
                                        </button>
                                     
                                           
                                        </div>
                                    </div>
                                   
                                </div>
                                <div class="card-body">
                                    <div class="col-md-12">                                  
                                      <div class="accordion accordion-flush" id="accordionFlushExample">
                                        @foreach($employee->viewRoles as $index=>$empRole)
                                      
                                        <div class="accordion-item">
                                          <h2 class="accordion-header" id="flush-headingOne">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#role{{$index}}" aria-expanded="false" aria-controls="flush-collapseOne">{{$empRole->viewRole->title}}</button>
                                          </h2>
                                          <div id="role{{$index}}" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                                            <div class="accordion-body">
                                              <div class="col-md-12">
                                                <div class="table-responsive">
                                                  <table class="table table-flush-spacing">
                                                      <thead>
                                                        <th>#</th>
                                                        <th>
                                                          Module
                                                        </th>
                                                        <th>
                                                          Read
                                                        </th>
                                                        <th>
                                                          Write
                                                        </th>
                                                        <th>
                                                          Update
                                                        </th>
                                                      </thead>
                                                        <tbody>
                                                          @foreach($empRole->viewRole->rolePermissions as $permission)
                                                            <tr>
                                                            <td>{{$loop->index +1 }} </td>
                                                              <td>
                                                              
                                                                  {{$permission->viewModule->title}}
                                                              </td>
                                                              <td>
                                                                  @if($permission->read == 1)
                                                                    <!-- <img src=""><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check" viewBox="0 0 16 16">
                                                                    <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425z"/>
                                                                    </svg> -->
                                                                    <img src="{{asset('assets/img/tick.png')}}" style="width:20px;height:20px;">
                                                                @else
                                                                <img src="{{asset('assets/img/cross.png')}}" style="width:20px;height:20px;">
                                                                @endif
                                                              </td>
                                                              <td>
                                                                @if($permission->write == 1)
                                                                    <!-- <img src=""><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check" viewBox="0 0 16 16">
                                                                    <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425z"/>
                                                                    </svg> -->
                                                                    <img src="{{asset('assets/img/tick.png')}}" style="width:20px;height:20px;">
                                                                @else
                                                                <img src="{{asset('assets/img/cross.png')}}" style="width:20px;height:20px;">
                                                                @endif

                                                              </td>
                                                              <td>
                                                                  @if($permission->edit == 1)
                                                                    <!-- <img src=""><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check" viewBox="0 0 16 16">
                                                                    <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425z"/>
                                                                    </svg> -->
                                                                    <img src="{{asset('assets/img/tick.png')}}" style="width:20px;height:20px;">
                                                                @else
                                                                <img src="{{asset('assets/img/cross.png')}}" style="width:20px;height:20px;">
                                                                @endif
                                                              </td>
                                                            </tr>
                                                            @endforeach
                                                        
                                                        </tbody>
                                                  </table>
                                                </div>
                                              </div>
                                            </div>
                                          </div>
                                        </div>
                                        @endforeach
                                      
                                      </div>
                                    </div> 
                                </div>
                            
                               
                            </div>
                         </div>
                      </div>
                      <div class="tab-pane fade" id="navs-pills-top-appointments" role="tabpanel">
                        <div class="row">
                          <div class="col-md-12">
                            <div class="card">
                              <div class="card-header">
                                <div class="row">
                                  <div class="col-md-6">
                                     <h5>Appointments</h5>  
                                  </div>
                                  <div class="col-md-6">
                                     <a href="{{url('admin/employeeAppointment/new/'.$employee->id)}}"  style="float:right;"><i class="fa fa-plus"></i></a>
                                   
                                  </div>
                                </div>
                               
                              </div>
                              <div class="card-body">
                              <div class="table-responsive">
                                <table class="table table-bordered">
                                  <thead>
                                    <th>#</th>
                                    <th>
                                      Department
                                    </th>
                                    <th>
                                      Designation
                                    </th>
                                    <th>
                                      From Date
                                    </th>
                                    <th>
                                      To Date
                                    </th>
                                    <th>
                                      Status
                                    </th>
                                    <th>
                                      Action
                                    </th>
                                  </thead>
                                  <tbody>
                                    @foreach($employee->allAppointments as $key=>$appointment)
                                    <tr>
                                      <td>
                                        {{$key+1}}
                                      </td>
                                      <td>
                                        {{$appointment->viewDepartment->title}}

                                      </td>
                                      <td>
                                        {{$appointment->viewDesignation->title}}
                                      </td>
                                      <td>
                                        {{$appointment->fromDate}}
                                      </td>
                                      <td>
                                        @if($appointment->status != "ongoing")
                                        {{$appointment->toDate}}
                                        @else
                                        --
                                        @endif
                                      </td>
                                      <td>
                                      @if($appointment->status == "ongoing")
                                      <span class="btn btn-success">Ongoing</span>
                                      @endif
                                      @if($appointment->status == "onleave")
                                      <span class="btn btn-warning">On Leave</span>
                                      @endif
                                      @if($appointment->status == "transferred")
                                      <span class="btn btn-info">Transferred</span>
                                      @endif
                                      @if($appointment->status == "promoted")
                                      <span class="btn btn-success">Promoted</span>
                                      @endif
                                    
                                      </td>
                                      <td>
                                        <a href="{{url('admin/employeeAppointment/'.$appointment->id)}}"><i class="fa fa-edit"></i></a>
                                      </td>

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

                

              
                </div>
               
              </div>

              <!-- Modal -->
              <!-- Edit User Modal -->
              <div class="modal fade" id="editUser" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-simple modal-edit-user">
                  <div class="modal-content p-3 p-md-5">
                    <div class="modal-body">
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      <div class="text-center mb-4">
                        <h3 class="mb-2">Edit User Information</h3>
                        <p class="text-muted">Updating user details will receive a privacy audit.</p>
                      </div>
                      <form id="editUserForm" class="row g-3" onsubmit="return false">
                        <div class="col-12 col-md-6">
                          <label class="form-label" for="modalEditUserFirstName">First Name</label>
                          <input
                            type="text"
                            id="modalEditUserFirstName"
                            name="modalEditUserFirstName"
                            class="form-control"
                            placeholder="John" />
                        </div>
                        <div class="col-12 col-md-6">
                          <label class="form-label" for="modalEditUserLastName">Last Name</label>
                          <input
                            type="text"
                            id="modalEditUserLastName"
                            name="modalEditUserLastName"
                            class="form-control"
                            placeholder="Doe" />
                        </div>
                        <div class="col-12">
                          <label class="form-label" for="modalEditUserName">Username</label>
                          <input
                            type="text"
                            id="modalEditUserName"
                            name="modalEditUserName"
                            class="form-control"
                            placeholder="john.doe.007" />
                        </div>
                        <div class="col-12 col-md-6">
                          <label class="form-label" for="modalEditUserEmail">Email</label>
                          <input
                            type="text"
                            id="modalEditUserEmail"
                            name="modalEditUserEmail"
                            class="form-control"
                            placeholder="example@domain.com" />
                        </div>
                        <div class="col-12 col-md-6">
                          <label class="form-label" for="modalEditUserStatus">Status</label>
                          <select
                            id="modalEditUserStatus"
                            name="modalEditUserStatus"
                            class="select2 form-select"
                            aria-label="Default select example">
                            <option selected>Status</option>
                            <option value="1">Active</option>
                            <option value="2">Inactive</option>
                            <option value="3">Suspended</option>
                          </select>
                        </div>
                        <div class="col-12 col-md-6">
                          <label class="form-label" for="modalEditTaxID">Tax ID</label>
                          <input
                            type="text"
                            id="modalEditTaxID"
                            name="modalEditTaxID"
                            class="form-control modal-edit-tax-id"
                            placeholder="123 456 7890" />
                        </div>
                        <div class="col-12 col-md-6">
                          <label class="form-label" for="modalEditUserPhone">Phone Number</label>
                          <div class="input-group">
                            <span class="input-group-text">US (+1)</span>
                            <input
                              type="text"
                              id="modalEditUserPhone"
                              name="modalEditUserPhone"
                              class="form-control phone-number-mask"
                              placeholder="202 555 0111" />
                          </div>
                        </div>
                        <div class="col-12 col-md-6">
                          <label class="form-label" for="modalEditUserLanguage">Language</label>
                          <select
                            id="modalEditUserLanguage"
                            name="modalEditUserLanguage"
                            class="select2 form-select"
                            multiple>
                            <option value="">Select</option>
                            <option value="english" selected>English</option>
                            <option value="spanish">Spanish</option>
                            <option value="french">French</option>
                            <option value="german">German</option>
                            <option value="dutch">Dutch</option>
                            <option value="hebrew">Hebrew</option>
                            <option value="sanskrit">Sanskrit</option>
                            <option value="hindi">Hindi</option>
                          </select>
                        </div>
                        <div class="col-12 col-md-6">
                          <label class="form-label" for="modalEditUserCountry">Country</label>
                          <select
                            id="modalEditUserCountry"
                            name="modalEditUserCountry"
                            class="select2 form-select"
                            data-allow-clear="true">
                            <option value="">Select</option>
                            <option value="Australia">Australia</option>
                            <option value="Bangladesh">Bangladesh</option>
                            <option value="Belarus">Belarus</option>
                            <option value="Brazil">Brazil</option>
                            <option value="Canada">Canada</option>
                            <option value="China">China</option>
                            <option value="France">France</option>
                            <option value="Germany">Germany</option>
                            <option value="India">India</option>
                            <option value="Indonesia">Indonesia</option>
                            <option value="Israel">Israel</option>
                            <option value="Italy">Italy</option>
                            <option value="Japan">Japan</option>
                            <option value="Korea">Korea, Republic of</option>
                            <option value="Mexico">Mexico</option>
                            <option value="Philippines">Philippines</option>
                            <option value="Russia">Russian Federation</option>
                            <option value="South Africa">South Africa</option>
                            <option value="Thailand">Thailand</option>
                            <option value="Turkey">Turkey</option>
                            <option value="Ukraine">Ukraine</option>
                            <option value="United Arab Emirates">United Arab Emirates</option>
                            <option value="United Kingdom">United Kingdom</option>
                            <option value="United States">United States</option>
                          </select>
                        </div>
                        <div class="col-12">
                          <label class="switch">
                            <input type="checkbox" class="switch-input" />
                            <span class="switch-toggle-slider">
                              <span class="switch-on"></span>
                              <span class="switch-off"></span>
                            </span>
                            <span class="switch-label">Use as a billing address?</span>
                          </label>
                        </div>
                        <div class="col-12 text-center">
                          <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
                          <button
                            type="reset"
                            class="btn btn-label-secondary"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                            Cancel
                          </button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
              <!--/ Edit User Modal -->
             
              <div
                        class="modal-onboarding modal fade animate__animated"
                        id="roleModal"
                        tabindex="-1"
                        aria-hidden="true">
                        <div class="modal-dialog" role="document">
                          <div class="modal-content text-center">
                            <div class="modal-header border-0">
                             
                              <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Close"></button>
                            </div>
                            <form method="post" enctype="multipart/form-data" action="{{route('role.assign',$employee->id)}}">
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
                            <div class="modal-body p-0">
                             
                              <div class="onboarding-content mb-0">
                                <h4 class="onboarding-title text-body">Assign Roles</h4>
                              
                               
                                  <div class="row">
                                   
                                    <div class="col-sm-12">
                                      <div class="mb-3">
                                        <label for="roleId" class="form-label">Role</label>
                                        <select class="form-select" tabindex="0" id="roleId" name="roleId">
                                          <option>Select One</option>
                                          @foreach($roles as $role)
                                          <option value="{{$role->id}}" @if(old('roleId') == $role->id) selected @endif>{{$role->title}}</option>
                                          @endforeach
                                         
                                        </select>
                                      </div>
                                    </div>
                                  </div>
                               
                              </div>
                            </div>
                            <div class="modal-footer border-0">
                              <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                                Close
                              </button>
                              <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                            </form>
                          </div>
                        </div>
                      </div>

              <!-- Add New Credit Card Modal -->
              <div class="modal fade" id="upgradePlanModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-simple modal-upgrade-plan">
                  <div class="modal-content p-3 p-md-5">
                    <div class="modal-body">
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      <div class="text-center mb-4">
                        <h3 class="mb-2">Upgrade Plan</h3>
                        <p>Choose the best plan for user.</p>
                      </div>
                      <form id="upgradePlanForm" class="row g-3" onsubmit="return false">
                        <div class="col-sm-8">
                          <label class="form-label" for="choosePlan">Choose Plan</label>
                          <select id="choosePlan" name="choosePlan" class="form-select" aria-label="Choose Plan">
                            <option selected>Choose Plan</option>
                            <option value="standard">Standard - $99/month</option>
                            <option value="exclusive">Exclusive - $249/month</option>
                            <option value="Enterprise">Enterprise - $499/month</option>
                          </select>
                        </div>
                        <div class="col-sm-4 d-flex align-items-end">
                          <button type="submit" class="btn btn-primary">Upgrade</button>
                        </div>
                      </form>
                    </div>
                    <hr class="mx-md-n5 mx-n3" />
                    <div class="modal-body">
                      <p class="mb-0">User current plan is standard plan</p>
                      <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="d-flex justify-content-center me-2">
                          <sup class="h6 pricing-currency pt-1 mt-3 mb-0 me-1 text-primary">$</sup>
                          <h1 class="display-5 mb-0 text-primary">99</h1>
                          <sub class="h5 pricing-duration mt-auto mb-2 text-muted">/month</sub>
                        </div>
                        <button class="btn btn-label-danger cancel-subscription mt-3">Cancel Subscription</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!--/ Add New Credit Card Modal -->

              <!-- /Modal -->
            </div>
@endsection
@section('custom-scripts')


@endsection