@extends('layouts.admin.app') 

@section('content') 
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Configuration /</span> Leave Approvers / Configure</h4>
<div class="row">
    <div class="col-md-6">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"> All Leave Approvers</h5>
        </div>
        <div class="card-body">
        <table id="branchTable"  class="datatables-customers table border-top">
                <thead>
                    <tr>            
                    <th>#</th>
                    <th>Employee</th>
                   
                    <th>Status</th>                       
                    <th class="text-nowrap">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($leaveApprovers as $leaveApprover)
                    <tr>
                    <td>{{$loop->index +1 }} </td>
                        <td>{{$leaveApprover->viewEmployee->prefix}}{{$leaveApprover->viewEmployee->firstName}}&nbsp;{{$leaveApprover->viewEmployee->middleName}}&nbsp;{{$leaveApprover->viewEmployee->lastName}}</td>
                         <td>@if($leaveApprover->status == 1) Active @else In active @endif</td>
                        <td>
                            <a href="{{url('admin/leave-approvers/remove/'.$leaveApprover->id)}}" class="btn btn-danger">X</a>
                        </td>
                    </tr>
                    @endforeach
                
                </tbody>
            </table>
        </div>
    </div>
    </div>
    <div class="col-md-6">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Configure Leave Approvers</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('leaveApprovers.store') }}" method="POST" enctype="multipart/form-data">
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

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="employeeId" class="form-label">Employee <span class="text-danger">*</span></label>
                        <select class="form-control" id="employeeId" name="employeeId" required>
                            <option value="" {{ old('employeeId') == old('employeeId') ? 'selected' : '' }}>Select one</option>
                            @foreach($employees as $employee)
                                <option value="{{$employee->id}}" {{ old('employeeId') == $employee->id ? 'selected' : '' }}>{{$employee->prefix}}{{$employee->firstName}}&nbsp;{{$employee->middleName}}&nbsp;{{$employee->lastName}}</option>
                            @endforeach
                        </select>
                    </div>               

                </div>

                <button type="submit" class="btn btn-primary">SAVE</button>
            </form>
        </div>
    </div>
        </div>
</div>
  
</div>
<script>
    
    document.addEventListener('DOMContentLoaded', function () {
    const subCategoryDiv = document.querySelector('.subCategory');
    const haveSubCategoryRadios = document.querySelectorAll('input[name="haveSubCategory"]');

    // Show or hide the subCategory div based on the selected radio button
    const toggleSubCategory = () => {
        const selectedValue = document.querySelector('input[name="haveSubCategory"]:checked').value;
        subCategoryDiv.style.display = selectedValue === '1' ? 'block' : 'none';
    };

    // Attach event listeners to the radio buttons
    haveSubCategoryRadios.forEach(radio => {
        radio.addEventListener('change', toggleSubCategory);
    });

    // Initialize visibility on page load
    toggleSubCategory();
});

</script>
@endsection

