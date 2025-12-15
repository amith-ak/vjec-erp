@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Configuration /</span> Policies / Create</h4>
    
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Create Policy</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('policies.store') }}" method="POST" enctype="multipart/form-data">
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

                <!-- Policy Type Field (Updated to policy_type_id) -->
                <div class="mb-3">
                    <label for="policy_type_id" class="form-label">Policy Type <span class="text-danger">*</span></label>
                    <select name="policy_type_id" id="policy_type_id" class="form-control" required>
                        @foreach ($policyTypes as $type)
                            <option value="{{ $type->id }}" {{ old('policy_type_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Policy Field -->
                <div class="mb-3">
                    <label for="policy" class="form-label">Policy <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="policy" name="policy" value="{{ old('policy') }}" required>
                </div>

                <!-- Status Field -->
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">SAVE</button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('custom-scripts')
@endsection
