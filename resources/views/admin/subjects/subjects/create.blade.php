@extends('layouts.admin.app')

@section('content')

<div class="container-xxl flex-grow-1 container-p-y">

    {{-- Breadcrumb --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">

                <li class="breadcrumb-item">
                    <a href="{{ url('admin/configurations') }}">
                        <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
                </li>

                <li class="breadcrumb-item" aria-current="page">
                    <a href="{{ route('subjects.index') }}"> Subjects</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    Add New
                </li>
            </ol>
        </nav>

        <a href="{{ route('subjects.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i> Back
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Create Subject</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('subjects.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-3">

                    {{-- Scheme --}}
                    <div class="col-md-4">
                        <label class="form-label">Scheme *</label>
                        <select name="scheme_id" class="form-select">
                            <option value="">Select Scheme</option>
                            @foreach($schemes as $scheme)
                                <option value="{{ $scheme->id }}"
                                    {{ old('scheme_id') == $scheme->id ? 'selected' : '' }}>
                                    {{ $scheme->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Code --}}
                    <div class="col-md-4">
                        <label class="form-label">Subject Code *</label>
                        <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                               value="{{ old('code') }}">
                        @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    {{-- Slot --}}
                    <div class="col-md-4">
                        <label class="form-label">Slot</label>
                        <input type="text" name="slot" class="form-control"
                               value="{{ old('slot') }}">
                    </div>

                    {{-- Title --}}
                    <div class="col-md-8">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}">
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Abbreviation --}}
                    <div class="col-md-4">
                        <label class="form-label">Abbreviation</label>
                        <input type="text" name="abbreviation" class="form-control"
                               value="{{ old('abbreviation') }}">
                    </div>

                    

                    

                    {{-- Type --}}
                    <div class="col-md-4">
                        <label class="form-label">Subject Type *</label>
                        <select name="subject_types_id" class="form-select">
                            <option value="">Select Type</option>
                            @foreach($types as $type)
                                <option value="{{ $type->id }}"
                                    {{ old('subject_types_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Category --}}
                    <div class="col-md-4">
                        <label class="form-label">Category</label>
                        <select name="subject_category_id" class="form-select">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('subject_category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Credit --}}
                    <div class="col-md-4">
                        <label class="form-label">Credit</label>
                        <select name="credit" class="form-select">
                            @for($i = 0; $i <= 10; $i++)
                                <option value="{{ $i }}" {{ old('credit', 0) == $i ? 'selected' : '' }}>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    {{-- CIE --}}
                    <div class="col-md-4">
                        <label class="form-label">Internal Evaluation Marks</label>
                        <input type="number" name="cie" min="0"
                               class="form-control"
                               value="{{ old('cie') }}">
                    </div>

                    {{-- ESE --}}
                    <div class="col-md-4">
                        <label class="form-label">End Semester Examination Marks</label>
                        <input type="number" name="ese" min="0"
                               class="form-control"
                               value="{{ old('ese') }}">
                    </div>

                    {{-- Hours --}}
                    <div class="col-md-4">
                        <label class="form-label">Hours</label>
                        <input type="number" name="hours" min="0"
                               class="form-control"
                               value="{{ old('hours') }}">
                    </div>

                    {{-- Split --}}
                    <div class="col-md-4">
                        <label class="form-label">Split Subject</label>
                        <select name="split" class="form-select">
                            <option value="0" {{ old('split', 0) == 0 ? 'selected' : '' }}>No</option>
                            <option value="1" {{ old('split') == 1 ? 'selected' : '' }}>Yes</option>
                        </select>
                    </div>

                    {{-- Syllabus Upload --}}
                    <div class="col-md-4">
                        <label class="form-label">Syllabus</label>
                        <input type="file" name="syllabus"
                               class="form-control @error('syllabus') is-invalid @enderror"
                               accept="application/pdf">
                        @error('syllabus') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    

                </div>

                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('subjects.index') }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="icon-base ti tabler-device-floppy me-1"></i>
                        Save
                    </button>

                    
                </div>

            </form>
        </div>
    </div>

</div>

@endsection