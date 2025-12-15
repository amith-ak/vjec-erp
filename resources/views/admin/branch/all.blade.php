@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
             
                      <div class="row">
                          <div class="col-md-8">
                          <h4 class="py-3 mb-2"><span class="text-muted fw-light">Branch /</span> All </h4>
                          </div>
                          <div class="col-md-4">
                          <a class="btn btn-info" href="{{route('branches.create')}}"  style="float:right;"> Add New </a>  
                          </div>

                      </div>
   

              <!-- customers List Table -->
              <div class="card">
                <div class="card-datatable table-responsive">
                  <table   class="datatables-customers table border-top">
                    <thead>
                      <tr>
                       
                        <th>#</th>
                        <th>Title</th>   
                        <th>Established date</th>                    
                        <th>Status</th>                       
                        <th class="text-nowrap">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($branches as $branch)
                      <tr>
                      <td>{{$loop->index +1 }} </td>
                        <td>
                          {{$branch->title}}
                        </td>
                        <td>
                          {{$branch->establishedDate}}
                        </td>
                        <td>
                          @if($branch->status == '0')
                          <span class="badge bg-label-warning">In active</span> 
                          @else
                          <span class="badge bg-label-success">Active</span>  
                          @endif
                        </td>
                        <td>
                          <a href="{{route('branches.edit', $branch->id)}}" class="btn btn-primary"><i class="fa fa-edit"></i>&nbsp;Edit</a>
                          <a href="{{route('branches.show', $branch->id)}}" class="btn btn-info waves-effect waves-light"><i class="fa fa-eye"></i>&nbsp;View</a>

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
    <script src="{{asset('assets/js/employeetypes.js')}}"></script>    

@endsection
