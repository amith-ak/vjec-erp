@extends('layouts.admin.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row mb-3">
            <div class="col-md-8">
                <h4 class="py-3 mb-2"><span class="fw-light">Leave Types /</span> Edit</h4>
            </div>
            <div class="col-md-4 text-end">
                <a href="{{ route('leave-types.index') }}" class="btn btn-secondary">Back to List</a>
            </div>
        </div>

        <!-- Display validation errors -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <form action="{{ route('leave-types.update', $leaveType->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- General Information -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" value="{{ old('title', $leaveType->title) }}" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="code" class="form-label">Code <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="code" name="code" value="{{ old('code', $leaveType->code) }}" required>
                        </div>
                    </div>

                    <!-- Type and Status -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                            <select class="form-control" id="type" name="isPaid" required>
                                <option value="1" {{ $leaveType->isPaid == 1 ? 'selected' : '' }}>Paid</option>
                                <option value="0" {{ $leaveType->isPaid == 0 ? 'selected' : '' }}>Non-Paid</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="active" {{ $leaveType->status == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $leaveType->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <!-- Employee Category -->
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="policy_type_id" class="form-label">Employee Category <span class="text-danger">*</span></label>
                            <select name="employee_type_id" id="employee_type_id" class="form-control" required>
                                @foreach ($employeeTypes as $type)
                                    <option value="{{ $type->id }}" 
                                        {{ old('employee_type_id', $leaveType->employee_type_id) == $type->id ? 'selected' : '' }}>
                                        {{ $type->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                   
                    <!-- <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="haveSubCategory" class="form-label">Sub Categories</label>
                            <div class="d-flex">
                                <div class="form-check me-3" style="width: 80px; text-align: center;">
                                    <input 
                                        type="radio" 
                                        class="form-check-input" 
                                        id="yes" 
                                        name="haveSubCategory" 
                                        value="1" 
                                        {{ old('haveSubCategory', $leaveType->haveSubCategory) == 1 ? 'checked' : '' }} 
                                        required>
                                    <label class="form-check-label" for="yes">YES</label>
                                </div>
                                <div class="form-check" style="width: 80px; text-align: center;">
                                    <input 
                                        type="radio" 
                                        class="form-check-input" 
                                        id="no" 
                                        name="haveSubCategory" 
                                        value="0" 
                                        {{ old('haveSubCategory', $leaveType->haveSubCategory) == 0 ? 'checked' : '' }} 
                                        required>
                                    <label class="form-check-label" for="no">NO</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="sub_category_1" class="form-label">Sub Category - 1</label>
                            <input 
                                type="text" 
                                class="form-control" 
                                id="sub_category_1" 
                                name="sub_category_1" 
                                value="{{ old('sub_category_1', $leaveType->sub_category_1) }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="sub_category_2" class="form-label">Sub Category - 2</label>
                            <input 
                                type="text" 
                                class="form-control" 
                                id="sub_category_2" 
                                name="sub_category_2" 
                                value="{{ old('sub_category_2', $leaveType->sub_category_2) }}">
                        </div>
                    </div> -->

                    <!-- Submit Button -->
                    <div class="text-end">
                        <button type="submit" class="btn btn-success">Update Leave Type</button>
                        <a href="{{ route('leave-types.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
