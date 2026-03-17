@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">

                <li class="breadcrumb-item">
                    <a href="{{ url('admin/configurations') }}">
                        <i class="icon-base ti tabler-settings-cog me-1"></i>
                        Configurations
                    </a>
                </li>

                <li class="breadcrumb-item">
                    <a href="{{ route('employees.index') }}">
                        Employees
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="javascript:history.back()">
                        {{$employee->firstName}} {{$employee->middleName}} {{$employee->lastName}}
                    </a>
                </li>


                <li class="breadcrumb-item active" aria-current="page">
                    Update Experience
                </li>

            </ol>
        </nav>
        <a class="btn btn-info mb-2" href="{{ url('admin/configurations') }}">
            Configurations
        </a>

    </div>
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Update Experience Details </h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('employeeExperience.update',$experience->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <input type="hidden" name="employeeId" value="{{ $experience->employeeId }}">

                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Organization</label>
                        <input type="text" name="organization" class="form-control"
                            value="{{ $experience->organizationName }}">
                    </div>

                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Job Position</label>
                        <input type="text" name="job_position" class="form-control"
                            value="{{ $experience->designation }}">
                    </div>

                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Employment Nature</label>
                        <select name="employment_nature" class="form-select">
                            <option value="">Select</option>
                            <option value="Regular" {{ $experience->employmentNature=='Regular'?'selected':'' }}>Regular</option>
                            <option value="Contractual" {{ $experience->employmentNature=='Contractual'?'selected':'' }}>Contractual</option>
                            <option value="Freelance" {{ $experience->employmentNature=='Freelance'?'selected':'' }}>Freelance</option>
                            <option value="Stipend" {{ $experience->employmentNature=='Stipend'?'selected':'' }}>Stipend</option>
                        </select>
                    </div>

                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Duty Nature</label>
                        <select name="duty_nature" class="form-select">
                            <option value="">Select</option>
                            <option value="Administrative" {{ $experience->dutyNature=='Administrative'?'selected':'' }}>Administrative</option>
                            <option value="Technical" {{ $experience->dutyNature=='Technical'?'selected':'' }}>Technical</option>
                            <option value="Supervisory" {{ $experience->dutyNature=='Supervisory'?'selected':'' }}>Supervisory</option>
                            <option value="Operational" {{ $experience->dutyNature=='Operational'?'selected':'' }}>Operational</option>
                            <option value="Teaching" {{ $experience->dutyNature=='Teaching'?'selected':'' }}>Teaching</option>
                        </select>
                    </div>

                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Period From</label>
                        <input type="date" name="period_from" class="form-control"
                            value="{{ $experience->fromDate }}">
                    </div>

                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Period To</label>
                        <input type="date" name="period_to" class="form-control"
                            value="{{ $experience->toDate }}">
                    </div>

                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Select</option>
                            <option value="Ongoing" {{ $experience->status=='Ongoing'?'selected':'' }}>Ongoing</option>
                            <option value="Transferred" {{ $experience->status=='Transferred'?'selected':'' }}>Transferred</option>
                        </select>
                    </div>

                    <div class="col-sm-6 mb-3">
                        <label class="form-label">Certificate</label>
                        <input type="file" name="certificate" class="form-control">
                        @if($experience->certificate)
                        <a href="{{ asset($experience->certificate) }}" target="_blank">
                            {{ basename($experience->certificate) }}
                        </a>
                        @endif
                    </div>

                </div>
                <div class="d-flex justify-content-end gap-2 mt-3">

                    <a href="javascript:history.back()" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary me-2">UPDATE</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('custom-scripts')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>

<script>
    $(document).ready(function() {

        $('.select2Basic').select2({
            width: '100%'
        });

        $('#qualifications').on('change', function() {
            var qualificationID = $(this).val();

            if (qualificationID) {
                $.ajax({
                    url: '{{ route("getDegrees", "") }}/' + qualificationID,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        $('#degree').empty(); // Clear the degree dropdown
                        $('#degree').append('<option value="">-- Select --</option>'); // Default option
                        $.each(data, function(key, value) {
                            $('#degree').append('<option value="' + key + '">' + value + '</option>');
                        });
                    },
                    error: function() {
                        console.error("Failed to fetch branches.");
                    }
                });
            } else {
                $('#degree').empty();
                $('#degree').append('<option value="">-- Select --</option>'); // Reset if no qualifications selected
            }
        });
    });
</script>

@endsection