@extends('layouts.admin.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Punch In / Punch Out</h4>
        <a href="{{ url('/employee/employee-attendance/summary') }}" class="btn btn-outline-secondary">
            Summary
        </a>
    </div>

    {{-- Flash Message --}}
    @if (session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    {{-- Single Smart Button --}}
    <form action="{{ route('employee-attendance.punch') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary mb-3">
            Punch
        </button>
    </form>

    {{-- Today's Punch Records --}}
    <div class="card">
        <div class="card-header"><strong>Today's Punch Records</strong></div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Type</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logsToday as $log)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if ($log->type === 'in')
                                    <span class="badge bg-success" style="padding: 0.35rem 1.1rem;">IN</span>
                                @else
                                    <span class="badge bg-danger" style="padding: 0.35rem 0.75rem;">OUT</span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($log->timestamp)->format('h:i A') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">No punches yet today.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
