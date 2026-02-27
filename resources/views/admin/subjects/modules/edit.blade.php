@extends('layouts.admin.app')

@section('content')

<div class="container-xxl flex-grow-1 container-p-y">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">
            Edit Module - {{ $subject->title }}
        </h5>

        <a href="{{ route('subject-modules.index',$subject->id) }}"
           class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i> Back
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            <form method="POST"
                  action="{{ route('subject-modules.update',
                  [$subject->id, $module->id]) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
    <label class="form-label">Module Number</label>
    <select name="module_no" class="form-select" required>
        <option value="">-- Select Module Number --</option>

        @for($i = 0; $i <= 10; $i++)
            <option value="{{ $i }}"
                {{ old('module_no', $module->module_no) == $i ? 'selected' : '' }}>
                {{ $i }}
            </option>
        @endfor
    </select>
</div>

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text"
                           name="title"
                           value="{{ old('title', $module->title) }}"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="1"
                            {{ $module->status ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="0"
                            {{ !$module->status ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

                <button class="btn btn-success">
                    <i class="icon-base ti tabler-check me-1"></i>
                    Update
                </button>

            </form>

        </div>
    </div>

</div>

@endsection