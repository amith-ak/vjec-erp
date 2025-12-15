@extends('layouts.admin.app')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Configuration /</span> Degree / Update</h4>
    
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Update Degree</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('degree.update',$degree->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input name = "_method" type="hidden" value="PUT">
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
                    <label for="qualification_id" class="form-label">Qualification <span class="text-danger">*</span></label>
                    <select name="qualification_id" id="qualification_id" class="form-control" required>
                        @foreach ($qualifications as $type)
                            <option value="{{ $type->id }}" {{ $degree->qualification_id == $type->id ? 'selected' : '' }}>
                                {{ $type->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Policy Field -->
                <div class="mb-3">
                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ $degree->title }}" required>
                </div>
                <div class="mb-3">
                    <label for="duration" class="form-label">Duration <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="duration" name="duration" value="{{ $degree->duration }}" required>
                </div>

               
              

                <button type="submit" class="btn btn-primary">UPDATE</button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('custom-scripts')
@endsection
