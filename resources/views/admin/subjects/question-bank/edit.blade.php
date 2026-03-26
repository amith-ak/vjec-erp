@extends('layouts.admin.app')

@section('content')
<div class="container-xxl container-p-y">

    {{-- Breadcrumb --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ url('admin/configurations') }}">
                        <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('subjects.index') }}">Subjects</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ url()->previous() }}">
                        Question Bank
                    </a>
                </li>
                <li class="breadcrumb-item active">Edit Question</li>
            </ol>
        </nav>

        <a href="{{ route('subject-modules.index',$subject_id) }}" class="btn btn-sm btn-outline-secondary">
            <i class="ti tabler-chevron-left me-1"></i> Back
        </a>
    </div>
    <h5 class="mb-4">Edit Question</h5>

    <div class="card">
        <div class="card-body">

            <form method="POST" action="{{ route('question-banks.update', $question->id) }}" enctype="multipart/form-data">
                @csrf
                {{-- @method('PUT') --}}

                <input type="hidden" name="subject_id" value="{{ $subject_id }}">

                {{-- Sub Module --}}
                <div class="mb-3">
                    <label class="form-label">Sub Module</label>
                    <select name="subject_sub_modules_id" class="form-select select2Basic">
                        <option value="">-- Select --</option>
                        @foreach($subModules as $sub)
                            <option value="{{ $sub->id }}"
                                @selected((int)$question->subject_sub_modules_id === (int)$sub->id)>
                                {{ $sub->sub_module_no }} - {{ $sub->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Question --}}
                <div class="mb-3">
                    <label class="form-label">Question</label>
                    <textarea name="question" class="form-control" rows="4">{{ $question->question }}</textarea>
                </div>

                <div class="row">

                    {{-- Type --}}
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select">
                            <option value="">-- Select --</option>
                            <option value="1" {{ $question->type == 1 ? 'selected' : '' }}>Descriptive</option>
                            <option value="2" {{ $question->type == 2 ? 'selected' : '' }}>MCQ</option>
                            <option value="3" {{ $question->type == 3 ? 'selected' : '' }}>Numerical</option>
                            <option value="4" {{ $question->type == 4 ? 'selected' : '' }}>Diagram</option>
                        </select>
                    </div>

                    {{-- Difficulty --}}
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Difficulty</label>
                        <select name="difficulty_level" class="form-select">
                            <option value="">-- Select --</option>
                            <option value="1" {{ $question->difficulty_level == 1 ? 'selected' : '' }}>Easy</option>
                            <option value="2" {{ $question->difficulty_level == 2 ? 'selected' : '' }}>Medium</option>
                            <option value="3" {{ $question->difficulty_level == 3 ? 'selected' : '' }}>Hard</option>
                        </select>
                    </div>

                    {{-- Mark --}}
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Mark</label>
                        <input type="number" name="mark" class="form-control" value="{{ $question->mark }}">
                    </div>

                    {{-- Has Diagram --}}
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Has Diagram?</label>
                        <select name="have_diagram" class="form-select">
                            <option value="0" {{ $question->have_diagram == 0 ? 'selected' : '' }}>No</option>
                            <option value="1" {{ $question->have_diagram == 1 ? 'selected' : '' }}>Yes</option>
                        </select>
                    </div>

                    {{-- Diagram Section --}}
                    <div class="col-12 mb-3 {{ $question->have_diagram ? '' : 'd-none' }}" id="diagramSection">

                        <label>Existing Diagrams</label>
                        <div class="d-flex flex-wrap gap-2 mb-2">

                            @foreach($question->diagrams as $diagram)
                                <div class="position-relative">
                                    <img src="{{ asset('storage/'.$diagram->diagram) }}"
                                         style="width:100px;height:100px;object-fit:cover;">

                                    <button type="button"
                                            class="btn btn-danger btn-sm position-absolute top-0 end-0 remove-existing"
                                            data-id="{{ $diagram->id }}">
                                        X
                                    </button>

                                    <input type="hidden" name="existing_diagrams[]" value="{{ $diagram->id }}">
                                </div>
                            @endforeach
                        </div>

                        {{-- <input type="hidden" name="deleted_diagrams[]" id="deletedDiagrams"> --}}

                        <label>Add New Diagrams</label>
                        <div id="diagramInputs">
                            <input type="file" name="diagrams[]" class="form-control mb-2">
                        </div>

                        <button type="button" id="addMoreDiagram" class="btn btn-sm btn-primary">
                            + Add More
                        </button>
                    </div>

                </div>

                {{-- Parent --}}
                <div class="mb-3">
                    <label class="form-label">Parent Question</label>
                    <select name="parent_id" class="form-select select2Basic">
                        <option value="">-- None --</option>
                        @foreach($parentQuestions as $q)
                            <option value="{{ $q->id }}"
                                @selected((int)$question->parent_id === (int)$q->id)>
                                {{ \Str::limit(strip_tags($q->question), 80) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- CO + Bloom --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Course Outcome</label>
                        <select name="co_id" class="form-select">
                            @foreach($courseOutcomes as $co)
                                <option value="{{ $co->id }}"
                                    {{ $question->co_id == $co->id ? 'selected' : '' }}>
                                    {{ $co->co_number }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Bloom Level</label>
                        <select name="bloom_level_id" class="form-select">
                            @foreach($bloomLevels as $level)
                                <option value="{{ $level->id }}"
                                    {{ $question->bloom_level_id == $level->id ? 'selected' : '' }}>
                                    {{ $level->code }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4">

                    <a href="{{ route('subject-modules.index', $subject_id) }}"
                    class="btn btn-outline-secondary">
                        Cancel
                    </a>

                    <div>
                        <button type="submit" class="btn btn-success">
                            Update
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </div>
</div>
@endsection

@section('custom-scripts')
<script>
$(document).ready(function () {

    // ✅ Init Select2
    $('.select2Basic').select2({ width: '100%' });

    // ✅ Use setTimeout to run AFTER app.blade.php's select2 init
    setTimeout(function () {
        $('select[name="subject_sub_modules_id"]').val("{{ $question->subject_sub_modules_id }}").trigger('change');
        $('select[name="parent_id"]').val("{{ (string) $question->parent_id }}").trigger('change');
    }, 100);

    // Toggle diagram section
    $('select[name="have_diagram"]').on('change', function () {
        $('#diagramSection').toggleClass('d-none', $(this).val() != 1);
    });

    // Fix: append a hidden input per deleted ID
    let deleted = [];
    $(document).on('click', '.remove-existing', function () {
        let id = $(this).data('id');
        if (!deleted.includes(id)) {
            deleted.push(id);
            $('form').append(`<input type="hidden" name="deleted_diagrams[]" value="${id}">`);
        }
        $(this).closest('.position-relative').remove();
    });

    // Add more file inputs
    $('#addMoreDiagram').click(function () {
        $('#diagramInputs').append('<input type="file" name="diagrams[]" class="form-control mb-2">');
    });

});
</script>
@endsection