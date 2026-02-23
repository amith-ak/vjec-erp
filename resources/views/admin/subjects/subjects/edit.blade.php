@extends('layouts.admin.app')

@section('content')

<div class="container-xxl flex-grow-1 container-p-y">

    {{-- Breadcrumb --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('subjects.index') }}">
                        <i class="icon-base ti tabler-book me-1"></i>
                        Subjects
                    </a>
                </li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>

        <a href="{{ route('subjects.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i> Back
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Edit Subject</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('subjects.update', $subject->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    {{-- Code --}}
                    <div class="col-md-4">
                        <label class="form-label">Subject Code *</label>
                        <input type="text"
                               name="code"
                               class="form-control @error('code') is-invalid @enderror"
                               value="{{ old('code', $subject->code) }}">
                        @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Title --}}
                    <div class="col-md-8">
                        <label class="form-label">Title *</label>
                        <input type="text"
                               name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $subject->title) }}">
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Abbreviation --}}
                    <div class="col-md-4">
                        <label class="form-label">Abbreviation</label>
                        <input type="text"
                               name="abbreviation"
                               class="form-control"
                               value="{{ old('abbreviation', $subject->abbreviation) }}">
                    </div>

                    {{-- Scheme --}}
                    <div class="col-md-4">
                        <label class="form-label">Scheme</label>
                        <select name="scheme_id" class="form-select">
                            <option value="">Select Scheme</option>
                            @foreach($schemes as $scheme)
                                <option value="{{ $scheme->id }}"
                                    {{ old('scheme_id', $subject->scheme_id) == $scheme->id ? 'selected' : '' }}>
                                    {{ $scheme->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Type --}}
                    <div class="col-md-4">
                        <label class="form-label">Subject Type</label>
                        <select name="subject_types_id" class="form-select">
                            <option value="">Select Type</option>
                            @foreach($types as $type)
                                <option value="{{ $type->id }}"
                                    {{ old('subject_types_id', $subject->subject_types_id) == $type->id ? 'selected' : '' }}>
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
                                    {{ old('subject_category_id', $subject->subject_category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Credit --}}
                    <div class="col-md-2">
                        <label class="form-label">Credit</label>
                        <input type="number"
                               name="credit"
                               min="0"
                               class="form-control"
                               value="{{ old('credit', $subject->credit) }}">
                    </div>

                    {{-- CIE --}}
                    <div class="col-md-2">
                        <label class="form-label">CIE Marks</label>
                        <input type="number"
                               name="cie"
                               min="0"
                               class="form-control"
                               value="{{ old('cie', $subject->cie) }}">
                    </div>

                    {{-- ESE --}}
                    <div class="col-md-2">
                        <label class="form-label">ESE Marks</label>
                        <input type="number"
                               name="ese"
                               min="0"
                               class="form-control"
                               value="{{ old('ese', $subject->ese) }}">
                    </div>

                    {{-- Hours --}}
                    <div class="col-md-2">
                        <label class="form-label">Hours</label>
                        <input type="number"
                               name="hours"
                               min="0"
                               class="form-control"
                               value="{{ old('hours', $subject->hours) }}">
                    </div>

                    {{-- Split --}}
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="form-check">
                            <input type="hidden" name="split" value="0">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="split"
                                   value="1"
                                   {{ old('split', $subject->split) ? 'checked' : '' }}>
                            <label class="form-check-label">
                                Split Subject
                            </label>
                        </div>
                    </div>

                    {{-- Syllabus --}}
                    <div class="col-md-6">
                        <label class="form-label">Syllabus (PDF)</label>
                        <input type="file"
                               name="syllabus"
                               class="form-control @error('syllabus') is-invalid @enderror"
                               accept="application/pdf">

                        @if($subject->syllabus)
                            <div class="mt-2">
                                <a href="{{ asset('storage/'.$subject->syllabus) }}"
                                   target="_blank"
                                   class="text-primary">
                                   <i class="icon-base ti tabler-file-text me-1"></i>
                                   View Current Syllabus
                                </a>
                            </div>
                        @endif

                        @error('syllabus') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Status --}}
                    <div class="col-md-3 d-flex align-items-end">
                        <div class="form-check">
                            <input type="hidden" name="status" value="0">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="status"
                                   value="1"
                                   {{ old('status', $subject->status) ? 'checked' : '' }}>
                            <label class="form-check-label">
                                Active
                            </label>
                        </div>
                    </div>

                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="icon-base ti tabler-device-floppy me-1"></i>
                        Update
                    </button>

                    <a href="{{ route('subjects.index') }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>

</div>

@endsection