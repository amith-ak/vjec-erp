@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8">
            <h4 class="py-3 mb-4">
                <span class="text-muted fw-light">Configuration /</span> Batch-{{$batch->batchName}} / Tutors
            </h4>
        </div>
        <div class="col-md-4 text-end">
            <a class="btn btn-info" href="{{ url('admin/configurations') }}">Configurations</a>
        </div>
    </div>

    <div class="row">
        <!-- Tutor Details -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Tutor Details</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <th>#</th>
                            <th>Staff</th>
                            <th>Department</th>
                            <th>Contact Fetails</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th>Action</th>
                        </thead>
                        @foreach($tutors as $key=>$tutor)
                        <tr>
                            <td>{{$key+1}}</td>
                            <td>
                            {{$tutor->viewEmployee->prefix}}{{$tutor->viewEmployee->firstName}}&nbsp;{{$tutor->viewEmployee->middleName}}&nbsp;{{$tutor->viewEmployee->lastName}}
                            </td>
                            <td>
                                {{$tutor->viewDepartment->title}}
                            </td>
                            <td>
                            {{$tutor->viewEmployee->phone}} /  {{$tutor->viewEmployee->email}}
                            </td>
                            <td>
                                {{$tutor->fromDate}} - @if($tutor->status != "ongoing") {{$tutor->fromDate}} @else <strong>
                                    Continuing
                                </strong> @endif
                            </td>
                            <td>
                                {{$tutor->status}}
                            </td>
                            <td><a href="{{url('admin/batch/branch/delete/'.$tutor->id)}}" class="btn btn-danger">X</a> </td>
                        </tr>
                        @endforeach
                    </table> 
                    </div>
                </div>
            </div>
        </div>

        <!-- Assign Staff -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Assign Staff</h5>
                </div>
                <div class="card-body">
                    <form class="form-control" method="POST" action="{{ url('admin/tutor/assign/'.$batch->id) }}" enctype="multipart/form-data">
                        @csrf

                        @if ($errors->any())
                            <div class="alert alert-warning">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Course Dropdown -->
                        <div class="mb-3">
                            <label for="course" class="form-label">Course</label>
                            <select id="course" class="select2 form-select" name="course">
                                <option value="bTech" {{ old('course') == "bTech" ? 'selected' : '' }}>B.Tech</option>
                                <option value="mTech" {{ old('course') == "mTech" ? 'selected' : '' }}>M.Tech</option>
                                <option value="mba" {{ old('course') == "mba" ? 'selected' : '' }}>MBA</option>
                            </select>
                        </div>

                        <!-- Staff Dropdown -->
                        <div class="mb-3">
                            <label for="employee_id" class="form-label">Staff</label>
                            <select id="employee_id" class="select2 form-select" name="employee_id">
                                @foreach ($employees as $employee)
                                    @unless(App\Models\Tutor::where('employee_id', $employee->id)->exists())
                                        <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->prefix }}{{ $employee->firstName }} {{ $employee->middleName }} {{ $employee->lastName }}
                                        </option>
                                    @endunless
                                @endforeach
                            </select>
                        </div>

                        <!-- Branch Dropdown -->
                        <div class="mb-3">
                            <label for="branch_id" class="form-label">Branch</label>
                            <select id="branch_id" class="select2 form-select" name="branch_id">
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Semester Dropdown -->
                        <div class="mb-3">
                            <label for="semester" class="form-label">Semester</label>
                            <select id="semester" class="select2 form-select" name="semester">
                                @for ($i = 1; $i <= 8; $i++)
                                    <option value="{{ $i }}" {{ old('semester') == $i ? 'selected' : '' }}>
                                        Semester {{ $i }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <!-- Submit Button -->
                        <button class="btn btn-primary" type="submit">ASSIGN</button> 
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('custom-scripts')
<script>
    $(document).ready(function() {
        $('.select2').select2();
    });
</script>
@endsection
