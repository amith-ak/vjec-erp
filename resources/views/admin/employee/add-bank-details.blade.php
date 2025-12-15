@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">VJEC /</span> {{$employee->firstName}}@if($employee->middleName)&nbsp;{{$employee->middleName}} @endif @if($employee->lastName)&nbsp;{{$employee->lastName}} @endif/ Bank Details / Add</h4>
    
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Add Bank Details </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('bankDetails.store',$employee->id) }}" method="POST" enctype="multipart/form-data">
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
                    <div class="col-sm-6 mb-3">
                        <label for="bankName" class="form-label">Name of the Bank <span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="bankName" name="bankName" value="{{old('bankName')}}" >
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="branch" class="form-label">Name of the Branch<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="branch" name="branch" value="{{old('branch')}}" >
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="ifscCode" class="form-label">Bank IFSC Code<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="ifscCode" name="ifscCode" value="{{old('ifscCode')}}" >
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="accountNo" class="form-label">Bank Account Number<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="accountNo" name="accountNo" value="{{old('accountNo')}}" >
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="aadharNo" class="form-label">Aadhar Number(last 5 digits)<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="aadharNo" name="aadharNo" value="{{old('aadharNo')}}" >
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="aadharCard" class="form-label">Aadhar Card<span class="text-danger"></span></label>
                        <input type="file" class="form-control" id="aadharCard" name="aadharCard" value="{{old('aadharCard')}}" >
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="panNo" class="form-label">PAN Number<span class="text-danger"></span></label>
                        <input type="text" class="form-control" id="panNo" name="panNo" value="{{old('panNo')}}" >
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="panCard" class="form-label">PAN Card<span class="text-danger"></span></label>
                        <input type="file" class="form-control" id="panCard" name="panCard" value="{{old('panCard')}}" >
                    </div>                  
                        
                </div>
                  
                <button type="submit" class="btn btn-primary">SAVE </button>
              
            </form>
        </div>
    </div>
</div>
@endsection
@section('custom-scripts')
<script>
    $(document).ready(function () {
        $('#qualifications').on('change', function () {
            var qualificationID = $(this).val();
            
            if (qualificationID) {
                $.ajax({
                    url: '{{ route("getDegrees", "") }}/' + qualificationID,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('#degree').empty(); // Clear the degree dropdown
                        $('#degree').append('<option value="">Select Degree</option>'); // Default option
                        $.each(data, function (key, value) {
                            $('#degree').append('<option value="' + key + '">' + value + '</option>');
                        });
                    },
                    error: function () {
                        console.error("Failed to fetch branches.");
                    }
                });
            } else {
                $('#degree').empty();
                $('#degree').append('<option value="">Select degree</option>'); // Reset if no qualifications selected
            }
        });
    });
</script>

@endsection