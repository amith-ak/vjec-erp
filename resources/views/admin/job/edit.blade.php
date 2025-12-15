@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Configuration /</span> Job / Edit</h4>
    
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Edit Job</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('job.update', $job->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') <!-- Laravel method spoofing for PUT -->

                @if ($errors->any())
                    <div class="alert alert-warning" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                
                <div class="mb-3">
                    <label for="designation_id" class="form-label">Designation <span class="text-danger">*</span></label>
                    <select name="designation_id" id="designation_id" class="form-control" required>
                        @foreach ($designations as $designation)
                            <option value="{{ $designation->id }}" {{ old('designation_id', $job->designation_id) == $designation->id ? 'selected' : '' }}>
                                {{ $designation->title }}
                            </option>
                        @endforeach
                    </select>
                </div>


                <!-- Department Field -->
                <div class="mb-3">
                    <label for="department_id" class="form-label">Department <span class="text-danger">*</span></label>
                    <select name="department_id" id="department_id" class="form-control" required>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" {{ old('department_id', $job->department_id) == $department->id ? 'selected' : '' }}>
                                {{ $department->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Qualification Field -->
                <div class="mb-3">
                    <label for="qualification_id" class="form-label">Qualification <span class="text-danger">*</span></label>
                    <select name="qualification_id" id="qualification_id" class="form-control" required>
                        @foreach ($qualifications as $qualification)
                            <option value="{{ $qualification->id }}" {{ old('qualification_id', $job->qualification_id) == $qualification->id ? 'selected' : '' }}>
                                {{ $qualification->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Employment Status Field -->
                <div class="mb-3">
                    <label for="employment_status_id" class="form-label">Employment Status <span class="text-danger">*</span></label>
                    <select name="employment_status_id" id="employment_status_id" class="form-control" required>
                        @foreach ($employmentStatuses as $status)
                            <option value="{{ $status->id }}" {{ old('employment_status_id', $job->employment_status_id) == $status->id ? 'selected' : '' }}>
                                {{ $status->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Schools Field -->
                <div class="mb-3">
                    <label for="school" class="form-label">Schools <span class="text-danger">*</span></label>
                    <select name="school" id="school" class="form-control" required>
                        <option value="schools of engineering" {{ old('school', $job->school) == 'schools of engineering' ? 'selected' : '' }}>
                            Schools of Engineering
                        </option>
                        <option value="school of management" {{ old('school', $job->school) == 'school of management' ? 'selected' : '' }}>
                            School of Management
                        </option>
                        <option value="sanjose academy" {{ old('school', $job->school) == 'sanjose academy' ? 'selected' : '' }}>
                            Sanjose Academy
                        </option>
                    </select>
                </div>

                <!-- Payscale Field -->
                <div class="mb-3">
                    <label for="payscale" class="form-label">Payscale</label>
                    <input type="number" class="form-control" id="payscale" name="payscale" step="0.10" value="{{ old('payscale', $job->payscale) }}">
                </div>

                <!-- Vacancy Count Field -->
                <div class="mb-3">
                    <label for="vacancy_count" class="form-label">Vacancy Count</label>
                    <input type="number" class="form-control" id="vacancy_count" name="vacancy_count" step="1" value="{{ old('vacancy_count', $job->vacancy_count) }}">
                </div>

                <!-- Description Field -->
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $job->description) }}</textarea>
                </div>

                <!-- Email Field -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $job->email) }}">
                </div>

                <button type="submit" class="btn btn-primary">UPDATE</button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('custom-scripts') 
@endsection
