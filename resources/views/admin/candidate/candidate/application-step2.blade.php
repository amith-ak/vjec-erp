@extends('layouts.candidate.app')
@section('content')

<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="py-3 mb-0">
            <span class="text-muted fw-light">Careers / Education /</span><span class="fw-medium"> Submission</span>
        </h4>

        <div class="row">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Educational Information</h5>
                </div>
                <div class="card-body">
                    <form method="post" id="dynamic_form" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="candidateId" value="{{ $candidate->id }}">

                        <div id="submitDiv"></div>

                        <div class="row">
                            <div class="col-md-4">
                              <button type="submit" name="save" id="save" class="btn btn-primary"> SAVE</button>
                        
                            </div>
                            <div class="col-md-4">
                                <!-- Placeholder for spacing -->
                            </div>
                            <div class="col-md-4">
                                  </div>
                        </div><br>
                        <div class="row">
                            <div class="col-md-4">                           
                                <a href="{{ route('apply.step1',['candidateId' => $candidate->id]) }}" > <button type="button" class="btn btn-dark">Previous</button></a>
                            </div>
                            <div class="col-md-4"></div>
                            <div class="col-md-4">
                                <div id="buttonDiv" style="display:block;">
                                      <a href="{{ url('applyOnline/step3/'.$candidate->id) }}" > <button type="button" class="btn btn-success" style="float:right;">Next</button></a>
                                   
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
    $(document).ready(function(){
       
        var count = 1;
        dynamic_field(count);

        function dynamic_field(number) {
         const colors = ['#f8f9fa', '#e9ecef', '#dee2e6','#dee2e7','dee2e9']; // Define a list of background colors
        const backgroundColor = colors[(number - 1) % colors.length]; // Cycle through colors

            var html = '<div class="row" id="fieldDiv" style="background-color: ${backgroundColor}; padding: 15px; margin-bottom: 15px; border-radius: 8px;">';

            html += '<div class="col-md-6">Institution<div class="form-group form-focus"><input type="text"  class="form-control floating" name="institution[]" value="{{old("institution")}}">@if ($errors->has("institution"))<span class="help-block"><small style="color: red;">{{ $errors->first("institution") }}</small></span>@endif</div></div>';
            html += '<div class="col-md-6"> University<div class="form-group form-focus"><input type="text"  class="form-control floating" name="university[]" value="{{old("university")}}">@if ($errors->has("university"))<span class="help-block"><small style="color: red;">{{ $errors->first("university") }}</small></span>@endif</div></div>';   
           
            // Degree dropdown
            // html += '<div class="col-md-6">Degree<select class="form-control" name="degree[]"><option value="">Select Degree</option><option value="Bachelor">Bachelor</option><option value="Masters">Masters</option><option value="PhD">PhD</option><option value="Doctoral">Doctoral</option></select></div>';
           
            // Course dropdown with 'Other' option
            html += '<div class="col-md-6">Degree  <select class="form-control" name="degree[]" class="course-select" id="degree-select-' + number + '">';
            html += '<option value="">Select Degree</option>';
            html += '@foreach($degrees as $degree)<option value="{{ $degree->id }}">{{ $degree->title }}</option>@endforeach';
             html += '</select></div>';
            // Course dropdown with 'Other' option
            html += '<div class="col-md-6">Course /Specification <select class="form-control" name="course[]" class="course-select" id="course-select-' + number + '">';
            html += '<option value="">Select Course</option>';
            html += '@foreach($courses as $course)<option value="{{ $course->id }}">{{ $course->title }}</option>@endforeach';
            html += '<option value="Other">Other</option>'; // Option for 'Other'
            html += '</select></div>';

            // New course input, hidden by default
            html += '<div class="col-md-6" id="new-course-div-' + number + '" style="display:none;">New Course<input type="text" class="form-control" name="new_course[]" placeholder="Enter your course"></div>';

            // Grade input
            html += '<div class="col-md-6">Grade<input type="text" class="form-control" name="grade[]" placeholder="Enter grade" ></div>';
            // Percentage input
            html += '<div class="col-md-6">Percentage<input type="text" class="form-control" name="percentage[]" placeholder="Enter percentage" ></div>';

            // Start date input
            html += '<div class="col-md-6">Start Date<input type="date" class="form-control" name="start_date[]"></div>';

            // Completion date input
            html += '<div class="col-md-6">Completion Date<input type="date" class="form-control" name="complete_date[]"></div>';
            html += '<div class="col-md-6">Certificate<input type="file" class="form-control" name="certificate[]"></div>';

            // Add/remove buttons
            if (number > 1) {
                html += '<div class="col-md-12 text-right"><button type="button" class="btn btn-danger remove" style="float:right;margin-top: 20px;">Remove</button></div>';
            } else {
                html += '<div class="col-md-12 text-right"><button type="button" class="btn btn-info" id="add" style="float:right;margin-top: 50px;"><i class="fa fa-plus"></i> Add More</button></div>';
            }

            html += '</div>';
            
            if (number > 1) {
                $('#submitDiv').append(html);
            } else {
                $('#submitDiv').html(html);
            }

            // Attach change event to the course dropdown
            $('#course-select-' + number).on('change', function() {
                toggleNewCourseField($(this), '#new-course-div-' + number);
            });
        }

        // Function to toggle the 'New Course' input field
        function toggleNewCourseField(dropdown, newCourseDivId) {
            if (dropdown.val() === 'Other') {
                $(newCourseDivId).show(); // Show new course input if 'Other' is selected
            } else {
                $(newCourseDivId).hide(); // Hide it otherwise
            }
        }

        // Add new row for more educational info
        $(document).on('click', '#add', function() {
            count++;
            dynamic_field(count);
        });

        // Remove the current row
        $(document).on('click', '.remove', function() {
            count--;
            $(this).closest('#fieldDiv').remove();
        });
       

        // Submit the form with AJAX (if needed)
        $('#dynamic_form').on('submit', function(event) {
            event.preventDefault();
            var formData = new FormData(this);
            $.ajax({
                url: '{{ route("step2.store") }}',
                method: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(data) {
                    if (data.error) {
                        alert('Error occurred.');
                    } else {


                        $('#buttonDiv').show();
                        alert('Form successfully submitted.');
                        dynamic_field(1); // Reset form
                       
                    }
                }
            });
        });
    });
</script>
@endsection
