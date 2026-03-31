@extends('layouts.employee.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Admission/</span>Admission Management 
    </h4>
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    


    <div class="card">
        <div class="card-body">
            {{--  FILTER FORM --}}
            <form method="GET" action="{{ route('employee.admission-management.index') }}" class="row gy-2 gx-3 align-items-center mb-4">

                {{-- Course --}}
                <div class="col-md-3">
                    <label for="course" class="form-label">Course</label>
                    <select name="course" class="form-select">
                        <option value="">-- Select Course --</option>
                        <option value="B.Tech">B.Tech</option>
                        <option value="M.Tech">M.Tech</option>
                        <option value="MBA">MBA</option>
                    </select>
                </div>

                {{-- Admission Category --}}
                <div class="col-md-3">
                    <label for="admission_category" class="form-label">Admission Category</label>
                    <select name="admission_category" class="form-select">
                        <option value="">-- Select Category --</option>
                        @foreach($admission_categories as $category)
                            <option value="{{ $category->id }}">{{ $category->title }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Application Status --}}
                <div class="col-md-3">
                    <label class="form-label">Application Status</label>
                    <select name="application_status" class="form-select">
                        <option value="">-- Select Status --</option>
                        <option value="SAVED">SAVED</option>
                        <option value="SUBMITTED">SUBMITTED</option>
                        <option value="VERIFIED">VERIFIED</option>
                    </select>
                </div>

                {{-- Date From --}}
                <div class="col-md-3">
                    <label class="form-label">From Date</label>
                    <input type="date" name="from_date" class="form-control">
                </div>

                {{-- Date To --}}
                <div class="col-md-3">
                    <label class="form-label">To Date</label>
                    <input type="date" name="to_date" class="form-control">
                </div>

                {{-- Application ID --}}
                <div class="col-md-3">
                    <label class="form-label">Application ID</label>
                    <input type="text" name="applicant_id" class="form-control">
                </div>

                {{-- Religion --}}
                <div class="col-md-3">
                    <label class="form-label">Religion</label>
                    <input type="text" name="religion" class="form-control">
                </div>

                {{-- Caste --}}
                <div class="col-md-3">
                    <label class="form-label">Caste</label>
                    <input type="text" name="caste" class="form-control">
                </div>

                {{-- Caste Category --}}
                <div class="col-md-3">
                    <label class="form-label">Caste Category</label>
                    <select name="caste_category" class="form-select">
                        <option value="">-- Select --</option>
                        <option value="SC">SC</option>
                        <option value="ST">ST</option>
                        <option value="OBC">OBC</option>
                        <option value="GENERAL">GENERAL</option>
                    </select>
                </div>

                        {{-- Parish --}}
                        <div class="col-md-3">
                            <label class="form-label">Parish</label>
                            <input type="text" name="parish" class="form-control" value="{{ request('parish') }}">
                        </div>

                        {{-- Diosis --}}
                        <div class="col-md-3">
                            <label class="form-label">Diosis</label>
                            <input type="text" name="diosis" class="form-control" value="{{ request('diosis') }}">
                        </div>

                        {{-- Branch --}}
                        <div class="col-md-3">
                            <label class="form-label">Branch</label>
                            <select name="branchId" class="form-select">
                                <option value="">-- Select Branch --</option>
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ request('branchId') == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Marks (Min - Max) --}}
                        <div class="col-md-3">
                            <label class="form-label">Marks (Min - Max)</label>
                            <div class="d-flex">
                                <input type="number" name="marks_min" class="form-control me-2" placeholder="Min" value="{{ request('marks_min') }}">
                                <input type="number" name="marks_max" class="form-control" placeholder="Max" value="{{ request('marks_max') }}">
                            </div>
                        </div>
                        {{--gender--}}
                        <div class="col-md-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">-- Select Gender --</option>
                                <option value="Male" {{ request('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ request('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ request('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        {{-- Admission Status --}}
                        <div class="col-md-3">
                        <label class="form-label">Admission Status</label>
                        <select name="admission_status" class="form-select">
                            <option value="">-- Select Status --</option>
                            <option value="PENDING" {{ request('admission_status') == 'PENDING' ? 'selected' : '' }}>Pending</option>
                            <option value="ADMITTED" {{ request('admission_status') == 'ADMITTED' ? 'selected' : '' }}>Admitted</option>
                            <option value="REJECTED" {{ request('admission_status') == 'REJECTED' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>


                        {{-- PCM Marks --}}
                       <div class="col-md-3">
                        <label class="form-label">PCM Min Marks</label>
                        <input type="number" name="pcm_min" class="form-control" value="{{ request('pcm_min') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">PCM Max Marks</label>
                        <input type="number" name="pcm_max" class="form-control" value="{{ request('pcm_max') }}">
                    </div>

    


                        {{-- Exam Board --}}
                        <div class="col-md-3">
                        <label class="form-label">Exam Board</label>
                        <input type="text" name="university" class="form-control" value="{{ request('university') }}">
                    </div>
                    {{-- Entrance Mark Filter --}}
                    <div class="col-md-3">
                        <label class="form-label">Entrance Type</label>
                        <select name="entrance_type" class="form-select">
                            <option value="">-- Select --</option>
                            <option value="KEAM" {{ request('entrance_type') == 'KEAM' ? 'selected' : '' }}>KEAM</option>
                            <option value="JEE" {{ request('entrance_type') == 'JEE' ? 'selected' : '' }}>JEE</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Minimum Mark</label>
                        <input type="number" name="entrance_mark_min" class="form-control" value="{{ request('entrance_mark_min') }}">
                    </div>



                {{-- Submit Button --}}
                <div class="col-md-3 align-self-end">
                    <button type="submit" class="btn btn-primary">Go</button>
                </div>

            </form>

            {{--  Table Placeholder --}}
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Applicant ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Application Status</th>
                            <th>Admission Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($admissions as $admission)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $admission->applicantId }}</td>
                                <td>{{ $admission->name }}</td>
                                <td>{{ $admission->email }}</td>
                                <td>{{ $admission->applicationStatus }}</td>
                                <td>{{ $admission->admissionStatus }}</td>
                                <td>
                                    <a href="{{ route('admission-management.show', $admission->id) }}" class="btn btn-sm btn-info">View</a>
                                    <a href="{{ route('admission-management.print', $admission->id) }}" class="btn btn-sm btn-secondary">Print</a>
                                    <a href="{{ route('admission-management.admit', $admission->id) }}" class="btn btn-sm btn-success">Admit</a>
                                   @if($admission->admissionStatus === 'admitted' && $admission->admission)
                                        <a href="{{ route('admission-management.change-quota', $admission->id) }}" class="btn btn-sm btn-warning">
                                            Change Quota
                                        </a>
                                    @endif
                                    @if($admission->admissionStatus === 'admitted')
                                        <button type="button" class="btn btn-sm btn-danger" onclick="showCancelModal({{ $admission->id }})">
                                            Cancel Admission
                                        </button>
                                    @endif






                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection
@if(session('success'))
<script>
    Swal.fire({
        title: 'Success!',
        text: '{{ session('success') }}',
        icon: 'success',
        confirmButtonText: 'OK'
    });
</script>
@endif
<!-- Modal Markup -->
<div class="modal fade" style="display: none;" id="cancelModal" tabindex="-1" aria-hidden="true"  data-bs-backdrop="static">
  <div class="modal-dialog">
    <form id="cancelForm" method="POST" action="">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="cancelModalLabel">Cancel Admission</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <p><strong>Are you sure you want to cancel this admission?</strong></p>

          <div class="mb-3">
            <label for="reason_id" class="form-label">Select Reason</label>
            <select class="form-select" name="reason_id" id="reason_id" required>
              <option value="">-- Select a Reason --</option>
              @foreach ($cancellationReasons as $reason)
                <option value="{{ $reason->id }}">{{ $reason->reason }}</option>
              @endforeach
             <option value="other">Other</option>
            </select>
          </div>

          <div class="mb-3 d-none" id="customReasonDiv">
            <label for="custom_reason" class="form-label">Custom Reason</label>
            <input type="text" class="form-control" name="custom_reason" id="custom_reason" placeholder="Type your reason...">
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-danger">Yes, Cancel It</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No, Keep It</button>
        </div>
      </div>
    </form>
  </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const reasonSelect = document.getElementById('reason_id');
        const customReasonDiv = document.getElementById('customReasonDiv');
        const customReasonInput = document.getElementById('custom_reason');

        reasonSelect.addEventListener('change', function () {
            if (this.value === 'other') {
                customReasonDiv.classList.remove('d-none');
                customReasonInput.required = true;
            } else {
                customReasonDiv.classList.add('d-none');
                customReasonInput.required = false;
            }
        });
    });

    // Trigger modal and set form action dynamically
    function showCancelModal(applicantId) {
        const form = document.getElementById('cancelForm');
        form.action = `/employee/admission-management/${applicantId}/cancel`;
        const modal = new bootstrap.Modal(document.getElementById('cancelModal'));
        modal.show();
    }
</script>


