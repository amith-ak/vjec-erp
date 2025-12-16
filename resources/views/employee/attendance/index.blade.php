@extends('layouts.employee.app')

@section('content')
<div class="container">
    <h4 class="mb-4">My Attendance Summary</h4>

    @if($attendances->isEmpty())
        <p class="text-muted">No attendance records found.</p>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>In Time</th>
                        <th>Out Time</th>
                        <th>Late In (min)</th>
                        <th>Early Out (min)</th>
                        <th>Total (min)</th>
                        <th>Expected (min)</th>
                        <th>Overtime</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($attendances as $attendance)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($attendance->date)->format('d-m-Y') }}</td>
                        <td>{{ $attendance->in_time ?? '-' }}</td>
                        <td>{{ $attendance->out_time ?? '-' }}</td>
                        <td>{{ $attendance->late_punchin ?? '0' }}</td>
                        <td>{{ $attendance->early_punchout ?? '0' }}</td>
                        <td>{{ $attendance->total_minutes ?? '0' }}</td>
                        <td>{{ $attendance->expected_minutes ?? '0' }}</td>
                        <td>
                            @if(($attendance->overtime_minutes ?? 0) > 0)
                                <span class="badge bg-success">{{ $attendance->overtime_minutes }}</span>
                            @else
                                <span class="badge bg-secondary">0</span>
                            @endif
                        </td>
                        <td>{{ $attendance->remarks ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $attendances->links() }}
        </div>
    @endif
</div>
@endsection
