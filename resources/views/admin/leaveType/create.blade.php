@extends('layouts.admin.app') 

@section('content') 
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Configuration /</span> Leave Types / Create</h4>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Create Leave Type</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('leave-types.store') }}" method="POST" enctype="multipart/form-data">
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
                        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                        <select class="form-control" id="type" name="isPaid" required>
                            <option value="1" {{ old('type') == 'Paid' ? 'selected' : '' }}>Paid</option>
                            <option value="0" {{ old('type') == 'Non-Paid' ? 'selected' : '' }}>Non-Paid</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="code" class="form-label">Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="code" name="code" value="{{ old('code') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="policy_type_id" class="form-label">Employee Category <span class="text-danger">*</span></label>
                        <select name="employee_type_id" id="employee_type_id" class="form-control" required>
                            @foreach ($employeeTypes as $type)
                                <option value="{{ $type->id }}" {{ old('employee_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div> -->

                    <!-- Sub Categories Section with Radio Buttons Inside Smaller Boxes
                    -->
                    <!-- <div class="col-md-6 mb-3">
                        <label for="haveSubCategory" class="form-label">Sub Categories</label>
                        <div class="d-flex">
                            <div class="form-check me-3" style="width: 80px; height: 40px; border: 2px solid #ccc; border-radius: 5px; text-align: center; padding: 5px; margin-left:10px;">
                                <input style="margin-right:10px;" type="radio" class="form-check-input" id="yes" name="haveSubCategory" value="1" 
                                    {{ old('haveSubCategory') == '1' ? 'checked' : '' }} required>
                                <label class="form-check-label" for="yes" style="display: block; margin-top: 5px; font-size: 12px; font-weight: bold;">YES</label>
                            </div>
                            <div class="form-check" style="width: 80px; height: 40px; border: 2px solid #ccc; border-radius: 5px; text-align: center; padding: 5px;margin-left:10px;">
                                <input style="margin-right:10px;" type="radio" class="form-check-input" id="no" name="haveSubCategory" value="0" 
                                    {{ old('haveSubCategory') == '0' ? 'checked' : '' }} required>
                                <label class="form-check-label" for="no" style="display: block; margin-top: 5px; font-size: 12px; font-weight: bold;">NO</label>
                            </div>
                        </div>
                    </div>

                    <div class="subCategory" style="display: none;"> <!-- Initially hidden -->
                        <!-- <div class="col-12 mb-3">
                            <label for="sub_category_1" class="form-label">Sub category - 1</label>
                            <input type="text" class="form-control" id="sub_category_1" name="sub_category_1" value="{{ old('sub_category_1') }}">
                        </div>

                        <div class="col-12 mb-3">
                            <label for="sub_category_2" class="form-label">Sub category - 2</label>
                            <input type="text" class="form-control" id="sub_category_2" name="sub_category_2" value="{{ old('sub_category_2') }}">
                        </div>
                    </div> --> 

                                        

                </div>

                <button type="submit" class="btn btn-primary">SAVE</button>
            </form>
        </div>
    </div>
</div>
<script>
    
    document.addEventListener('DOMContentLoaded', function () {
    const subCategoryDiv = document.querySelector('.subCategory');
    const haveSubCategoryRadios = document.querySelectorAll('input[name="haveSubCategory"]');

    // Show or hide the subCategory div based on the selected radio button
    const toggleSubCategory = () => {
        const selectedValue = document.querySelector('input[name="haveSubCategory"]:checked').value;
        subCategoryDiv.style.display = selectedValue === '1' ? 'block' : 'none';
    };

    // Attach event listeners to the radio buttons
    haveSubCategoryRadios.forEach(radio => {
        radio.addEventListener('change', toggleSubCategory);
    });

    // Initialize visibility on page load
    toggleSubCategory();
});

</script>
@endsection

