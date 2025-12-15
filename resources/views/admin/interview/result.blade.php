@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <!-- Horizontal Navigation Bar -->
    <div class="row mb-3">
        <div class="col-12">
            <nav class="nav nav-pills nav-fill">
            <button class="nav-link" onclick="window.location.href='{{ route('interview.index', ['job' => $jobId]) }}';">Interview Board</button>
                <button class="nav-link" onclick="window.location.href='#';">Selection Criteria</button>
                <button class="nav-link active" onclick="window.location.href='#';">Result</button>
            </nav>
        </div>
    </div>

    <!-- Page Title and Add Button -->
    <div class="row">
        <div class="col-md-6">
            <h4 class="py-3 mb-2"><span class="fw-light">VJEC / Configuration /</span> Interview Result</h4>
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
            <h5>Interview Result</h5>
            <div class="card-header d-flex justify-content-between align-items-center">
   
    <div>
        <a href="{{ route('interview.results.export') }}" class="btn btn-success btn-sm">
            <i class="fas fa-file-excel"></i> Export to CSV
        </a>
    </div>
</div>

        </div>
        
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Sl. No</th>
                            <th>Employee Name</th>
                            <th>Employee Designation</th>
                            <th>Employee Type</th>
                            <th>Department</th>
                            <th>Status</th>
                            <th>Score</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($candidates as $candidate)
                            <tr>
                                <td>{{ $loop->iteration + ($candidates->currentPage() - 1) * $candidates->perPage() }}</td>
                                <td>{{ $candidate->firstName }} {{ $candidate->lastName }}</td>
                                <td>{{ $candidate->email }}</td>
                                <td>{{ $candidate->phone }}</td>
                                <td>{{ optional($candidate->viewDepartment)->title }}</td>
                                <td>
                                    @if ($candidate->isShortListed == 1)
                                        Shortlisted
                                    @elseif ($candidate->isShortListed == 0)
                                         Not Reviewed
                                    @elseif ($candidate->isShortListed == -1)
                                         Not Shortlisted
                                    @elseif ($candidate->isShortListed == 2)
                                         Offer Letter Sent
                                    @elseif ($candidate->isShortListed == 3)
                                         Offer Accepted
                                     @elseif ($candidate->isShortListed ==-2)
                                         Offer Rejected                                        
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>{{ $candidate->score }}</td>
                                <td>
                                    <form action="{{ route('send.offer', $candidate->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Send Offer to Candidate">
                                            <i class="fas fa-paper-plane"></i> Send Offer
                                        </button>
                                    </form>

                                    <!-- Use an anchor tag to open the offer in a new tab with appropriate icon -->
                                    <form action="{{ route('view.offer', $candidate->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-info btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="View Offer Letter">
                                            <i class="fas fa-eye"></i> View Offer
                                        </button>
                                    </form>
                                </td>


                                
                                   
                                

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination Links -->
            <div class="pagination-container">
                {{ $candidates->links() }} <!-- Pagination controls -->
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function () {
        // Initialize Bootstrap tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();
    });
</script>
@endsection
