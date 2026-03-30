@extends('layouts.admin.app')

@section('content')
<style>
    .act-btn {
        min-width: 120px;
        text-align: center;
    }

    /* Mobile fix */
    @media (max-width: 576px) {
        .act-btn {
            min-width: auto;
            /* width: 100%; */
        }
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">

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
                <li class="breadcrumb-item active">Add Question</li>
            </ol>
        </nav>

        <a href="{{ route('subject-modules.index',$subject_id) }}" class="btn btn-sm btn-outline-secondary">
            <i class="ti tabler-chevron-left me-1"></i> Back
        </a>
    </div>

    <h5 class="mb-4">Add Question</h5>

    <div class="card">
        <div class="card-body">

            <form method="POST" action="{{ route('question-banks.store') }}" id="questionForm" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="subject_id" value="{{ $subject_id }}">


                <div class=" mb-3">
                <label class="form-label">Sub Module</label>
                    <select name="subject_sub_modules_id" class="form-select select2Basic">
                        <option value="">-- Select Sub Module --</option>
                        @foreach($subModules as $sub)
                            <option value="{{ $sub->id }}">
                                {{ $sub->sub_module_no }} - {{ $sub->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Question --}}
                <div class="mb-3">
                    <label class="form-label">Question</label>
                    <textarea name="question" class="form-control" rows="4" required></textarea>
                </div>

                {{-- Row --}}
                <div class="row">

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select">
                            <option value="">-- Select --</option>
                            <option value="1">Descriptive</option>
                            <option value="2">MCQ</option>
                            <option value="3">Numerical</option>
                            <option value="4">Diagram Based</option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Difficulty</label>
                        <select name="difficulty_level" class="form-select">
                            <option value="">-- Select --</option>
                            <option value="1">Easy</option>
                            <option value="2">Medium</option>
                            <option value="3">Hard</option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Mark</label>
                        <input type="number" name="mark" class="form-control">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Has Diagram?</label>
                        <select name="have_diagram" class="form-select">
                            <option value="0">No</option>
                            <option value="1">Yes</option>
                        </select>
                    </div>

                    <div class="col-12 mb-3 d-none" id="diagramSection">
                        <label class="form-label">Upload Diagrams</label>

                        <div id="diagramInputs">
                            <div class="d-flex gap-2 mb-2 diagram-row">
                                <input type="file" name="diagrams[]" class="form-control" accept="image/*">
                                <button type="button" class="btn btn-danger btn-remove d-none">X</button>
                            </div>
                        </div>

                        <button type="button" class="btn btn-sm btn-primary" id="addMoreDiagram">
                            + Add More Diagrams
                        </button>

                        <div id="previewContainer" class="mt-2 d-flex flex-wrap gap-2"></div>

                        <small class="text-muted">You can upload multiple images. max size 1MB per image</small>

                        <div id="previewContainer" class="mt-2 d-flex flex-wrap gap-2"></div>
                    </div>

                </div>

                {{-- Parent Question (for variations) --}}
                <div class="mb-3">
                    <label class="form-label">Parent Question (Optional)</label>
                    <select name="parent_id" class="form-select select2Basic">
                        <option value="">-- None (Main Question) --</option>

                        @foreach($parentQuestions as $q)
                            <option value="{{ $q->id }}">
                                {{ \Illuminate\Support\Str::limit(strip_tags($q->question), 80) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Course Outcome</label>
                        <select name="co_id" class="form-select select2Basic">
                            <option value="">-- Select CO --</option>
                            @foreach($courseOutcomes as $co)
                                <option value="{{ $co->id }}">
                                    {{ $co->co_number }} - {{ $co->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Bloom Level</label>
                        <select name="bloom_level_id" class="form-select select2Basic">
                            <option value="">-- Select Level --</option>
                            @foreach($bloomLevels as $level)
                                <option value="{{ $level->id }}">
                                    {{ $level->code }} - {{ $level->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- <div class="col-md-4 mb-3">
                    <label class="form-label">Course Outcome</label>
                    <select name="co_id" class="form-select select2Basic">
                        <option value="">-- Select CO --</option>
                        @foreach($courseOutcomes as $co)
                            <option value="{{ $co->id }}">
                                {{ $co->co_number }} - {{ $co->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label class="form-label">Bloom Level</label>
                    <select name="bloom_level_id" class="form-select select2Basic">
                        <option value="">-- Select Level --</option>
                        @foreach($bloomLevels as $level)
                            <option value="{{ $level->id }}">
                                {{ $level->code }} - {{ $level->title }}
                            </option>
                        @endforeach
                    </select>
                </div> --}}
                {{-- Actions --}}
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <a href="{{ route('subject-modules.index', $subject_id) }}" class="btn btn-outline-secondary act-btn">Cancel</a>
                    <div class="d-flex gap-2">
                        <button type="submit" name="action" value="add_next" class="btn btn-primary act-btn">Add Next</button>
                        <button type="submit" name="action" value="completed" class="btn btn-success act-btn">Completed</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection

@section('custom-scripts')
<script>
    $(document).ready(function() {
        $('.select2Basic').select2({
            width: '100%',
            placeholder: '-- Search Question --',
            allowClear: true
        });
    });


$(document).ready(function () {

    // Toggle diagram upload
    $('select[name="have_diagram"]').on('change', function () {
        if ($(this).val() == "1") {
            $('#diagramSection').removeClass('d-none');
        } else {
            $('#diagramSection').addClass('d-none');
            $('#previewContainer').html('');
        }
    });

    // Image preview
    $(document).on('change', 'input[name="diagrams[]"]', function () {

        let preview = $('#previewContainer');
        preview.html('');

        $('input[name="diagrams[]"]').each(function () {
            let file = this.files[0];

            if (file) {
                let reader = new FileReader();

                reader.onload = function (e) {
                    preview.append(`
                        <img src="${e.target.result}" 
                            style="width:100px;height:100px;object-fit:cover;border-radius:6px;">
                    `);
                };

                reader.readAsDataURL(file);
            }
        });
    });

});

//Add more diagram images
$('#addMoreDiagram').on('click', function () {
    let newRow = `
        <div class="d-flex gap-2 mb-2 diagram-row">
            <input type="file" name="diagrams[]" class="form-control" accept="image/*">
            <button type="button" class="btn btn-danger btn-remove">X</button>
        </div>
    `;
    $('#diagramInputs').append(newRow);
});

// Remove input
$(document).on('click', '.btn-remove', function () {
    $(this).closest('.diagram-row').remove();
});
</script>
@endsection