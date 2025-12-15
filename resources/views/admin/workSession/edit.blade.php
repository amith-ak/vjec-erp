@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Configuration /</span> Work Session / Create</h4>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Create Work Session</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('work-sessions.update',$session->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input name = "_method" type="hidden" value="PUT">
              
                @if ($errors->any())
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <strong>Whoops!</strong> Please fix the following errors:
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <div class="mb-3">
                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" value="{{$session->title }}" required>
                </div>
                <div class="mb-3">
                    <label for="inTime" class="form-label">In-Time <span class="text-danger">*</span></label>
                    <input type="time" class="form-control" id="inTime" name="inTime" value="{{ Carbon\Carbon::parse($session->inTime)->format('H:i') }}" required>
                </div>
                <div class="mb-3">
                    <label for="outTime" class="form-label">Out-Time <span class="text-danger">*</span></label>
                    <input type="time" class="form-control" id="outTime" name="outTime" value="{{ Carbon\Carbon::parse($session->outTime)->format('H:i') }}" required>
                </div>
                <div class="mb-3">
                    <label for="halfdayTime" class="form-label">Morning session end time <span class="text-danger">*</span></label>
                    <input type="time" class="form-control" id="halfdayTime" name="halfdayTime" value="{{ Carbon\Carbon::parse($session->halfDay)->format('H:i') }}" required>
                </div>
                <div class="mb-3">
                    <label for="afternoonstartTime" class="form-label">Afternoon session start time <span class="text-danger">*</span></label>
                    <input type="time" class="form-control" id="afternoonstartTime" name="afternoonstartTime" value="{{ Carbon\Carbon::parse($session->afternoonstartTime)->format('H:i') }}" required>
                </div>
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('leave-set-title.index') }}" class="btn btn-secondary">CANCEL</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('custom-scripts')
<script>
    // Example custom script for client-side validation
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('form');
        const inTime = document.getElementById('inTime');
        const outTime = document.getElementById('outTime');

        form.addEventListener('submit', function (e) {
            if (inTime.value >= outTime.value) {
                e.preventDefault();
                alert('Out-Time must be later than In-Time.');
            }
        });
    });
</script>
@endsection
