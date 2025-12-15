@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Configuration /</span> Holiday Set / Create</h4>
    
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Create Holiday Set</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('holiday-set.store') }}" method="POST" enctype="multipart/form-data">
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
                    <label for="title_id" class="form-label">Group Title <span class="text-danger">*</span></label>
                    <select name="title_id" id="title_id" class="form-control select2 js-example-basic-single " required>
                        @foreach ($groupTitles as $title)
                            <option value="{{ $title->id }}" {{ old('title_id') == $title->id ? 'selected' : '' }}>
                                {{ $title->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="holiday_id" class="form-label">Holiday <span class="text-danger">*</span></label>
                    <select name="holiday_id" id="holiday_id" class="form-control select2 js-example-basic-single " required>
                        @foreach ($holidays as $holiday)
                            <option value="{{ $holiday->id }}" {{ old('holiday_id') == $holiday->id ? 'selected' : '' }}>
                                {{ $holiday->title }}
                            </option>
                        @endforeach
                    </select>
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
