@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Configuration / Candidate </span> / Interview Schedules</h4>

    <div class="card">
            <div class="card-header d-flex align-items-center">
                <h5 class="card-title mb-0">Interview Schedules</h5>

                <a href="{{ route('job.candidate.sendEmailReminder', ['id' => $id]) }}" class="btn btn-primary ms-auto mb-3">
                    Send Email reminder
                </a>

                <a href="{{ route('job.candidateSchedule.export', ['id' => $id]) }}" class="btn btn-success ms-auto mb-3">
                    Download as Excel
                </a>
            </div>


        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th class="fw-bold">SL No.</th>
                        <th class="fw-bold">Candidate Name</th>
                        <th class="fw-bold">Interview Date</th>
                        <th class="fw-bold">Interview Time</th>
                        <th class="fw-bold">Duration (mins)</th>
                        <th class="fw-bold">Phone</th>
                        <th class="fw-bold"> Email Status</th>
                        <th class="fw-bold">Mode</th>
                        <th class="fw-bold">Location/Link</th>
                        <th class="fw-bold">Remarks</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($schedules as $index => $schedule)
                    <tr>
                        <td>{{ $loop->iteration }}</td> <!-- Serial Number -->
                        <td>{{ $schedule->candidate_name }}</td>
                        <td>{{ $schedule->interview_date }}</td>
                        <td>{{ $schedule->interview_time }}</td>
                        <td>{{ $schedule->duration }}</td>
                        <td>{{ $schedule->phone }}</td>
                        <td>{{ ucfirst($schedule->email_status) }}</td>
                        <td>{{ ucfirst($schedule->mode) }}</td>
                        <td>
                            @if ($schedule->mode === 'online' && $interviewSchedule)
                                <a href="{{ $interviewSchedule->link }}" target="_blank">{{$interviewSchedule->link}}</a>
                            @else
                                {{ ucfirst($schedule->location) }}
                            @endif
                        </td>
                         <td>{{ $schedule->remarks ?? 'N/A' }}</td>
                    </tr>
                    @endforeach

                </tbody>
            </table>

            <!-- Buttons for navigating to job and other actions -->
            <div class="mt-4">
            <a href="{{ route('job.index') }}" class="btn btn-secondary">Back to Job List</a>
            </div>
        </div>
    </div>
</div>
@endsection
