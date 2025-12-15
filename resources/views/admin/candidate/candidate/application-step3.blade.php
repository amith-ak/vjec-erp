@extends('layouts.candidate.app')

@section('content')
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="py-3 mb-0">
            <span class="text-muted fw-light">Careers / Work Experience /</span><span class="fw-medium"> Submission</span>
        </h4>
        <div class="row">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Work Experience</h5>
                </div>
                <div class="card-body">
                    <form method="post" id="dynamic_form">
                        @csrf
                        <input type="hidden" name="candidateId" value="{{ $candidate->id }}">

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
                            <button type="button" class="btn btn-dark">Previous</button>
                            </div>
                            <div class="col-md-4"></div>
                            <div class="col-md-4">
                                <div id="buttonDiv">
                                    <a href="{{ url('applyOnline/step4/'.$candidate->id) }}" > <button type="button" class="btn btn-success" style="float:right;">Next</button></a>
                                   
                                </div>
                               
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('custom-scripts')
<script>
    $(document).ready(function() {
        var count = 1;
        dynamic_field(count);

        function dynamic_field(number) {
            var html = '<div class="row" id="fieldDiv' + number + '">';
            
            // Organization Field
            html += '<div class="col-md-6 mb-3"><label>Organization</label><input type="text" class="form-control" name="organization[]" placeholder="Organization Name"></div>';
            
            // Job Position Field
            html += '<div class="col-md-6 mb-3"><label>Job Position</label><input type="text" class="form-control" name="job_position[]" placeholder="Job Position"></div>';
            
            // Period From Field
            html += '<div class="col-md-6 mb-3"><label>Period From</label><input type="date" class="form-control" name="period_from[]"></div>';
             // Status Dropdown
             html += '<div class="col-md-6 mb-3"><label>Status</label><select class="form-control" name="status[]"><option value="ongoing">Ongoing</option><option value="transferred">Transferred</option></select></div>';

            // Period To Field
            html += '<div class="col-md-6 mb-3"><label>Period To</label><input type="date" class="form-control" name="period_to[]"></div>';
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
                url: '{{ route("experience.store") }}',  // Replace with your route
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
