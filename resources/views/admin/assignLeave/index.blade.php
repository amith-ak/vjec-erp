@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8">
            <h4 class="py-3 mb-2"><span class="fw-light">Assigned Leaves /</span> All </h4>
        </div>
        <div class="col-md-4">
            <a class="btn btn-info" href="{{ route('assign-leave.create') }}" style="float:right;"> Add New </a>
        </div>
    </div>

    <!-- Assigned Leaves List Table -->
    <div class="card">
        <div class="card-datatable table-responsive">
            <table id="assignedLeaveTable" class="datatables-customers table border-top">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Leave Type</th>
                        <th>Employee Type</th>
                        <th>Department</th>
                        <th>Employment Status</th>
                        <th>Count</th> <!-- New Column -->
                        <th>Status</th>
                        <th class="text-nowrap">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <!-- Add/Edit Assigned Leave Modal -->
    <div class="modal fade" id="ajaxModelexa" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modelHeading"></h4>
                </div>
                <div class="modal-body">
                    <form id="assignedLeaveForm" name="assignedLeaveForm" class="form-horizontal">
                        {{ csrf_field() }}
                        <input type="hidden" name="id" id="id">

                        <!-- Leave Type Field -->
                        <div class="form-group">
                            <label for="leave_type" class="control-label">Leave Type</label>
                            <div>
                                <select class="form-control" id="leave_type" name="leave_type" required>
                                    <option value="paid">Paid</option>
                                    <option value="non_paid">Non-Paid</option>
                                </select>
                                <span class="text-danger" id="leaveTypeError"></span>
                            </div>
                        </div>

                        <!-- Employee Type Field -->
                        <div class="form-group">
                            <label for="employee_type" class="control-label">Employee Type</label>
                            <div>
                                <select class="form-control" id="employee_type" name="employee_type" required>
                                    <option value="full_time">Full-Time</option>
                                    <option value="part_time">Part-Time</option>
                                </select>
                                <span class="text-danger" id="employeeTypeError"></span>
                            </div>
                        </div>

                        <!-- Department Field -->
                        <div class="form-group">
                            <label for="department" class="control-label">Department</label>
                            <div>
                                <select class="form-control" id="department" name="department" required>
                                    <option value="hr">HR</option>
                                    <option value="finance">Finance</option>
                                    <!-- Add more departments as necessary -->
                                </select>
                                <span class="text-danger" id="departmentError"></span>
                            </div>
                        </div>

                        <!-- Employment Status Field -->
                        <div class="form-group">
                            <label for="employment_status" class="control-label">Employment Status</label>
                            <div>
                                <select class="form-control" id="employment_status" name="employment_status" required>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                                <span class="text-danger" id="employmentStatusError"></span>
                            </div>
                        </div>

                        <!-- Number of Days Field -->
                        <div class="form-group">
                            <label for="number_of_days" class="control-label">Number of Days</label>
                            <div>
                                <input type="number" class="form-control" id="number_of_days" name="number_of_days" required>
                                <span class="text-danger" id="numberOfDaysError"></span>
                            </div>
                        </div>

                        <!-- Status Field (Active/Inactive Toggle) -->
                        <div class="form-group">
                            <label for="status" class="control-label">Status</label>
                            <div>
                                <select class="form-control" id="status" name="status" required>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                                <span class="text-danger" id="statusError"></span>
                            </div>
                        </div>

                        <br>
                        <div>
                            <button type="submit" class="btn btn-primary" id="savedata">Save Assigned Leave</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('custom-scripts')
<script type="text/javascript">
    $(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Initialize the DataTable
        var table = $('#assignedLeaveTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('assign-leave.index') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'leave_type', name: 'leave_type' },
                { data: 'employee_type', name: 'employee_type' },
                { data: 'department', name: 'department' },
                { data: 'employment_status', name: 'employment_status' },
                { data: 'number_of_days', name: 'number_of_days' }, // New Column
                { data: 'status', name: 'status' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });

        // Handle Save/Update functionality
        $('#savedata').click(function (e) {
            e.preventDefault();
            $(this).html('Saving...');

            $.ajax({
                data: $('#assignedLeaveForm').serialize(),
                url: "{{ route('assign-leave.store') }}",
                type: "POST",
                dataType: 'json',
                success: function (data) {
                    $('#assignedLeaveForm').trigger("reset");
                    $('#ajaxModelexa').modal('hide');
                    table.draw();
                    $('#savedata').html('Save Assigned Leave');
                },
                error: function (data) {
                    if (data.status === 422) {
                        const errors = data.responseJSON.errors;
                        for (const [key, value] of Object.entries(errors)) {
                            $(`#${key}Error`).text(value[0]);
                        }
                    } else {
                        console.log('Error:', data);
                    }
                    $('#savedata').html('Save Assigned Leave');
                }
            });
        });
    });
</script>
@endsection
