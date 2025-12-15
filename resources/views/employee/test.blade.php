@extends('layouts.employee.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span >VJEC /</span> {{$employee->prefix}}{{$employee->firstName}}@if($employee->middleName)&nbsp;{{$employee->middleName}} @endif @if($employee->lastName)&nbsp;{{$employee->lastName}} @endif / Leave Management</h4>
 
    <div class="row">
        <div class="col-md-12 col-xl-12 mb-12">
            <div class="card h-100">
            
            <div class="card-body">
                <div class="nav-align-top">
                <ul class="nav nav-tabs nav-fill" role="tablist">
                    <li class="nav-item">
                        <button
                            type="button"
                            class="nav-link active"
                            role="tab"
                            data-bs-toggle="tab"
                            data-bs-target="#navs-justified-leaveSet"
                            aria-controls="navs-justified-leaveSet"
                            aria-selected="true">
                                Leave Details
                        </button>
                    
                    </li>
                    <li class="nav-item">
                        <button
                            type="button"
                            class="nav-link"
                            role="tab"
                            data-bs-toggle="tab"
                            data-bs-target="#navs-justified-link-applyLeave"
                            aria-controls="navs-justified-link-applyLeave"
                            aria-selected="false">
                            Apply Leave
                        </button>
                    </li>
                    <li class="nav-item">
                        <button
                            type="button"
                            class="nav-link"
                            role="tab"
                            data-bs-toggle="tab"
                            data-bs-target="#navs-justified-link-allLeave"
                            aria-controls="navs-justified-link-allLeave"
                            aria-selected="false">
                            All Leave
                        </button>
                    </li>
                  
                    
                </ul>
                <div class="tab-content pb-0">
                    <div class="tab-pane fade show active" id="navs-justified-leaveSet" role="tabpanel">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6>
                                            
                                                Leave Set :@if($empLeaveset) <span class="badge bg-label-info">{{$empLeaveset->viewTitle->title}}</span>  @else <h6>
                                                Not Assigned
                                                </h6> @endif
                                            </h6> 
                                        </div>
                                        <div class="col-md-6" >
                                        <a href="{{url('employee/holidays')}}" class="btn btn-warning waves-effect waves-light">
                                                Holiday Calendar
                                            </a>
                                        </div>
                                    </div>
                                
                                </div>
                                <div class="card-body">
                                    <div class="col-md-12">
                                        <table class="table table-striped">
                                        
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Title</th>
                                                    <th>Total Count</th>  
                                                    <th>Taken Count</th> 
                                                    <th>Balance</th>                                                   
                                                
                                                </tr>
                                            </thead>
                                        
                                            <tbody>
                                            @if(App\Models\EmployeeLeaveSet::where('employee_id',$employee->id)->exists())
                                                @foreach($leaveSets as $leaveset)
                                                <tr>
                                                    <td>{{$loop->index +1 }} </td>
                                                    <td>
                                                    {{$leaveset->viewCategory->title}}
                                                    </td>
                                                    <td>
                                                        {{$leaveset->count}}
                                                    </td>
                                                    <td>
                                                        --
                                                    </td>
                                                    <td>
                                                        --
                                                    </td>
                                                
                                                </tr>
                                                @endforeach
                                            @endif
                                            
                                            
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                
                            </div>
                            
                        </div>                            
                    </div>
                    <div class="tab-pane fade" id="navs-justified-link-applyLeave" role="tabpanel">
                        <div class="card">
                            <div class="card-body" style="background-color: #eeede8;">
                                <div class="col-md-12">
                                    <table class="table table-striped">
                                    
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Title</th>
                                                <th>Total Count</th>  
                                                <th>Taken Count</th> 
                                                <th>Balance</th>                                                   
                                            
                                            </tr>
                                        </thead>
                                    
                                        <tbody>
                                        @if(App\Models\EmployeeLeaveSet::where('employee_id',$employee->id)->exists())
                                            @foreach($leaveSets as $leaveset)
                                            <tr>
                                                <td>{{$loop->index +1 }} </td>
                                                <td>
                                                {{$leaveset->viewCategory->title}}
                                                </td>
                                                <td>
                                                    {{$leaveset->count}}
                                                </td>
                                                <td>
                                                    --
                                                </td>
                                                <td>
                                                    --
                                                </td>
                                            
                                            </tr>
                                            @endforeach
                                        @endif
                                        
                                        
                                        </tbody>
                                    </table>
                                </div>
                            </div> 
                            <br>
                            <div class="card">
                                <div class="card-header">
                                    <h4>
                                        Apply Leave
                                    </h4>
                                </div>
                                <div class="card-body">
                                <div class="col-md-12">
                                    <form id="formAccountSettings" method="post" action="{{route('leave.apply')}}" enctype="multipart/form-data">
                                        <div class="row">
                                            @csrf
                                        
                                            @if ($errors->any())
                                                <div class="alert alert-warning" role="alert">
                                                    <ul>
                                                        @foreach ($errors->all() as $error)
                                                            <li>{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif
                                        <div class="mb-3 col-md-6">
                                            <label for="leaveType" class="form-label">Leave Type</label>
                                            <select
                                                id="leaveType" class="form-select"
                                                data-style="btn-transparent"
                                                data-icon-base="ti"
                                                data-tick-icon="ti-check text-white"
                                                name="leaveType"
                                                > 
                                                @foreach($leaveSets as $leaveSet)
                                                    <option value="{{$leaveSet->viewCategory->code}}" @if(old('leaveType') == $leaveSet->viewCategory->id)selected @endif >{{$leaveSet->viewCategory->title}}</option>
                                                @endforeach  
                                            </select>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label for="toDate" class="form-label">Dates</label>                                                   
                                                <input type="text" id="leave-date-range" class="form-control" name="leave_date_range" placeholder="Select date range" value="">
                                        </div>
                                        <div class="mb-3 row" id="sessionDiv">
                                            <div  class="d-flex gap-3">
                                                <div class="col-md-6">
                                                    <label for="start_session" class="form-label">Start Session:</label>
                                                    <select id="start_session" class="form-control" name="start_session">
                                                        <option value="">Select One</option>
                                                        
                                                        <option value="afternoon">Afternoon</option>
                                                        <option value="full-day">Full Day</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="end_session" class="form-label">End Session:</label>
                                                    <select id="end_session" class="form-control" name="end_session">
                                                        <option value="">Select One</option>
                                                        <option value="half-day">Half Day</option>
                                                        <option value="full-day">Full Day</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        
                                        <!-- <div class="mb-3 col-md-6">
                                            <label for="fromDate" class="form-label">From Date</label>
                                            <input
                                            class="form-control"
                                            type="date"
                                            id="fromDate"
                                            name="fromdate"
                                            value="{{old('fromdate')}}"
                                            autofocus onselect/>
                                            <input id="checkHolidayFromButton" type="button" value="Check Holiday">
                                            </div>
                                        
                                        <div class="mb-3 col-md-6">
                                            <label for="toDate" class="form-label">To date</label>
                                            <input class="form-control" type="date" name="toDate" id="toDate" value="{{old('toDate')}}" />
                                            <input id="checkHolidayButton" type="button" value="Check Holiday">
                                        </div> -->
                                        <div class="mb-3 col-md-6 hidden" id="categoryDiv">
                                            <label for="leaveSubcategory" class="form-label">Category</label>
                                            <select id="form-repeater-1-1" class="form-select" name="leaveSubcategory" id="leaveSubcategory">
                                                <option value="">Select sub category</option>
                                                <option value="1" @if(old('leaveSubcategory') == "1") selected @endif>1 hour</option>
                                                <option value="2" @if(old('leaveSubcategory') == "2") selected @endif>2 hours</option>
                                            </select>
                                        </div>
                                        <style>
                                            .hidden {
                                                display: none;
                                            }
                                        </style>
                                        
                                        <div class="col-md-12 mb-3" id="halfDayDiv">
                                            <label for="halfDay" class="form-label">Do you want to apply for half day leave ? <span class="text-danger">*</span></label>                
                                            
                                            <label>
                                                <input type="radio" id="halfDay" name="halfDay" value="yes" class="radio-option"> YES
                                            </label>
                                            <label>
                                                <input type="radio" id="halfDay" name="halfDay" value="no" class="radio-option" checked> NO
                                            </label>
                                            <div id="option1-div" class="hidden">
                                                <input type="radio" name="session" value="first_half" class="form-check-input"> First Half
                                                <input type="radio" name="session" value="second_half" class="form-check-input"> Second Half                                                        
                                            </div>
                                        </div>
                                    
                                        <div class="mb-3 col-md-6">
                                            <label for="reason" class="form-label">Reason</label>
                                            <textarea name="reason" class="form-control" id="collapsible-address" rows="4" placeholder="Reason"></textarea>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label for="leaveFile" class="form-label">File upload</label>
                                            <input
                                            class="form-control"
                                            type="file"
                                            id="leaveFile"
                                            name="leaveFile"
                                            value="{{old('leaveFile')}}"
                                            autofocus />
                                        </div>
                                        <div class="mb-3 col-md-6">
                                        
                                            <label for="totalLeave" class="form-label">Total Leave</label>
                                            <h4>Total Leave Count: <span id="totalLeaveCount">0</span></h4>
                                        </div> 
                                        <div class="mb-3 col-md-6">
                                            
                                        </div>
                                            
                                        <div class="mt-2">
                                            <button type="submit" class="btn btn-primary me-2">Save changes</button>
                                    
                                        </div>
                                    </form>
                                </div>
                                </div> 
                            </div> 
                        
                        </div>
                    </div>
                    <div class="tab-pane fade" id="navs-justified-link-allLeave" role="tabpanel">
                        <div class="card">
                            <div class="card-body" style="background-color: #eeede8;">
                                <div class="col-md-12">
                                    <table class="table table-striped">
                                    
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Title</th>
                                                <th>Total Count</th>  
                                                <th>Taken Count</th> 
                                                <th>Balance</th>                                                   
                                            
                                            </tr>
                                        </thead>
                                    
                                        <tbody>
                                        @if(App\Models\EmployeeLeaveSet::where('employee_id',$employee->id)->exists())
                                            @foreach($leaveSets as $leaveset)
                                            <tr>
                                                <td>{{$loop->index +1 }} </td>
                                                <td>
                                                {{$leaveset->viewCategory->title}}
                                                </td>
                                                <td>
                                                    {{$leaveset->count}}
                                                </td>
                                                <td>
                                                    --
                                                </td>
                                                <td>
                                                    --
                                                </td>
                                            
                                            </tr>
                                            @endforeach
                                        @endif
                                        
                                        
                                        </tbody>
                                    </table>
                                </div>
                            </div> 
                            <br>
                            <div class="card">
                                <div class="card-header">
                                    <h4>
                                        Apply Leave
                                    </h4>
                                </div>
                                <div class="card-body">
                                <div class="col-md-12">
                                    <form id="formAccountSettings" method="post" action="{{route('leave.apply')}}" enctype="multipart/form-data">
                                        <div class="row">
                                            @csrf
                                        
                                            @if ($errors->any())
                                                <div class="alert alert-warning" role="alert">
                                                    <ul>
                                                        @foreach ($errors->all() as $error)
                                                            <li>{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif
                                        <div class="mb-3 col-md-6">
                                            <label for="leaveType" class="form-label">Leave Type</label>
                                            <select
                                                id="leaveType" class="form-select"
                                                data-style="btn-transparent"
                                                data-icon-base="ti"
                                                data-tick-icon="ti-check text-white"
                                                name="leaveType"
                                                > 
                                                @foreach($leaveSets as $leaveSet)
                                                    <option value="{{$leaveSet->viewCategory->code}}" @if(old('leaveType') == $leaveSet->viewCategory->id)selected @endif >{{$leaveSet->viewCategory->title}}</option>
                                                @endforeach  
                                            </select>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label for="toDate" class="form-label">Dates</label>                                                   
                                                <input type="text" id="leave-date-range" class="form-control" name="leave_date_range" placeholder="Select date range" value="">
                                        </div>
                                        <div class="mb-3 row" id="sessionDiv">
                                            <div  class="d-flex gap-3">
                                                <div class="col-md-6">
                                                    <label for="start_session" class="form-label">Start Session:</label>
                                                    <select id="start_session" class="form-control" name="start_session">
                                                        <option value="">Select One</option>
                                                        
                                                        <option value="afternoon">Afternoon</option>
                                                        <option value="full-day">Full Day</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="end_session" class="form-label">End Session:</label>
                                                    <select id="end_session" class="form-control" name="end_session">
                                                        <option value="">Select One</option>
                                                        <option value="half-day">Half Day</option>
                                                        <option value="full-day">Full Day</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        
                                        <!-- <div class="mb-3 col-md-6">
                                            <label for="fromDate" class="form-label">From Date</label>
                                            <input
                                            class="form-control"
                                            type="date"
                                            id="fromDate"
                                            name="fromdate"
                                            value="{{old('fromdate')}}"
                                            autofocus onselect/>
                                            <input id="checkHolidayFromButton" type="button" value="Check Holiday">
                                            </div>
                                        
                                        <div class="mb-3 col-md-6">
                                            <label for="toDate" class="form-label">To date</label>
                                            <input class="form-control" type="date" name="toDate" id="toDate" value="{{old('toDate')}}" />
                                            <input id="checkHolidayButton" type="button" value="Check Holiday">
                                        </div> -->
                                        <div class="mb-3 col-md-6 hidden" id="categoryDiv">
                                            <label for="leaveSubcategory" class="form-label">Category</label>
                                            <select id="form-repeater-1-1" class="form-select" name="leaveSubcategory" id="leaveSubcategory">
                                                <option value="">Select sub category</option>
                                                <option value="1" @if(old('leaveSubcategory') == "1") selected @endif>1 hour</option>
                                                <option value="2" @if(old('leaveSubcategory') == "2") selected @endif>2 hours</option>
                                            </select>
                                        </div>
                                        <style>
                                            .hidden {
                                                display: none;
                                            }
                                        </style>
                                        
                                        <div class="col-md-12 mb-3" id="halfDayDiv">
                                            <label for="halfDay" class="form-label">Do you want to apply for half day leave ? <span class="text-danger">*</span></label>                
                                            
                                            <label>
                                                <input type="radio" id="halfDay" name="halfDay" value="yes" class="radio-option"> YES
                                            </label>
                                            <label>
                                                <input type="radio" id="halfDay" name="halfDay" value="no" class="radio-option" checked> NO
                                            </label>
                                            <div id="option1-div" class="hidden">
                                                <input type="radio" name="session" value="first_half" class="form-check-input"> First Half
                                                <input type="radio" name="session" value="second_half" class="form-check-input"> Second Half                                                        
                                            </div>
                                        </div>
                                    
                                        <div class="mb-3 col-md-6">
                                            <label for="reason" class="form-label">Reason</label>
                                            <textarea name="reason" class="form-control" id="collapsible-address" rows="4" placeholder="Reason"></textarea>
                                        </div>
                                        <div class="mb-3 col-md-6">
                                            <label for="leaveFile" class="form-label">File upload</label>
                                            <input
                                            class="form-control"
                                            type="file"
                                            id="leaveFile"
                                            name="leaveFile"
                                            value="{{old('leaveFile')}}"
                                            autofocus />
                                        </div>
                                        <div class="mb-3 col-md-6">
                                        
                                            <label for="totalLeave" class="form-label">Total Leave</label>
                                            <h4>Total Leave Count: <span id="totalLeaveCount">0</span></h4>
                                        </div> 
                                        <div class="mb-3 col-md-6">
                                            
                                        </div>
                                            
                                        <div class="mt-2">
                                            <button type="submit" class="btn btn-primary me-2">Save changes</button>
                                    
                                        </div>
                                    </form>
                                </div>
                                </div> 
                            </div> 
                        
                        </div>
                    </div>
                   
                   
                </div>
                
                </div>
            </div>
            </div>
        </div>
    </div>
</div>
                                        </div>
@endsection
@section('custom-scripts')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>


<script>  
  
$(document).ready(function () {
    $('#leave-date-range').daterangepicker({
        locale: { format: 'YYYY-MM-DD' },
        autoUpdateInput: false
    });

    $('#leave-date-range').on('apply.daterangepicker', function (ev, picker) {
        $(this).val(picker.startDate.format('YYYY-MM-DD') + ' to ' + picker.endDate.format('YYYY-MM-DD'));
    });

    $('#leave-date-range').on('cancel.daterangepicker', function (ev, picker) {
        $(this).val('');
    });
});
$(document).ready(function () {
    // Fetch holiday data from the backend
    $.ajax({
        url: '{{ route('get-holidays') }}',
        type: 'GET',
        success: function (holidays) {
            // Initialize the date range picker with the fetched holidays
            $('#leave-date-range').daterangepicker({
                locale: { format: 'YYYY-MM-DD' },
                isInvalidDate: function (date) {
                    // Check if the date matches any in the holidays array
                    return holidays.includes(date.format('YYYY-MM-DD'));
                },
            });
        },
        error: function () {
            console.error('Failed to fetch holidays.');
        }
    });
});


</script>
<script>
    $(document).ready(function () {
        $('#leave-date-range').daterangepicker({
            autoUpdateInput: false, // Prevent auto-filling the input until dates are selected
            locale: {
                cancelLabel: 'Clear',
                format: 'DD-MM-YYYY' // Format for the displayed dates
            }
        });

        // Event listener for applying a date range
        $('#leave-date-range').on('apply.daterangepicker', function (ev, picker) {
            // Update the input field with the formatted date range
            $(this).val(picker.startDate.format('DD-MM-YYYY') + ' to ' + picker.endDate.format('DD-MM-YYYY'));
           
            // Display the selected start and end dates in the relevant fields
            $('#startDate').text(picker.startDate.format('YYYY-MM-DD'));
            $('#endDate').text(picker.endDate.format('YYYY-MM-DD'));
            console.log(picker.startDate.format('YYYY-MM-DD'));
            // Trigger leave calculation after date selection
            calculateLeave(picker.startDate.format('YYYY-MM-DD'), picker.endDate.format('YYYY-MM-DD'));
        });

        // Clear the input and displayed dates on cancel
        $('#leave-date-range').on('cancel.daterangepicker', function (ev, picker) {
            $(this).val('');
            $('#startDate').text('');
            $('#endDate').text('');
            $('#totalLeaveCount').text('0'); // Reset leave count
        });

        // Function to send AJAX request to calculate leave count
        function calculateLeave(startDate, endDate) {
            let session = $('#session').val(); // Full-day or half-day session

            // Validate if startDate and endDate are provided
            if (!startDate || !endDate) {
                $('#totalLeaveCount').text('0'); // Reset the leave count
                return;
            }

            // Send AJAX request to calculate leave count
            $.ajax({
                url: "{{ route('calculateLeaveCount') }}", // Backend route for leave calculation
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}", // CSRF token for security
                    start_date: startDate,
                    end_date: endDate,
                    session: session

                },
                success: function (response) {
                    // Update the total leave count with the server response
                    $('#totalLeaveCount').text(response.total_leave_count);
                },
                error: function (xhr) {
                    alert(xhr.responseJSON.error || 'An error occurred.');
                }
            });
        }

        // Trigger calculation on session change
        $('#session').on('change', function () {
            let dateRange = $('#leave-date-range').val();
            if (dateRange) {
                let dates = dateRange.split(' to ');
                calculateLeave(dates[0], dates[1]);
            }
        });
    });
</script>





<script>
    document.addEventListener('DOMContentLoaded', function () {
        const leaveType = document.getElementById('leaveType');
        const categoryDiv = document.getElementById('categoryDiv');
        const hourlyPermissionValue = 'HP'; // Replace with the actual value for hourly permissions

        leaveType.addEventListener('change', function () {
            if (this.value === hourlyPermissionValue) {
                categoryDiv.classList.remove('hidden');                
                halfDayDiv.classList.add('hidden');
            } else {
                categoryDiv.classList.add('hidden');
                halfDayDiv.classList.remove('hidden');
            }
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    const radioButtons = document.querySelectorAll('.radio-option');
    const option1Div = document.getElementById('option1-div');
    const option2Div = document.getElementById('option2-div');

    // Function to handle the visibility of divs
    function toggleDivs(event) {
        if (event.target.value === 'yes') {
            sessionDiv.classList.add('hidden');
            option1Div.classList.remove('hidden');
            option2Div.classList.add('hidden');
        } else if (event.target.value === 'no') {
            option1Div.classList.add('hidden');
            sessionDiv.classList.remove('hidden');
        }
    }

    // Add event listeners to radio buttons
    radioButtons.forEach(button => {
        button.addEventListener('change', toggleDivs);
    });
});
</script>
<script>
    $(document).ready(function() {
        
        $('#checkHolidayFromButton').click(function() {
           
           const selectedDate = $('#fromDate').val();

           if (!selectedDate) {
               $('#holidayResult').text('Please select a date.');
               return;
           }

           $.ajax({
               url: "{{ route('check-holiday') }}",
               type: "POST",
               data: {
                   date: selectedDate,
                   _token: "{{ csrf_token() }}"
               },
               success: function(response) {
                  
                   $('#holidayResult').text(response);
               },
               error: function(xhr) {
                   $('#holidayResult').text('An error occurred while checking the date.');
               }
           });
       });
        $('#checkHolidayButton').click(function() {
           
            const selectedDate = $('#toDate').val();

            if (!selectedDate) {
                $('#holidayResult').text('Please select a date.');
                return;
            }

            $.ajax({
                url: "{{ route('check-holiday') }}",
                type: "POST",
                data: {
                    date: selectedDate,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                   
                    $('#holidayResult').text(response);
                },
                error: function(xhr) {
                    $('#holidayResult').text('An error occurred while checking the date.');
                }
            });
        });
    });
</script>
</script>
@endsection
