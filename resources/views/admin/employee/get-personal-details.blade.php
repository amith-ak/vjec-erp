@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">VJEC /</span> {{$employee->firstName}} {{$employee->middleName}} {{$employee->lastName}} / Personal / Update</h4>
    
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Update Personal Details</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('employeePersonal.store', $employee->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Display Validation Errors --}}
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
                        <label for="fullName" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="fullName" name="fullName" value="{{ old('fullName') }}" required>
                    </div>

                    <div class="col-sm-6 mb-3">
                        <label for="relation" class="form-label">Relation</label>
                        <select id="relation" class="form-select" name="relation">
                            <option value="" @if (old('relation') == "") selected @endif>Select one</option>
                            @foreach(['father', 'mother', 'spouse', 'son', 'daughter'] as $relation)
                                <option value="{{ $relation }}" @if (old('relation') == $relation) selected @endif>
                                    {{ ucfirst($relation) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Additional Fields --}}
                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone') }}">
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}">
                    </div>
                </div>

                {{-- Dependent Fields --}}
                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <label for="dob" class="form-label">Date of Birth <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="dob" name="dob" value="{{ old('dob') }}" required>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="lifeStatus" class="form-label">Status</label>
                        <select id="lifeStatus" class="form-select" name="status">
                            <option value="" @if (old('status') == "") selected @endif>Select one</option>
                            @foreach(['agriculturist', 'studying', 'retired', 'working', 'other'] as $status)
                                <option value="{{ $status }}" @if (old('status') == $status) selected @endif>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Dynamic Fields --}}
                <div id="dynamicFields">
                    <div class="row" id="studyFields" style="display: none;">
                        <div class="col-sm-6 mb-3">
                            <label for="course" class="form-label">Course</label>
                            <input type="text" class="form-control" id="course" name="course" value="{{ old('course') }}">
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label for="institution" class="form-label">Institution</label>
                            <input type="text" class="form-control" id="institution" name="institution" value="{{ old('institution') }}">
                        </div>
                       
                    </div>

                    <div class="row" id="workFields" style="display: none;">
                       
                        <div class="col-sm-6 mb-3">
                            <label for="profesion" class="form-label">Profession</label>
                            <input type="text" class="form-control" id="profesion" name="profesion" value="{{ old('profesion') }}">
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label for="organization" class="form-label">Organization</label>
                            <input type="text" class="form-control" id="organization" name="organization" value="{{ old('organization') }}">
                        </div>
                        
                    </div>
                     
                </div>
                <div class="col-sm-6 mb-3">
                            <label class="form-label" for="place">Place</label>
                            <input type="text" name="place" id="place" class="form-control" value="{{old('place')}}" aria-label="" /> 
                        </div>

                {{-- Save Button --}}
                <button type="submit" class="btn btn-primary">SAVE</button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('custom-scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const lifeStatus = document.getElementById('lifeStatus');
        const studyFields = document.getElementById('studyFields');
        const workFields = document.getElementById('workFields');

        function toggleFields(status) {
            studyFields.style.display = status === 'studying' ? 'block' : 'none';
            workFields.style.display = (status === 'working' || status === 'retired') ? 'block' : 'none';
        }

        lifeStatus.addEventListener('change', function () {
            toggleFields(this.value);
        });

        // Initialize fields on page load if there is a preselected value
        toggleFields(lifeStatus.value);
    });
</script>
@endsection
