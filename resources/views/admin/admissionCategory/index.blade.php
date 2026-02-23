@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6">
             <h4 class="py-3 mb-2"><span class="text-muted fw-light">Admission Categories /</span> All </h4>
        </div>
        
        <div class="col-md-2">
          <a class="btn btn-info" href="{{url('admin/configurations')}}"  style="float:right;"> Configurations</a>  
        </div>
        <div class="col-md-4">
        <a class="btn btn-info" href="{{route('admission-categories.create')}}"  style="float:right;"> Add New </a>  
        </div>

    </div>
   

    <!--Show  customers List Table -->
    <div class="card">
        <div class="row">
            <div class="col-md-6" >
            </div>
            <div class="col-md-4" >
                        
            </div>
            <div class="col-md-2" >
            </div>
        </div>
        <div class="card-datatable table-responsive">
            <table id="branchTable"  class="datatables-customers table border-top">
            <thead>
                <tr>            
                <th>#</th>
                <th>Title</th>
                <th>Description</th> 
                <th>Status</th>                       
                <th class="text-nowrap">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                <tr>
                <td>{{$loop->index +1 }} </td>
                    <td>
                        {{$category->title}}
                    </td>
                    <td>
                    {{$category->description}}
                    </td>
                    <td>
                        @if($category->status == 1)
                          <span class="badge bg-label-success">Active</span>
                        @endif
                        @if($category->status == 0)
                          <span class="badge bg-label-danger">Inactive</span>
                        @endif

                    </span>
                    </td>
                    <td>
                    <a href="{{route('admission-categories.edit',$category->id)}}" class="btn btn-primary">Edit</a>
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
<script type="text/javascript">
 
</script>

@endsection
