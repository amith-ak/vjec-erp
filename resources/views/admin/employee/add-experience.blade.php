@extends('layouts.admin.app')
@section('content')

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">VJEC /</span> {{$employee->firstName}}@if($employee->middleName)&nbsp;{{$employee->middleName}} @endif @if($employee->lastName)&nbsp;{{$employee->lastName}} @endif/ Experience / Create</h4>
   
        <form method="POST" action="{{ route('employeeExperience.store') }}" enctype="multipart/form-data">
            @csrf
            <div id="dynamic-forms-container">
                <!-- Dynamic Forms -->
                <div class="form-session">
                    <h4>Experience Session #<span class="form-count">1</span></h4>
                    <div class="row">
                    <div class="col-sm-6 mb-3">
                        <input type="hidden" name="employeeId" value="{{$employee->id}}">
                        <label for="organization_1" class="form-label">Organization</label>
                        <input type="text" name="forms[0][organization]" id="organization_1" class="form-control">
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="job_position_1" class="form-label">Job Position</label>
                        <input type="text" name="forms[0][job_position]" id="job_position_1" class="form-control">
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="employment_nature_1" class="form-label">Employment Nature</label>
                        <select name="forms[0][employment_nature]" id="employment_nature_1" class="form-select">
                            <option value="" selected disabled>Select Employment Nature</option>
                            <option value="Regular">Regular</option>
                            <option value="Contractual">Contractual</option>
                            <option value="Freelance">Freelance</option>
                            <option value="Stipend">Stipend</option>
                        </select>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="duty_nature_1" class="form-label">Duty Nature</label>
                        <select name="forms[0][duty_nature]" id="duty_nature_1" class="form-select">
                            <option value="" selected disabled>Select Duty Nature</option>
                            <option value="Administrative">Administrative</option>
                            <option value="Technical">Technical</option>
                            <option value="Supervisory">Supervisory</option>
                            <option value="Operational">Operational</option>
                            <option value="Teaching">Teaching</option>
                        </select>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="period_from_1" class="form-label">Period From</label>
                        <input type="date" name="forms[0][period_from]" id="period_from_1" class="form-control">
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="period_to_1" class="form-label">Period To</label>
                        <input type="date" name="forms[0][period_to]" id="period_to_1" class="form-control">
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="status_1" class="form-label">Status</label>
                       
                        <select name="forms[0][status]" id="status_1" class="form-select">
                            <option value="" selected disabled>Select status</option>
                            <option value="Ongoing">Ongoing</option>
                            <option value="Transferred">Transferred</option>
                            
                        </select>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="certificate_1" class="form-label">Certificate</label>
                        <input type="file" name="forms[0][certificate]" id="certificate_1" class="form-control">
                    </div>
                    </div>
                </div>
            </div>
            <button type="button" id="add-form" class="btn btn-primary">Add New Form</button>
            <button type="submit" class="btn btn-success">Submit</button>
               </form>
    </div>
    @endsection
@section('custom-scripts')
<script>
        let formCount = 1;

        document.getElementById('add-form').addEventListener('click', () => {
            formCount++;
            const container = document.getElementById('dynamic-forms-container');
            const newForm = `
                <div class="form-session">
                    <h4>Experience Session #<span class="form-count">${formCount}</span></h4>
                     <div class="row">
                   
                    <div class="col-sm-6 mb-3">
                        <label for="organization_${formCount}" class="form-label">Organization</label>
                        <input type="text" name="forms[${formCount -1}][organization]" id="organization_${formCount}" class="form-control">
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="job_position_${formCount}" class="form-label">Job Position</label>
                        <input type="text" name="forms[${formCount - 1}][job_position]" id="job_position_${formCount}" class="form-control">
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="employment_nature_${formCount}" class="form-label">Employment Nature</label>
                         <select name="forms[${formCount - 1}][employment_nature]" id="employment_nature_${formCount}" class="form-select">
                            <option value="" selected disabled>Select Employment Nature</option>
                            <option value="Regular">Regular</option>
                            <option value="Contractual">Contractual</option>
                            <option value="Freelance">Freelance</option>
                            <option value="Stipend">Stipend</option>
                        </select>
                        </div>
                    <div class="col-sm-6 mb-3">
                        <label for="duty_nature_${formCount}" class="form-label">Duty Nature</label>
                        <select name="forms[${formCount - 1}][duty_nature]" id="duty_nature_${formCount}" class="form-select">
                            <option value="" selected disabled>Select Duty Nature</option>
                            <option value="Administrative">Administrative</option>
                            <option value="Technical">Technical</option>
                            <option value="Supervisory">Supervisory</option>
                            <option value="Operational">Operational</option>
                            <option value="Teaching">Teaching</option>
                        </select>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="period_from_${formCount}" class="form-label">Period From</label>
                        <input type="date" name="forms[${formCount - 1}][period_from]" id="period_from_${formCount}" class="form-control">
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="period_to_${formCount}" class="form-label">Period To</label>
                        <input type="date" name="forms[${formCount - 1}][period_to]" id="period_to_${formCount}" class="form-control">
                    </div>
                    <div class="col-sm-6 mb-3">
                        <label for="status_${formCount}" class="form-label">Status</label>
                        <select name="forms[${formCount - 1}][status]" id="status_${formCount}" class="form-select">
                            <option value="" selected disabled>Select status</option>
                            <option value="Ongoing">Ongoing</option>
                            <option value="Transferred">Transferred</option>
                            
                        </select>
                        </div>
                    <div class="col-sm-6 mb-3">
                        <label for="certificate_${formCount}" class="form-label">Certificate</label>
                        <input type="file" name="forms[${formCount - 1}][certificate]" id="certificate_${formCount}" class="form-control">
                    </div>
                     </div>
                    <button type="button" class="btn btn-danger remove-form" id="remove_${formCount}">Remove</button>
                  

                </div>
            `;
            container.insertAdjacentHTML('beforeend', newForm);
            attachRemoveEvent();
        });
        // Function to attach remove event
        function attachRemoveEvent() {
            document.querySelectorAll('.remove-form').forEach(button => {
                button.addEventListener('click', function () {
                    this.parentElement.remove();
                });
            });
        }

        // Attach the remove event to the initial form
        attachRemoveEvent();
    </script>
    @endsection
