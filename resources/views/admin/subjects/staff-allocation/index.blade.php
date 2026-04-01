@extends('layouts.admin.app')

@section('content')

<div class="container-xxl flex-grow-1 container-p-y">

    {{-- Page Title --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ url('admin/configurations') }}">
                        <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
                </li>

                <li class="breadcrumb-item">
                    <a href="{{ route('branch-semester-subjects.index') }}">Subject & Staff Allocation</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    Allocate Staffs
                </li>
            </ol>
        </nav>
        <a href="{{ route('branch-semester-subjects.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i>
            <span class="text-muted">Back</span>
        </a>

    </div>

    <div class="card">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">#</th>
                            <th width="20%">Subject Code</th>
                            <th>Subject Title</th>
                            <th>Assigned Staff</th>
                            <th width="40%">Assign Staff</th>
                        </tr>
                    </thead>

                    <tbody>

                    @foreach($subjects as $key => $row)

                        <tr>

                            <td>{{ $key + 1 }}</td>

                            <td>
                                {{ $row->subject->code ?? '-' }}
                            </td>

                            <td>
                                {{ $row->subject->title ?? '-' }}
                            </td>

                            <td>
                                <div class="assigned-staff-list" id="assigned-staff-{{ $row->id }}">
                                    @foreach($row->employeeSubjects as $staff)
                                    <span class="badge bg-label-primary me-1 mb-1 staff-chip">
                                        {{ trim($staff->employee->firstName.' '.$staff->employee->lastName) }}
                                        <button
                                            class="btn-close ms-1 remove-staff"
                                            data-id="{{ $staff->id }}"
                                            style="font-size:10px">
                                        </button>
                                    </span>
                                    @endforeach
                                </div>
                            </td>

                            <td>

                                <div class="d-flex gap-2">

                                    <select class="form-select staff-select"
                                            data-subject="{{ $row->id }}"
                                            style="width:100%">

                                        <option value="">Select Staff</option>

                                        @foreach($employees as $emp)
                                            <option value="{{ $emp->id }}">
                                                {{ $emp->staffId }} - {{ trim($emp->firstName.' '.$emp->middleName.' '.$emp->lastName) }}
                                            </option>
                                        @endforeach

                                    </select>

                                    <button class="btn btn-sm btn-primary assign-staff"
                                            data-subject="{{ $row->id }}">
                                        Assign
                                    </button>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

@endsection


@section('custom-scripts')

<script>
$(document).on('click','.remove-staff',function(){

let id = $(this).data('id');

let chip = $(this).closest('.staff-chip');

$.ajax({

url:"{{ route('subject.staff.remove') }}",

method:"POST",

data:{
id:id,
_token:"{{ csrf_token() }}"
},

success:function(res){

if(res.success){

chip.remove();

}

}

});

});
$(document).ready(function(){

    // Select2 for staff dropdown
    $('.staff-select').select2({
        width:'100%',
        placeholder:'Select Staff'
    });

});


$(document).on('click','.assign-staff',function(){

    let subject = $(this).data('subject');

    let employee = $(this)
        .closest('td')
        .find('.staff-select')
        .val();

    if(!employee){
        alert("Please select a staff first.");
        return;
    }

    $.ajax({

        url:"{{ route('subject.staff.assign') }}",

        method:"POST",

        data:{
            employee_id:employee,
            branch_semester_subject_id:subject,
            _token:"{{ csrf_token() }}"
        },

        success:function(res){

    if(res.success){

        let subjectId = subject;

        let staffName = $('.staff-select[data-subject="'+subjectId+'"] option:selected').text();

        let badge = `
<span class="badge bg-label-primary me-1 mb-1 staff-chip">
    ${staffName}
    <button class="btn-close ms-1 remove-staff"
        style="font-size:10px">
    </button>
</span>`;

        $('#assigned-staff-'+subjectId).append(badge);

        $('.staff-select[data-subject="'+subjectId+'"]').val(null).trigger('change');

    }
    else{
        alert(res.message);
    }

},

        error:function(){
            alert("Something went wrong.");
        }

    });

});

</script>

@endsection