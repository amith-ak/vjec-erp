@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Configuration /</span> Leave Set / Create</h4>
    
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Create Leave Set</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('leave-set.store') }}" method="POST" enctype="multipart/form-data">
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

              <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="title_id" class="form-label">LeaveSet Title <span class="text-danger">*</span></label>
                    <select name="title_id" id="title_id" class="form-control select2 js-example-basic-single " required>
                        @foreach ($titles as $title)
                            <option value="{{ $title->id }}" {{ old('title_id') == $title->id ? 'selected' : '' }}>
                                {{ $title->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="leaveType_id" class="form-label">Leave Type <span class="text-danger">*</span></label>
                    <select name="leaveType_id" id="leaveType_id" class="form-control select2 js-example-basic-single " required>
                        @foreach ($leaveTypes as $leaveType)
                            <option value="{{ $leaveType->id }}" {{ old('leaveType_id') == $leaveType->id ? 'selected' : '' }}>
                                {{ $leaveType->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="needDate" class="form-label">Have Dates ? <span class="text-danger">*</span></label><br>                
                    <div class="form-check form-check-inline mt-3">
                        <input
                        class="form-check-input"
                        type="radio"
                        name="needDate"
                        id="needDate"
                        value="1" />
                        <label class="form-check-label" for="needDate1">YES</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input
                        class="form-check-input"
                        type="radio"
                        name="needDate"
                        id="inlineRadio2"
                        value="0" />
                        <label class="form-check-label" for="needDate2">NO</label>
                    </div>
                       
                </div>
                <div class="col-md-6 mb-3">
                    <label for="count" class="form-label">Count <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="count" name="count" value="{{ old('count') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="minCount" class="form-label">Minimum Leave Count <span class="text-danger"></span></label>
                    <input type="text" class="form-control" id="minCount" name="minCount" value="{{ old('minCount') }}" required  inputmode="decimal" pattern="[0-9]*[.,]?[0-9]*">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="maxCount" class="form-label">Maximum Leave Count <span class="text-danger"></span></label>
                    <input type="number" class="form-control" id="maxCount" name="maxCount" value="{{ old('maxCount') }}" required >
                </div>
                <div class="col-md-6 mb-3">
                    <label for="durationCount" class="form-label">Duration between leave <span class="text-danger"></span></label>
                    <input type="number" class="form-control" id="durationCount" name="durationCount" value="{{ old('durationCount') }}" required>
                </div>
               
                <div id="dateDiv" style="display:none;">  
                    <div class="col-md-6 mb-3">
                        <label for="period_start" class="form-label">Period From <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="period_start" name="period_start" value="{{ old('period_start') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="period_to" class="form-label">Period To <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="period_to" name="period_to" value="{{ old('period_to') }}" required>
                    </div>
                </div>
             </div>
                <button type="submit" class="btn btn-primary">SAVE</button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('custom-scripts')
<script>
   document.addEventListener('DOMContentLoaded', function () {
    const dateDiv        = document.getElementById('dateDiv');
    const needDateRadios = document.querySelectorAll('input[name="needDate"]');
    const periodStart    = document.getElementById('period_start');
    const periodTo       = document.getElementById('period_to');

    function toggleDateDiv() {
        const selectedValue = document.querySelector('input[name="needDate"]:checked')?.value;
        if (selectedValue === "1") {
            dateDiv.style.display = 'block';
            periodStart.setAttribute('required', 'required');
            periodTo.setAttribute('required', 'required');
        } else {
            dateDiv.style.display = 'none';
            periodStart.removeAttribute('required');
            periodTo.removeAttribute('required');
            periodStart.value = '';
            periodTo.value = '';
        }
    }

    // Attach event listeners to the radio buttons
    needDateRadios.forEach(radio => {
        radio.addEventListener('change', toggleDateDiv);
    });

    // Check initial state on page load
    toggleDateDiv();
});


</script>
@endsection
