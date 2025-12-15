@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8">
            <h4 class="py-3 mb-2"><span class="fw-light">Assign Leave /</span> Edit </h4>
        </div>
        <div class="col-md-4 text-end">
            <a class="btn btn-info" href="{{ route('assign-leave.index') }}">Back to List</a>
        </div>
    </div>

    <!-- Edit Assigned Leave Form -->
    <div class="card">
        <div class="card-body">
            <form action="{{ route('assign-leave.update', $assignedLeave->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Leave Type -->
                <div class="mb-3">
                    <label for="leaveType" class="form-label">Leave Type</label>
                    <select name="leave_type_id" id="leaveType" class="form-select" required>
                        <option value="">Select Leave Type</option>
                        @foreach ($leaveTypes as $leaveType)
                            <option value="{{ $leaveType->id }}" 
                                {{ $assignedLeave->leave_type_id == $leaveType->id ? 'selected' : '' }}>
                                {{ $leaveType->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Employee Type -->
                <div class="mb-3">
                    <label for="employeeType" class="form-label">Employee Type</label>
                    <select name="employee_type_id" id="employeeType" class="form-select" required>
                        <option value="">Select Employee Type</option>
                        @foreach ($employeeTypes as $employeeType)
                            <option value="{{ $employeeType->id }}" 
                                {{ $assignedLeave->employee_type_id == $employeeType->id ? 'selected' : '' }}>
                                {{ $employeeType->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Department -->
                <div class="mb-3">
                    <label for="department" class="form-label">Department</label>
                    <select name="department_id" id="department" class="form-select" required>
                        <option value="">Select Department</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" 
                                {{ $assignedLeave->department_id == $department->id ? 'selected' : '' }}>
                                {{ $department->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Employment Status -->
                <div class="mb-3">
                    <label for="employmentStatus" class="form-label">Employment Status</label>
                    <select name="employment_status_id" id="employmentStatus" class="form-select" required>
                        <option value="">Select Employment Status</option>
                        @foreach ($employmentStatuses as $employmentStatus)
                            <option value="{{ $employmentStatus->id }}" 
                                {{ $assignedLeave->employment_status_id == $employmentStatus->id ? 'selected' : '' }}>
                                {{ $employmentStatus->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Number of Days -->
                <div class="mb-3">
                    <label for="numberOfDays" class="form-label">Number of Days</label>
                    <input type="number" name="number_of_days" id="numberOfDays" class="form-control" 
                           value="{{ $assignedLeave->number_of_days }}" required>
                </div>

                <!-- Period Start -->
                <div class="mb-3">
                    <label for="periodStart" class="form-label">Period Start</label>
                    <input type="date" name="period_start" id="periodStart" class="form-control" 
                           value="{{ $assignedLeave->period_start }}" required>
                </div>

                <!-- Period End -->
                <div class="mb-3">
                    <label for="periodEnd" class="form-label">Period End</label>
                    <input type="date" name="period_end" id="periodEnd" class="form-control" 
                           value="{{ $assignedLeave->period_end }}" required>
                </div>

                <button type="submit" class="btn btn-primary">Update Leave</button>
            </form>
        </div>
    </div>
</div>
@endsection
