@extends('layouts.admin.app') 
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8">
            <h4 class="py-3 mb-2"><span class="fw-light">{{$role->title}} / Employees / </span> All </h4>
        </div>
        <div class="col-md-4">
         </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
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
                                @foreach($role->rolePermissions as $empRole)
                            
                                    <tr>
                                    <td>{{$loop->index +1 }} </td>
                                    <td>
                                    
                                        {{$empRole->viewModule->title}}
                                    </td>
                                    <td>
                                        @if($empRole->read == 1)
                                        <img src="{{asset('assets/img/tick.png')}}" style="width:20px;height:20px;">
                                        @else
                                        <img src="{{asset('assets/img/cross.png')}}" style="width:20px;height:20px;">
                                        @endif
                                    </td>
                                    <td>
                                        @if($empRole->write == 1)
                                        <img src="{{asset('assets/img/tick.png')}}" style="width:20px;height:20px;">
                                        @else
                                        <img src="{{asset('assets/img/cross.png')}}" style="width:20px;height:20px;">
                                        @endif

                                    </td>
                                    <td>
                                        @if($empRole->edit == 1)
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
        <div class="col-12">
                  <!-- Role Table -->
                  <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">
                            All Employees
                        </h5>
                    </div>
                    <div class="card-datatable table-responsive">
                      <table class="datatables-users table border-top">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Employee</th>                          
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Contact Details</th>
                            <th>Actions</th>
                          </tr>
                        </thead>
                        <tbody>
                            @foreach($empRoles as $empRole)
                            <tr>
                               <td>{{$loop->index +1 }} </td>
                                <td>
                                    {{$empRole->viewEmployee->firstName}} {{$empRole->viewEmployee->middleName}} {{$empRole->viewEmployee->lastName}}
                                </td>
                                <td>
                                {{$empRole->viewEmployee->viewDepartment->title}}
                                </td>
                                <td>
                                {{$empRole->viewEmployee->viewDesignation->title}}
                                </td>
                                <td>
                                {{$empRole->viewEmployee->phone}} |   {{$empRole->viewEmployee->email}}
                                </td>
                                <td>
                                    <a href="{{url('admin/employees/'.$empRole->viewEmployee->id)}}" class="btn btn-primary">View</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <!--/ Role Table -->
                </div>
    </div>
</div>    
@endsection