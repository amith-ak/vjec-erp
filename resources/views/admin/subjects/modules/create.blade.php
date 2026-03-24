@extends('layouts.admin.app')

@section('content')
<style>
    @media (max-width: 768px) {
        #subModuleTable {
            display: block;
            overflow-x: auto;
            white-space: nowrap;
        }

        #subModuleTable td input[type="text"] {
            min-width: 200px !important;
        }

        #subModuleTable td:first-child input[type="text"] {
            min-width: 120px !important;
        }

        #subModuleTable .title-column {
            min-width: 250px;
        }
    }

    #subModuleTable td input[type="text"] {
        min-width: 250px;
    }

    #subModuleTable td:first-child input[type="text"] {
        min-width: 150px;
    }

    .action-btn {
        min-width: 91px;
        text-align: center;
    }
</style>
<div class="container-xxl flex-grow-1 container-p-y">

    {{-- Breadcrumb --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ url('admin/configurations') }}">
                        <i class="icon-base ti tabler-settings-cog me-1"></i>
                        Configurations
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('subjects.index') }}">
                        {{-- <i class="icon-base ti tabler-book me-1"></i> --}}
                        Subjects
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('subject-modules.index',$subject->id) }}">
                        {{-- <i class="icon-base ti tabler-book me-1"></i> --}}
                        Modules - {{ $subject->title }}
                    </a>
                </li>
                <li class="breadcrumb-item active">
                    Add New
                </li>
            </ol>
        </nav>

        <a href="{{ route('subject-modules.index',$subject->id) }}"
            class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i> Back
        </a>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">Add Module - {{ $subject->title }}</h5>

        {{-- <a href="{{ route('subject-modules.index',$subject->id) }}"
        class="btn btn-sm btn-outline-secondary">
        <i class="icon-base ti tabler-chevron-left me-1"></i> Back
        </a> --}}
    </div>

    <div class="card">
        <div class="card-body">

            <form method="POST"
                action="{{ route('subject-modules.store',$subject->id) }}">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Module Number</label>
                        <select name="module_no" class="form-select" required>
                            <option value="">-- Select Module Number --</option>
                            @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                        </select>
                        @error('module_no')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Hours</label>
                        <input type="number" name="hours" class="form-control" required>
                        @error('hours')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required>
                    @error('title')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea name="content" class="form-control"></textarea>
                    @error('content')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Resource</label>
                    <input type="text" name="resource" class="form-control">
                    @error('resource')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="row">
                    {{-- <div class="col-md-6 mb-3">
                        <label class="form-label">Bloom's Taxonomy Level</label>
                        <select name="bloom_level_id" id="bloom_level_id" class="form-control select2Basic" required>
                            <option value="">-- Select --</option>
                            @foreach($bloom_levels as $level)
                            <option value="{{ $level->id }}">
                                {{ $level->code}} ({{$level->title}})
                            </option>
                            @endforeach
                        </select>
                        @error('bloom_level_id')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div> --}}
                    
                </div>



                <h6 class="mt-4">Sub Modules</h6>

                <table class="table table-bordered" id="subModuleTable">
                    <thead>
                        <tr>
                            <th width="180">Sub Module No</th>
                            <th class="title-column">Title</th>
                            <th width="80">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>
                                <input type="text" name="sub_module_no[]" class="form-control" placeholder="1.1">
                            </td>

                            <td>
                                <input type="text" name="sub_module_title[]" class="form-control" style="min-width: 250px;">
                            </td>

                            <td>
                                <button type="button" class="btn btn-danger btn-sm removeRow">
                                    X
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="d-flex justify-content-between align-items-center mt-2">
                    <div style="margin-left: 18px;">
                        <button type="button" class="btn btn-sm btn-primary" id="addRow" style="height: 38px;">
                            <i class="ti tabler-plus me-2"></i> Add Sub Module
                        </button>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('subject-modules.index', $subject->id) }}"
                            class="btn btn-outline-secondary action-btn" style="height: 38px;">
                            Cancel
                        </a>
                        <button class="btn btn-success action-btn" style="height: 38px;">
                            Save
                        </button>
                    </div>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection

@section('custom-scripts')
<script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>

<script>
    $(document).ready(function() {
        // $('.select2Basic').select2({
        //     width: '100%'
        // });
        $('#addRow').click(function() {

            let row = `
        <tr>
            <td>
                <input type="text" name="sub_module_no[]" class="form-control" placeholder="1.1">
            </td>

            <td>
                <input type="text" name="sub_module_title[]" class="form-control">
            </td>

            <td>
                <button type="button" class="btn btn-danger btn-sm removeRow">X</button>
            </td>
        </tr>
        `;

            $('#subModuleTable tbody').append(row);

        });

        $(document).on('click', '.removeRow', function() {
            $(this).closest('tr').remove();
        });

    });
</script>
@endsection