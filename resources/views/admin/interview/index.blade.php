@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
 <!-- Page Title and Add Button -->
   <div class="row">
        <div class="col-md-6">
            <h4 class="py-3 mb-2"><span class="fw-light">VJEC / Configuration /Job Vacancies/</span> Interview</h4>
        </div>
    </div>

    <!-- Horizontal Navigation Bar -->
    <div class="row mb-3">
        <div class="col-12">
            <nav class="nav nav-pills nav-fill">
                <button class="nav-link active" onclick="window.location.href='#';">Interview Board</button>
                <button class="nav-link" onclick="window.location.href='#';">Selection Criteria</button>
                <button class="nav-link" onclick="window.location.href='{{ route('interview.result', ['jobId' => $job]) }}';">Result</button>

            </nav>

        </div>
    </div>


    <!-- Success and Error Messages -->
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5>Interview Board</h5>
            <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                Add New
            </button>
        </div>
        
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Sl. No</th>
                            <th>Employee Name</th>
                            <th>Employee Designation</th>
                            <th>Employee Type</th>
                            <th>Department</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($interviewBoards as $index => $board)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $board->employee_name }}</td>
                                <td>{{ $board->employee_designation }}</td>
                                <td>{{ $board->employee_type }}</td>
                                <td>{{ $board->department }}</td>
                                <td>
                                <form action="{{ route('interview.destroy', $board->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this entry?')">
                                    @csrf
                                    @method('DELETE') <!-- This spoofs the DELETE method -->
                                    <input type="hidden" name="job_id" value="{{ $job }}">
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No records found</td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-labelledby="addEmployeeModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="addEmployeeForm" action="{{ route('interview.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="addEmployeeModalLabel">Add New Employee</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="user_id" class="form-label">Employee Name</label>
                            <select class="form-select" id="user_id" name="user_id" required>
                                <option value="">Select Name</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}">
                                        {{ $user->name }} 
                                        @if ($user->viewEmployee && $user->viewEmployee->viewDepartment)
                                            ({{ $user->viewEmployee->viewDepartment->title }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <input type="hidden" name="job_id" value="{{ $job}}">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
