@extends('layouts.candidate.app')
@section('content')

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="py-3 mb-0">
        <span class="text-muted fw-light">Admission /</span><span class="fw-medium"> Enquiry</span>
        </h4>
        <div class="">
        <div class="row">
            <div class="col-xl-12">
                
                <div class="nav-align-left nav-tabs-shadow mb-4">
                    <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <button
                        type="button"
                        class="nav-link active"
                        role="tab"
                        data-bs-toggle="tab"
                        data-bs-target="#navs-left-home"
                        aria-controls="navs-left-home"
                        aria-selected="true">
                        Enquiry
                        </button>
                    </li>
                    <li class="nav-item">
                        <a href="{{url('https://vjec.ac.in/admission/B-Tech')}}"
                            type="button"
                            class="nav-link"
                        
                            aria-controls="navs-left-profile"
                            aria-selected="false" target="_blank">
                            Admission Details
                        </a>
                    </li>
                    
                    </ul>
                    <div class="tab-content">
                    <div class="tab-pane fade show active" id="navs-left-home">
                      
                    </div>
                    
                    
                    </div>
                </div>
            </div>
        </div>   
        </div>
    </div>
</div>

@endsection
@section('custom-scripts')
<script>
    function getNew() {
               
                var status = document.getElementById('religion').value;
                window.alert(status);  
                if (status == "Other") {
                    document.getElementById('otherReligion').style.display = 'block'; // Corrected
                } else {
                    document.getElementById('otherReligion').style.display = 'none'; // Corrected
                }
            }
</script>

@endsection