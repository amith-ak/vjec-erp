@extends('layouts.employee.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <h4 class="py-3 mb-3">
        <span class="fw-light">VJEC /</span> Students / All
    </h4>

    <div class="card">
        <div class="table-responsive">
            <table id="studentTable" class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Register No</th>
                        <th>Name</th>
                        <th>Photo</th>
                        <th>Gender</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>DOB</th>
                        <th>Admission No</th>
                        <th>Address</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

</div>
@endsection

@section('custom-scripts')

<script>
$(document).ready(function () {

    $('#studentTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('students.index') }}",

        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'register_no', name: 'unRegistration_No' },
            { data: 'name', name: 'name' },
            { data: 'photo', orderable: false, searchable: false },
            { data: 'gender', name: 'gender' },
            { data: 'email', name: 'email' },
            { data: 'phone', name: 'phone' },
            { data: 'date_of_birth', name: 'date_of_birth' },
            { data: 'admission_no', name: 'admission_no' },
            { data: 'address', name: 'address_res' },
            { data: 'status', orderable: false, searchable: false },
            { data: 'action', orderable: false, searchable: false }
        ]
    });

});
</script>

@endsection
