@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">VJEC /</span> {{$employee->firstName}}@if($employee->middleName)&nbsp;{{$employee->middleName}} @endif @if($employee->lastName)&nbsp;{{$employee->lastName}} @endif/ Experience / Create</h4>
    <style>
        .field-row {
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
        }

        .field-row:nth-child(odd) {
            background-color: #f9f9f9; /* Light Gray for Odd Rows */
        }

        .field-row:nth-child(even) {
            background-color: #e9f7ff; /* Light Blue for Even Rows */
        }


    </style>
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Create Experience Details </h5>
        </div>
        <div class="card-body">
            <form method="post" id="dynamic_form">
                @csrf
                <input type="hidden" name="employeeId" value="{{ $employee->id }}">

                <span id="result"></span>
                <div id="dynamicFieldContainer">
                    <!-- Dynamic Fields will be appended here -->
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <!-- <input type="submit" name="save" id="save" class="btn btn-primary" value="Save" style="background-color:blue!important;" />
                            -->
                            <button type="submit" name="save" id="save" class="btn btn-primary"> SAVE</button>
                
                    </div>
                    <div class="col-md-4"></div>
                    <div class="col-md-4">
                        <button type="button" name="add" id="add" class="btn btn-info"><i class="fa fa-plus"></i> </button>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-4">
                        </div>
                    <div class="col-md-4"></div>
                    <div class="col-md-4">
                        <div id="buttonDiv">
                            
                        </div>
                        
                    </div>
                </div>
            </form>
              
          
        </div>
    </div>
</div>
@endsection
@section('custom-scripts')
<script>
   function updateShades() {
    $('#dynamicFieldContainer .field-row').each(function(index) {
        if (index % 2 === 0) {
            $(this).css('background-color', '#f9f9f9'); // Light Gray
        } else {
            $(this).css('background-color', '#e9f7ff'); // Light Blue
        }
    });
}

$(document).on('click', '.remove', function() {
    var button_id = $(this).attr('id');
    $('#fieldDiv' + button_id).remove();
    updateShades();
});

    $(document).on('change', 'input[name="period_from[]"], input[name="period_to[]"]', function () {
    let periodFrom = $(this).closest('.row').find('input[name="period_from[]"]').val();
    let periodTo = $(this).closest('.row').find('input[name="period_to[]"]').val();
    if (periodTo && periodFrom && new Date(periodTo) < new Date(periodFrom)) {
        alert('Period To must be greater than Period From');
        $(this).val('');
    }
});
    $(document).ready(function() {
        var count = 1;
        dynamic_field(count);

        function dynamic_field(number) {
            var html = '<div class="row" id="fieldDiv' + number + '">';
            
            // Organization Field
            html += '<div class="col-md-6 mb-3"><label>Organization</label><input type="text" class="form-control" name="organization[]" placeholder="Organization Name"></div>';
            
            
            html += '<div class="col-md-6 mb-3"><label>Job Position</label><input type="text" class="form-control" name="job_position[]" placeholder="Job Position"></div>';
            html += '<div class="col-md-6 mb-3"><label>Nature of Employment</label><select id="employmentNature" class="select2 form-select" data-style="btn-transparent" data-icon-base="ti" data-tick-icon="ti-check text-white" name="employmentNature[]"><option value="" @if(old('employmentNature') == "") selected @endif>Select one</option>@foreach(['Regular', 'Contractual ', 'Freelance ', 'Stipend ', 'Project'] as $employmentNature)<option value="{{ $employmentNature }}" @if (old('employmentNature') == $employmentNature) selected @endif>{{ ucfirst($employmentNature) }} based</option>@endforeach</select></div>';
            html += '<div class="col-md-6 mb-3"><label>Nature of Duties</label> <select id="dutyNature" class="select2 form-select" data-style="btn-transparent" data-icon-base="ti" data-tick-icon="ti-check text-white" name="dutyNature[]"><option value="" @if(old('dutyNature') == "") selected @endif>Select one</option>@foreach(['Administrative', 'Technical ', 'Supervisory ', 'Operational ', 'Teaching'] as $dutyNature)<option value="{{ $dutyNature }}" @if (old('dutyNature') == $dutyNature) selected @endif>{{ ucfirst($dutyNature) }} Duties</option>@endforeach</select></div>';
            html += '<div class="col-md-6 mb-3"><label>Period From</label><input type="date" class="form-control" name="period_from[]"></div>';    
            
            html += '<div class="col-md-6 mb-3"><label>Period To</label><input type="date" class="form-control" name="period_to[]"></div>';
            html += '<div class="col-md-6 mb-3"><label>Status</label><select class="form-control" name="status[]"><option value="ongoing">Ongoing</option><option value="transferred">Transferred</option></select></div>';

            html += '<div class="col-md-6">Certificate<input type="file" class="form-control" name="certificate[]"></div>';

           
            // Remove Button
            if (number > 1) {
                html += '<div class="col-md-12 text-right mb-3"><button type="button" name="remove" id="' + number + '" class="btn btn-danger remove">Remove</button></div>';
            }

            html += '</div>';
            
            $('#dynamicFieldContainer').append(html);
        }

        // Add more fields
        $(document).on('click', '#add', function() {
            count++;
            dynamic_field(count);
        });

        // Remove fields
        $(document).on('click', '.remove', function() {
            var button_id = $(this).attr('id');
            $('#fieldDiv' + button_id).remove();
            count--;
        });

        // Form submission
        $('#dynamic_form').on('submit', function(event) {
            event.preventDefault();
            var formData = new FormData(this);
            
            $.ajax({
                url: '{{ route("employeeExperience.store") }}',  // Replace with your route
                method: 'POST',
                data: formData,
                dataType: 'json',
                contentType: false,
                processData: false,
                success: function(data) {
                    if (data.error) {
                        var error_html = '';
                        for (var count = 0; count < data.error.length; count++) {
                            error_html += '<p>' + data.error[count] + '</p>';
                        }
                        $('#result').html('<div class="alert alert-danger">' + error_html + '</div>');
                    } else {
                        $('#buttonDiv').show();
                        $('#dynamic_form')[0].reset();
                        dynamic_field(1);  // Reset form to initial state
                        $('#result').html('<div class="alert alert-success">' + data.success + '</div>');
                    }
                }
            });
        });
    });
</script>

@endsection