@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                {{-- <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}"><i class="icon-base ti tabler-home me-1"></i>Dashboard</a>
                </li> --}}

                <li class="breadcrumb-item">
                    <a href="{{ url('admin/configurations') }}">
                        <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    Employee Types
                </li>
            </ol>
        </nav>
        <a href="{{ url('admin/configurations') }}" class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i>Back
        </a>
    </div>

    <div class="row">
        <div class="col-md-12 m-1 ">
            <a class="btn btn-info" href="{{route('employeeTypes.create')}}" style="float:right;"> Add New </a>
        </div>

    </div>
              <!-- customers List Table -->
              <div class="card">
                <div class="card-datatable table-responsive">
                  <table id="employeeTypesTable"  class="datatables-customers table border-top">
                    <thead>
                      <tr>
                       
                        <th>#</th>
                        <th>Type</th>
                        <th>Code</th>                        
                        <th>Status</th>                       
                        <th class="text-nowrap">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($types as $type)
                      <tr>
                      <td>{{$loop->index +1 }} </td>
                        <td>
                          {{$type->title}}
                        </td>
                        <td>
                          {{$type->code}}
                        </td>
                        <!-- <td>
                          @if($type->category == 'academic')
                          <a href="#"><span class="badge bg-label-success">Academic</span> </a>
                          @else
                          <a href="#"> <span class="badge bg-label-info">Non Academic</span> </a> 
                          @endif
                        </td> -->
                        <td>
                          @if($type->status == '0')
                          <a href="{{url('admin/employeeTypes/toggle/'.$type->id)}}"><span class="badge bg-label-warning">Inactive</span> </a>
                          @else
                          <a href="{{url('admin/employeeTypes/toggle/'.$type->id)}}"> <span class="badge bg-label-success">Active</span> </a> 
                          @endif
                        </td>
                        <td>
                          <a href="{{url('admin/employeeTypes/'.$type->id.'/edit')}}" class="btn btn-primary"><i class="fa fa-edit"></i>&nbsp;Edit</a>
                          {{-- <a href="" class="btn btn-info waves-effect waves-light"><i class="fa fa-eye"></i>&nbsp;View</a> --}}

                        </td>
                      </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              
               
              </div>
            </div>
@endsection
@section('custom-scripts')
    <!-- <script src="{{asset('assets/js/employeetypes.js')}}"></script>     -->

@endsection
