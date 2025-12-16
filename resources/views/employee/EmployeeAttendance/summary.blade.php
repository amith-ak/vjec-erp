@extends('layouts.employee.app')

@section('content')
<div class="container mt-4">
    <h4>Today's Attendance Summary</h4>

    <div class="card mt-3">
        <div class="card-body">
            <p><strong>Employee Name:</strong> {{ $employee->name }}</p>
            <p><strong>Staff ID Prefix:</strong> {{ $employee->staffId_prefix ?? 'N/A' }}</p>
            <p><strong>Date:</strong> {{ now()->toDateString() }}</p>
            <p><strong>Total Worked Minutes:</strong> {{ $workedMinutes }}</p>
            <p><strong>Overtime (mins):</strong> {{ $overtime }}</p>
            <p><strong>Undertime (mins):</strong> {{ $undertime }}</p>
        </div>
    </div>

    <div class="mt-4">
        <h5>Punch Logs:</h5>
        <ul>
            @forelse ($logsToday as $log)
                <li>{{ strtoupper($log->type) }} at {{ \Carbon\Carbon::parse($log->timestamp)->format('h:i A') }}</li>
            @empty
                <li>No logs for today.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
