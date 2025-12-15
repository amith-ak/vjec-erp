@extends('layouts.admin.app')

@section('content')

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="py-3 mb-0">
        <span class="text-muted fw-light">Careers /</span><span class="fw-medium"> Submission</span>
        </h4>
        <div class="">
            <div class="row">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-tile mb-0">Personal information</h5>
                    </div>
                    <div class="card-body">
    <div class="row content">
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

        @if(isset($id) && $id)
            <input type="hidden" name="vacancy_id" value="{{ $id }}">
        @endif

        <div class="row g-3">
    <!-- First Name -->
    <div class="col-sm-6">
        <label class="form-label" for="firstname">First Name</label>
        <input type="text" name="firstname" id="firstname" class="form-control" 
               value="{{ $candidate->firstName ?? 'N/A' }}" readonly />
    </div>

    <!-- Middle Name -->
    <div class="col-sm-6">
        <label class="form-label" for="middlename">Middle Name</label>
        <input type="text" name="middlename" id="middlename" class="form-control" 
               value="{{ $candidate->middleName ?? 'N/A' }}" readonly />
        @if(isset($candidate))
            <input type="hidden" name="candidateId" value="{{ $candidate->id }}">
        @endif
    </div>

    <!-- Last Name -->
    <div class="col-sm-6">
        <label class="form-label" for="lastname">Last Name</label>
        <input type="text" name="lastname" id="lastname" class="form-control" 
               value="{{ $candidate->lastName ?? 'N/A' }}" readonly />
    </div>

    <!-- Mobile Number -->
    <div class="col-sm-6">
        <label class="form-label" for="mobile">Mobile Number</label>
        <input type="text" name="mobile" id="mobile" class="form-control" 
               value="{{ $candidate->phone ?? 'N/A' }}" readonly />
    </div>

    <!-- Email -->
    <div class="col-sm-6">
        <label class="form-label" for="email">Email</label>
        <input type="email" name="email" id="email" class="form-control" 
               value="{{ $candidate->email ?? 'N/A' }}" readonly />
    </div>

    <!-- Date of Birth -->
    <div class="col-sm-6">
        <label class="form-label" for="dob">Date of Birth</label>
        <input type="text" name="dob" id="dob" class="form-control" 
               value="{{ $candidate->dob ?? 'N/A' }}" readonly />
    </div>

    <!-- Gender -->
    <div class="col-sm-6">
        <label class="form-label" for="gender">Gender</label>
        <input type="text" name="gender" id="gender" class="form-control" 
               value="{{ $candidate->gender ?? 'N/A' }}" readonly />
    </div>

    <!-- Religion -->
    <div class="col-sm-6">
        <label class="form-label" for="religion">Religion</label>
        <input type="text" name="religion" id="religion" class="form-control" 
               value="{{ $candidate->religion ?? 'N/A' }}" readonly />
    </div>

    <!-- Caste -->
    <div class="col-sm-6">
        <label class="form-label" for="caste">Caste</label>
        <input type="text" name="caste" id="caste" class="form-control" 
               value="{{ $candidate->caste ?? 'N/A' }}" readonly />
    </div>

    <!-- Parish -->
    <div class="col-sm-6">
        <label class="form-label" for="parish">Parish (If Christian)</label>
        <input type="text" name="parish" id="parish" class="form-control" 
               value="{{ $candidate->parish ?? 'N/A' }}" readonly />
    </div>

    <!-- Diocese -->
    <div class="col-sm-6">
        <label class="form-label" for="diocese">Diocese (If Christian)</label>
        <input type="text" name="diocese" id="diocese" class="form-control" 
               value="{{ $candidate->diocese ?? 'N/A' }}" readonly />
    </div>

    <!-- Nationality -->
    <div class="col-sm-6">
        <label class="form-label" for="nationality">Nationality</label>
        <input type="text" name="nationality" id="nationality" class="form-control" 
               value="{{ $candidate->nationality ?? 'N/A' }}" readonly />
    </div>

    <!-- Address Line 1 -->
    <div class="col-sm-6">
        <label class="form-label" for="addressline1">House Name / No</label>
        <input type="text" name="addressline1" id="addressline1" class="form-control" 
               value="{{ $candidate->addressLine1 ?? 'N/A' }}" readonly />
    </div>

    <!-- State -->
    <div class="col-sm-6">
        <label class="form-label" for="state">State</label>
        <input type="text" name="state" id="state" class="form-control" 
               value="{{ old('state', $states->title ?? 'N/A') }}" readonly />
    </div>

    <!-- Pincode -->
    <div class="col-sm-6">
        <label class="form-label" for="zipcode">Pincode</label>
        <input type="text" name="zipcode" id="zipcode" class="form-control" 
               value="{{ $candidate->zipcode ?? 'N/A' }}" readonly />
    </div>

   
    <div class="col-sm-6">
    <label class="form-label" for="postApplied">Post applied for</label>
    <input type="text" name="postApplied" id="postApplied" class="form-control" 
    value="{{ $candidate->viewDesignation->title ?? 'N/A' }}" readonly />
    </div>

    <div class="col-sm-6">
    <label class="form-label" for="department">Department</label>
    <input type="text" name="department" id="department" class="form-control" 
    value="{{ $candidate->viewDepartment->title ?? 'N/A' }}" readonly />
    </div>

    <div class="col-sm-6">
    <label class="form-label" for="gate_qualified">Gate Qualified?</label>
    <input type="text" name="gate_qualified" id="gate_qualified" class="form-control" 
    value="{{ $candidate->gate_qualified ?? 'N/A' }}" readonly />
    </div>

    <div class="col-sm-6">
    <label class="form-label" for="resume">Resume</label>
    <input type="text" name="resume" id="resume" class="form-control" 
    value="{{ $candidate->resume ? basename($candidate->resume) : 'No resume uploaded' }}" readonly />
    
    @if($candidate && $candidate->resume)
        <a href="{{ asset($candidate->resume) }}" target="_blank" class="btn btn-link mt-2">View Resume</a>
    @else
        <p class="text-muted mt-2">No resume available</p>
    @endif
    </div>


    <div class="d-flex justify-content-between mt-4">
        <!-- Previous Button -->
        <a href="{{ route('job.show', ['jobId' => $candidate->job_id]) }}" class="btn btn-primary">← Previous</a>
        
        <!-- Next Button -->
        <a href="{{ route('candidates.showPage2', ['id' => $candidate->id]) }}" class="btn btn-primary">Next →</a>
    </div>





</div>

    </div>
</div>

@endsection
@section('custom-scripts')
<script>
 $(document).ready(function(){
            
            var count = 1;

            dynamic_field(count);

            function dynamic_field(number)
            {
                html = '<div class="row" id="fieldDiv">';
                html += '<div class="col-md-4">Institution<div class="form-group form-focus focused"><input type="text"  class="form-control floating" name="institution[]" value="{{old("institution[]")}}">@if ($errors->has("institution"))<span class="help-block"><small style="color: red;">{{ $errors->first("institution") }}</small></span>@endif</div></div><div class="col-md-4">Subject<div class="form-group form-focus focused"><input type="text"  class="form-control floating" name="subject[]" value="{{old("subject[]")}}">@if ($errors->has("subject"))<span class="help-block"><small style="color: red;">{{ $errors->first("subject") }}</small></span>@endif</div></div><div class="col-md-4">Degree<div class="form-group form-focus focused"><input type="text"  class="form-control floating" name="degree[]" value="{{old("degree[]")}}">@if ($errors->has("degree"))<span class="help-block"><small style="color: red;">{{ $errors->first("degree") }}</small></span>@endif</div></div><div class="col-md-4">Year Of Passing<div class="form-group form-focus focused"><input type="text"  class="form-control floating" name="passingYear[]" value="{{old("passingYear[]")}}">@if ($errors->has("passingYear"))<span class="help-block"><small style="color: red;">{{ $errors->first("passingYear") }}</small></span>@endif</div></div><div class="col-md-4">Grade / CGPA<div class="form-group form-focus focused"><input type="text"  class="form-control floating" name="grade[]" value="{{old("grade[]")}}">@if ($errors->has("grade"))<span class="help-block"><small style="color: red;">{{ $errors->first("grade") }}</small></span>@endif</div></div><div class="col-md-4">Resume<div class="form-group form-focus focused"><input type="file"  class="form-control floating" name="file[]" value="{{old("file[]")}}">@if ($errors->has("file"))<span class="help-block"><small style="color: red;">{{ $errors->first("file") }}</small></span>@endif</div></div>';
                    if(number > 1)
                {
                    html += '<div class="row" style="width:100%;"><div class="offset-8 col-md-4"><button type="button" name="remove" id="remove" class="btn btn-danger remove" style="margin-bottom: 17px;margin-top: 22px;">Remove</button></div></div>';
                    $('#submitDiv').append(html);
                }
                else
                {   
                    html += '<div class="row" style="width:100%;"><div class="offset-8 col-md-4"><button type="button" name="add" id="add" class="btn btn-success" style="margin-bottom: 17px;margin-top: 22px;">Add</button></div></div>';
                    $('#submitDiv').html(html);
                }
            }

            $(document).on('click', '#add', function(){
            count++;
            dynamic_field(count);
            });

            $(document).on('click', '.remove', function(){
            count--;
            $(this).closest("#fieldDiv").remove();
            });

        

            });

   
</script>

@endsection