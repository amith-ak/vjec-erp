@extends('layouts.candidate.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
           
<div class="row mb-5">

<div class="offset-1 col-md-10 col-lg-10">
                  
    <div class="card text-center mb-3">
        <div class="card-header">
            <div class="row">
                <div class="col-md-4">
                </div>
                <div class="col-md-4">
                 <img class="card-img-top" src="{{asset('assets/img/logoNew.png')}}" alt="Card image cap" style="height:100px;width:100px;"/>
 
                </div>
                <div class="col-md-4">
                </div>
            </div>
       
        </div>
        <div class="card-body">

            <h5 class="card-title">Thank You For Applying!</h5>
            <p class="card-text"><strong>Thank you for submitting your application. We will review your information, and if your qualifications align with our requirements, we will reach out to you shortly</strong></p>
            <a href="https://vjec.ac.in/careers" class="btn btn-primary">OK</a>
        </div>
    </div>
</div>

</div>
</div>
@endsection