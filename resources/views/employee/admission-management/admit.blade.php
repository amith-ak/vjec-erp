@extends('layouts.employee.app')

@section('content')
<div class="container mt-4">
    <h4 class="mb-4">Admit Student: {{ $enquiree->name }}</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admission-management.store', $enquiree->id) }}" enctype="multipart/form-data">
        @csrf

        <div class="row mb-4">
            <div class="col-md-4">
                <label class="form-label">Admission Category</label>
                <select name="admission_category" class="form-control" required>
                    <option value="">-- Select Category --</option>
                    <option value="B.Tech Government Quota">B.Tech Government Quota</option>
                    <option value="B.Tech Management Quota">B.Tech Management Quota</option>
                    <option value="B.Tech NRI Quota">B.Tech NRI Quota</option>
                    <option value="B.Tech Lateral Entry">B.Tech Lateral Entry</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Branch</label>
                <select name="branch" class="form-control" required>
                    <option value="">-- Select Branch --</option>
                    <option value="Computer Science & Engineering">Computer Science & Engineering</option>
                    <option value="Electronics & Communication">Electronics & Communication</option>
                    <option value="Electrical & Electronics">Electrical & Electronics</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Admission Number</label>
                <input type="text" name="admission_number" class="form-control" 
                    value="{{ old('admission_number', str_pad(App\Models\AdmissionEnquiry::max('id') + 1, 4, '0', STR_PAD_LEFT)) }}" 
                    required>
            </div>
        </div>

        <h5 class="mb-3">Certificates Submitted</h5>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Certificate Name</th>
                        <th>Original</th>
                        <th>Copy</th>
                        <th>Upload</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($certificateList as $index => $certName)
                        @php
                            $hasCert = isset($submittedCerts[$certName]) && $submittedCerts[$certName] !== '0';
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $certName)) }}</td>

                            <td class="text-center">
                                <input type="checkbox" name="certificate_original[{{ $certName }}]" {{ $hasCert ? 'checked' : '' }}>
                            </td>

                            <td class="text-center">
                                <input type="checkbox" name="certificate_copy[{{ $certName }}]" {{ $hasCert ? 'checked' : '' }}>
                            </td>

                            <td>
                                <input type="file" name="certificate_file[{{ $certName }}]" class="form-control form-control-sm">
                                @if($hasCert)
                                    <small class="text-success">Already Uploaded</small>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <button type="submit" class="btn btn-success mt-4">Confirm Admission</button>
    </form>
</div>
@endsection
