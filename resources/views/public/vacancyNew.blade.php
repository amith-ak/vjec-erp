@extends('layouts.public.app')

@section('content')
<style>
    body {
        background: linear-gradient(to right, #4e54c8, #8f94fb);
        color: #fff;
    }

    .container {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    h1 {
        color: #4e54c8;
        font-weight: bold;
    }

    .card {
        border: none;
        border-radius: 15px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }

    .card-title {
        font-size: 1.25rem;
        font-weight: bold;
    }

    .card-footer {
        background: #f7f7f7;
        border-top: none;
        border-radius: 0 0 15px 15px;
    }

    .btn-primary {
        background-color: #4e54c8;
        border: none;
    }

    .btn-primary:hover {
        background-color: #6a71d8;
    }
</style>

<div class="container py-4">
    <h1 class="my-4 text-center">Job Vacancies</h1>

    <div class="row">
        @foreach ($jobs as $job)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title text-primary">{{ $job->designation->title ?? 'N/A' }}</h5>
                        <p class="card-text">
                            <strong>Department:</strong> {{ $job->department->title ?? 'N/A' }}<br>
                            <strong>Qualifications:</strong> {{ $job->qualifications->title ?? 'N/A' }}<br>
                            <strong>Employment Status:</strong> {{ $job->employmentStatus->title ?? 'N/A' }}<br>
                            <strong>Vacancies:</strong> {{ $job->vacancy_count ?? 'N/A' }}<br>
                            <strong>Payscale:</strong> {{ $job->payscale ?? 'N/A' }}<br>
                            <strong>School:</strong> {{ $job->school ?? 'N/A' }}<br>
                            <strong>Description:</strong> {{ $job->description ?? 'N/A' }}<br>
                        </p>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <div>
                            <a href="{{  route('vacancies.step1', $job->id) }}" class="btn btn-sm btn-primary">Apply</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
