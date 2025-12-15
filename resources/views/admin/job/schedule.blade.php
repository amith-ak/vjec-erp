@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Configuration /</span> Job / Schedule</h4>

    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Schedule Interview</h5>
        <a href="{{ route('job.candidateSchedule', $job->id) }}" class="btn btn-primary">
            Candidate Interview Schedule
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Schedule Interview</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('job.schedule.store', $job->id) }}" method="POST">
                @csrf
                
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
                    <label for="interview_mode" class="form-label">Interview Mode</label>
                    <select name="interview_mode" id="interview_mode" class="form-select" required>
                        <option value="" disabled selected>Select option</option>
                        <option value="online" {{ old('interview_mode', $schedule->interview_mode ?? '') === 'online' ? 'selected' : '' }}>Online</option>
                        <option value="offline" {{ old('interview_mode', $schedule->interview_mode ?? '') === 'offline' ? 'selected' : '' }}>Offline</option>
                    </select>
                </div>

                <div id="online_section" style="display: none;">
                    <div class="mb-3">
                        <label for="link" class="form-label">Google Meet Link</label>
                        <input type="url" name="link" id="link" class="form-control" value="{{ old('link', $schedule->link ?? '') }}">
                    </div>
                </div>

                <div id="offline_section" style="display: none;">
                    <div class="mb-3">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" name="location" id="location" class="form-control" value="{{ old('location', $schedule->location ?? '') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="duration" class="form-label">Duration per Candidate (in minutes)</label>
                    <input type="number" name="duration" id="duration" class="form-control" value="{{ old('duration', $schedule->duration ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label for="break_after_candidates" class="form-label">Break After Every (Number of Candidates)</label>
                    <input type="number" name="break_after_candidates" id="break_after_candidates" class="form-control" value="{{ old('break_after_candidates', $schedule->break_after_candidates ?? '') }}" min="1" required>
                </div>

                <div class="mb-3">
                    <label for="break_duration" class="form-label">Break Duration (in Minutes)</label>
                    <input type="number" name="break_duration" id="break_duration" class="form-control" value="{{ old('break_duration', $schedule->break_duration ?? '') }}" min="1" required>
                </div>

                <!-- Interview Slots -->
                <div id="interview_slots">
                    @forelse ($slots as $slot)
                        <div class="interview_slot">
                            <div class="mb-3">
                                <label class="form-label">Interview Date</label>
                                <input type="date" name="interview_date[]" class="form-control" value="{{ old('interview_date.' . $loop->index, $slot->interview_date) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Start Time</label>
                                <input type="time" name="from_time[]" class="form-control" value="{{ old('from_time.' . $loop->index, $slot->from_time) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">End Time</label>
                                <input type="time" name="to_time[]" class="form-control" value="{{ old('to_time.' . $loop->index, $slot->to_time) }}" required>
                            </div>

                            <button type="button" class="btn btn-danger btn-sm delete_slot">Delete</button>
                        </div>
                    @empty
                        <div class="interview_slot">
                            <div class="mb-3">
                                <label class="form-label">Interview Date</label>
                                <input type="date" name="interview_date[]" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Start Time</label>
                                <input type="time" name="from_time[]" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">End Time</label>
                                <input type="time" name="to_time[]" class="form-control" required>
                            </div>
                        </div>
                    @endforelse
                </div>

                <button type="button" class="btn btn-info" id="add_interview_slot">Add Another Interview Slot</button>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="scheduled" {{ old('status', $schedule->status ?? '') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                        <option value="completed" {{ old('status', $schedule->status ?? '') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="canceled" {{ old('status', $schedule->status ?? '') === 'canceled' ? 'selected' : '' }}>Canceled</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">SAVE</button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('custom-scripts') 
<script>
document.addEventListener('DOMContentLoaded', function () {
    function toggleInterviewMode() {
        const mode = document.getElementById('interview_mode').value;
        document.getElementById('online_section').style.display = mode === 'online' ? 'block' : 'none';
        document.getElementById('offline_section').style.display = mode === 'offline' ? 'block' : 'none';
    }

    document.getElementById('interview_mode').addEventListener('change', toggleInterviewMode);
    toggleInterviewMode(); 

    document.getElementById('add_interview_slot').addEventListener('click', function () {
        const interviewSlots = document.getElementById('interview_slots');
        const newSlot = document.createElement('div');
        newSlot.classList.add('interview_slot');
        newSlot.innerHTML = `
            <div class="mb-3">
                <label class="form-label">Interview Date</label>
                <input type="date" name="interview_date[]" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Start Time</label>
                <input type="time" name="from_time[]" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">End Time</label>
                <input type="time" name="to_time[]" class="form-control" required>
            </div>
            <button type="button" class="btn btn-danger btn-sm delete_slot">Delete</button>
        `;
        interviewSlots.appendChild(newSlot);
    });

    document.getElementById('interview_slots').addEventListener('click', function (e) {
        if (e.target.classList.contains('delete_slot')) {
            e.target.closest('.interview_slot').remove();
        }
    });
});
</script>
@endsection
