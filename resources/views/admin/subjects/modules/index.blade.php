@extends('layouts.admin.app')

@section('content')
<style>
    .swal-btn {
        min-width: 140px;
    }

    .toggle-sub {
        transition: transform .2s ease;
    }

    tr.shown .toggle-sub {
        transform: rotate(90deg);
    }

    .is-invalid {
        border-color: red;
    }

    .nav-align-top,
    .tab-content {
        padding-left: 0 !important;
    }

    .tab-content {
        padding-right: 0 !important;
    }

    #modulesTable tbody tr {
        cursor: pointer;
    }

    #modulesTable tbody tr button,
    #modulesTable tbody tr a,
    #modulesTable tbody tr input {
        cursor: default;
    }

    #modulesTable tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }

    .tab-btn {
        min-width: 180px;
        /* adjust as needed */
        text-align: center;
    }

    .corr-input {
        width: 60px;
        min-width: 60px;
        text-align: center;
    }

    .co-number-column {
        background: #d3d2d2 !important;
        font-weight: 600;
        text-align: center;
        vertical-align: middle;
        width: 20px;
        min-width: 20px;
        max-width: 20px;
        white-space: nowrap;
    }

    /* @media (max-width: 576px) {
    .nav.nav-pills {
        flex-wrap: nowrap;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .tab-btn {
        min-width: auto;
        flex: 1 1 auto;
        white-space: nowrap;
    }

    .nav-item {
        flex: 1;
    }
} */
    @media (max-width: 576px) {
        .nav.nav-pills {
            flex-direction: column;
        }

        .tab-btn {
            width: 100%;
        }
    }

    #questionBankTable tbody tr {
        cursor: pointer;
    }

    #questionBankTable tbody tr button,
    #questionBankTable tbody tr a {
        cursor: default;
    }

    #questionBankTable tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }

    /* .toggle-qsub {
    transition: transform .2s ease;
} */

    .qbank-expand-wrapper {
        padding: 16px 24px;
        background: var(--bs-body-bg);
    }

    .qbank-card {
        background: var(--bs-primary-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 8px;
        padding: 12px 18px;
        min-width: 150px;
    }

    .qbank-label {
        font-size: 11px;
        color: var(--bs-secondary-color);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 6px;
    }

    .qbank-value {
        font-size: 14px;
        color: var(--bs-body-color);
    }

    .qbank-question-box {
        background: var(--bs-primary-bg);
        border: 1px solid var(--bs-border-color);
        border-radius: 8px;
        padding: 14px 18px;
    }

    .toggle-sub,
    .toggle-qsub {
        transition: transform .2s ease;
    }

    tr.shown .toggle-sub,
    tr.shown .toggle-qsub {
        transform: rotate(90deg);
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
                <li class="breadcrumb-item active">
                    {{ $subject->title }}
                </li>
            </ol>
        </nav>

        <a href="{{ route('subjects.index') }}"
            class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i> Back
        </a>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="nav-align-top ">
                <ul class="nav nav-pills" role="tablist">
                    <li class="nav-item">
                        <button type="button" class="nav-link active btn tab-btn" role="tab" data-bs-toggle="tab"
                            data-bs-target="#nav-module" aria-controls="nav-module"
                            aria-selected="true">
                            Module
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link btn tab-btn" role="tab" data-bs-toggle="tab"
                            data-bs-target="#navs-co"
                            aria-controls="navs-co" aria-selected="false">
                            Course Outcome
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link btn tab-btn" role="tab" data-bs-toggle="tab"
                            data-bs-target="#navs-co-po-mapping"
                            aria-controls="navs-co-po-mapping" aria-selected="false">
                            CO-PO Mapping
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link btn tab-btn" role="tab" data-bs-toggle="tab"
                            data-bs-target="#navs-QnBank"
                            aria-controls="navs-QnBank" aria-selected="false">
                            Question Bank
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="tab-content">

        <div class="tab-pane fade" id="navs-co-po-mapping" role="tabpanel">
            <div class="card">
                <div class="card-body">
                    <form id="copoForm" method="POST" action="{{ route('copo.store') }}">
                        @csrf

                        <!-- Buttons -->

                        <div class="card">
                            <div class="card-body">
                                <h4 class="text-center mb-4 fw-bold">CO - PO Mapping</h4>
                                <div class="card-datatable table-responsive">
                                    <table id="copoTable" class="table table-bordered text-center align-middle">

                                        <!-- HEADER -->
                                        <thead class="table-light">
                                            <tr>
                                                <th class="co-number-column">CO</th>

                                                @foreach($pos as $po)
                                                <th>{{ $po->code }}</th>
                                                @endforeach

                                                @foreach($psos as $pso)
                                                <th>{{ $pso->code }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>

                                        <!-- BODY -->
                                        <tbody>
                                            @foreach($cos as $co)
                                            <tr>
                                                <td class="co-number-column">{{ $co->co_number }}</td>

                                                {{-- PO --}}
                                                @foreach($pos as $po)
                                                <td>
                                                    <input type="number" min="0"
                                                        name="mapping[{{ $co->id }}][po_{{ $po->id }}]"
                                                        class="form-control form-control text-center corr-input">

                                                    <div>
                                                        <a href="#"
                                                            class="text-danger small justify-btn"
                                                            data-co="{{ $co->id }}"
                                                            data-po="{{ $po->id }}"
                                                            data-po="{{ $pso->id }}">
                                                            Justify
                                                        </a>
                                                    </div>
                                                </td>
                                                @endforeach

                                                {{-- PSO --}}
                                                @foreach($psos as $pso)
                                                <td>
                                                    <input type="number" min="0"
                                                        name="mapping[{{ $co->id }}][pso_{{ $pso->id }}]"
                                                        class="form-control form-control-sm text-center corr-input">

                                                    <div>
                                                        <a href="#"
                                                            class="text-danger small justify-btn"
                                                            data-co="{{ $co->id }}"
                                                            data-po="{{ $po->id }}"
                                                            data-po="{{ $pso->id }}">
                                                            Justify
                                                        </a>
                                                    </div>
                                                </td>
                                                @endforeach
                                            </tr>
                                            @endforeach

                                            <!-- DIRECT ATTAINMENT -->
                                            <tr>
                                                <td class="fw-bold">Direct Attainment</td>
                                                @foreach($pos as $po)
                                                <td class="direct-cell"></td>
                                                @endforeach
                                                @foreach($psos as $pso)
                                                <td></td>
                                                @endforeach
                                            </tr>

                                            <!-- PO AVERAGE -->
                                            <tr>
                                                <td class="fw-bold">PO Average</td>

                                                @foreach($pos as $po)
                                                <td class="po-avg">0</td>
                                                @endforeach

                                                @foreach($psos as $pso)
                                                <td class="po-avg">0</td>
                                                @endforeach
                                            </tr>

                                        </tbody>
                                    </table>
                                    <div class="d-flex justify-content-end gap-2 mt-2">
                                        <a class="btn btn-secondary" href="javascript:history.back()">Back</a>
                                        <button type="submit" class="btn btn-primary ">Save</button>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="justifyModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">

                                        <div class="modal-header">
                                            <h5 class="modal-title">Justification Value</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">

                                            <input type="hidden" id="modal_co_id">
                                            <input type="hidden" id="modal_po_id">

                                            <div class="col-12 mb-3">
                                                <label class="form-label">Justification</label>
                                                <input type="text" id="justification" class="form-control" placeholder="Enter justification">
                                            </div>

                                        </div>

                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button class="btn btn-primary" id="saveJustification">Save</button>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>


                    </form>

                    <div id="justificationSection" style="display:none;">

                        <div class="card mt-1">
                            <div class="card-body">
                                <h5 class="mt-4 text-center fw-bold ">
                                    CO - PO - PSO Justification
                                </h5>
                                <div class="card-datatable table-responsive">
                                    <table class="datatables-basic table border-top">
                                        <thead>
                                            <tr>
                                                <th>CO</th>
                                                <th>PO/PSO</th>
                                                <th>Value</th>
                                                <th>Justification</th>
                                            </tr>
                                        </thead>
                                        <tbody id="justificationBody"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="tab-pane fade show active" id="nav-module" role="tabpanel">
            <div class="card ">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <a href="{{ route('subject-modules.create',$subject->id) }}"
                                class="btn btn-primary float-end">
                                {{-- <i class="icon-base ti tabler-plus me-1"></i>  --}}
                                Add Module
                            </a>
                        </div>
                    </div>
                    <div class="offcanvas offcanvas-end" tabindex="-1" id="assignCOCanvas" aria-labelledby="assignCOCanvasLabel">
                        <div class="offcanvas-header border-bottom pb-1">
                            <h5 class="offcanvas-title" id="assignCOCanvasLabel">Assign CO to Module</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                        </div>
                        <div class="offcanvas-body">
                            <form id="assignCOForm">
                                @csrf
                                <input type="hidden" name="module_id" id="assign_module_id">

                                <div id="assign-co-forms-container">
                                    <div class="assign-co-form mb-3 position-relative">
                                        <h6>Module Outcome <span class="count">1</span></h6>
                                        <div class="mb-3">
                                            <label>Course Outcome</label>
                                            <select name="forms[0][course_outcome_id]" class="form-select assign-co-select" required>
                                                <option value="">-- Select --</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label>Weightage</label>
                                            <input type="number" name="forms[0][weightage]" class="form-control" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-3">
                                    <button type="submit" id="add-assign-co-form" class="btn btn-info text-white">+</button>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                        </div>
                        </form>
                    </div>
                </div>
                <div class="card-datatable table-responsive ">
                    <table class="table border-top" id="modulesTable">
                        <thead>
                            <tr>
                                {{-- <th>#</th> --}}
                                <th width="20"></th>
                                <th>Module No</th>
                                <th>Title</th>
                                <th>Status</th>
                                 <th>Bloom level</th>
                                <th>Action</th>
                             
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="navs-QnBank" role="tabpanel">
            <div class="card">
                <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-12">
                    <a href="{{ route('question-banks.create', $subject->id) }}"
                        class="btn btn-primary float-end">
                        {{-- <i class="icon-base ti tabler-plus me-1"></i>  --}}
                        Add Question
                    </a>
                </div>
            </div>

                    <div class="card-datatable table-responsive">
                        {{-- <table class="table border-top" id="questionBankTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Question</th>
                            <th>Type</th>
                            <th>Mark</th>
                            <th>Difficulty</th>
                            <th>Usage</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table> --}}
                        <table class="table border-top" id="questionBankTable">
                            <thead>
                                <tr>
                                    <th width="20"></th>
                                    <th>#</th>
                                    <th>Module</th>
                                    <th>Question</th>
                                    <th>Mark</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="tab-pane fade" id="navs-co" role="tabpanel">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <a class="btn btn-primary text-white float-end" data-bs-toggle="offcanvas" data-bs-target="#addCourseOutcomeCanvas">
                            {{-- <i class="icon-base ti tabler-plus me-1"></i>  --}}
                            Add Course Outcome
                        </a>
                    </div>

                </div>

                <div class="offcanvas offcanvas-end {{ $errors->any() ? 'show' : '' }}" id="addCourseOutcomeCanvas" tabindex="-1"
                    style="{{ $errors->any() ? 'visibility:visible;' : '' }}">
                    <div class="offcanvas-header border-bottom">
                        <h5 class="offcanvas-title">Add Course Outcome </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                    </div>

                    <div class="offcanvas-body">
                        <form id="coForm" method="POST">
                            @csrf
                            <input type="hidden" name="subject_id" value="{{ $subject->id }}">

                            <div id="co-forms-container">
                                <div class="co-form mb-3">
                                    <h5>Course Outcome <span class="count">1</span></h5>

                                    <div class="row">
                                        <div class="col-sm-6 mb-3">
                                            <label>CO Number</label>
                                            <input type="text" name="forms[0][co_number]" class="form-control" required placeholder="CO1">

                                        </div>
                                        <div class="col-sm-6 mb-3">
                                            <label>Bloom Level</label>
                                            <select name="forms[0][bloom_level_id]" class="form-select" required>
                                                <option value="">-- Select --</option>

                                            </select>
                                        </div>

                                        <div class="col-sm-12 mb-3">
                                            <label>Title</label>
                                            <input type="text" name="forms[0][title]" class="form-control" required>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <button type="button" id="add-co-form" class="btn btn-info text-white">
                                    +
                                </button>
                                <button type="submit" class="btn btn-success">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="offcanvas offcanvas-end" id="editCourseOutcomeCanvas" tabindex="-1">
                    <div class="offcanvas-header border-bottom">
                        <h5>Edit Course Outcome</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                    </div>

                    <div class="offcanvas-body">
                        <form id="editCoForm">
                            @csrf
                            <input type="hidden" name="id" id="edit_id">

                            <div class="row">
                                <div class="col-sm-6 mb-3">
                                    <label>CO Number</label>
                                    <input type="text" name="co_number" id="edit_co_number" class="form-control">
                                    <small class="text-danger error-co_number"></small>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <label>Bloom Level</label>
                                    <select name="bloom_level_id" id="edit_bloom_level" class="form-select"></select>
                                    <small class="text-danger error-bloom_level_id"></small>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label>Title</label>
                                <input type="text" name="title" id="edit_title" class="form-control">
                                <small class="text-danger error-title"></small>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Back</button>
                                <button type="submit" class="btn btn-primary me-2">Update</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card-datatable table-responsive ">
                    <table class="table border-top " id="coTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>CO Number</th>
                                <th>Title</th>
                                <th>Bloom Knowledge Level</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

@endsection

@section('custom-scripts')
<script>
    function loadBloomLevels(selectElement, selectedId = null) {
        $.ajax({
            url: '/admin/get-bloom-levels',
            type: 'GET',
            success: function(data) {

                let options = '<option value="">-- Select --</option>';

                data.forEach(function(item) {
                    let selected = (item.id == selectedId) ? 'selected' : '';
                    options += `<option value="${item.id}" ${selected}>${item.code}</option>`;
                });

                selectElement.html(options);
            },
            error: function(err) {
                console.log(err);
            }
        });
    }
    $(document).ready(function() {
        let firstSelect = $('#co-forms-container').find('select').first();
        loadBloomLevels(firstSelect);
    });
    $(function() {

        let table = $('#modulesTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('subject-modules.index',$subject->id) }}",

            columns: [{
                    data: null,
                    defaultContent: '<i class="icon-base ti tabler-chevron-right toggle-sub text-primary"></i>',
                    orderable: false,
                    searchable: false,
                    className: 'text-center'
                },
                {
                    data: 'module_no'
                },
                {
                    data: 'title'
                },
                {
                    data: 'status_badge',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'action',
                    orderable: false,
                    searchable: false
                },
            ]
        });
        let coTable;

        function loadCoTable() {
            if (!$.fn.DataTable.isDataTable('#coTable')) {
                coTable = $('#coTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: "{{ route('subject-course-outcomes.index', $subject->id) }}",

                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex'
                        },
                        {
                            data: 'co_number',
                            name: 'co_number'
                        },
                        {
                            data: 'title',
                            name: 'title'
                        },
                        {
                            data: 'bloom_level',
                            name: 'bloom_level'
                        },
                        {
                            data: 'status_badge',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'action',
                            orderable: false,
                            searchable: false
                        },
                    ]
                });
            } else {
                coTable.ajax.reload();
            }
        }

        // When tab clicked
        $('button[data-bs-target="#navs-co"]').on('shown.bs.tab', function() {
            loadCoTable();
        });

        // ALSO trigger if already active
        $(document).ready(function() {
            if ($('#navs-co').hasClass('show') || $('#navs-co').hasClass('active')) {
                loadCoTable();
            }
        });


        // Whole row clickable
        $('#modulesTable tbody').on('click', 'tr', function(e) {

            // Prevent trigger when clicking buttons or links
            if ($(e.target).closest('button, a, form').length) {
                return;
            }

            let tr = $(this);
            let row = table.row(tr);

            if (!row.data()) return;

            // If already open → collapse it
            if (row.child.isShown()) {

                row.child.hide();
                tr.removeClass('shown');

                tr.find('.toggle-sub')
                    .removeClass('ti-chevron-down')
                    .addClass('ti-chevron-right');

                return;
            }

            // Collapse all other rows
            table.rows().every(function() {
                if (this.child.isShown()) {
                    this.child.hide();
                    $(this.node()).removeClass('shown');
                    $(this.node()).find('.toggle-sub')
                        .removeClass('ti-chevron-down')
                        .addClass('ti-chevron-right');
                }
            });

            // Open clicked row
            row.child(row.data().submodules).show();
            tr.addClass('shown');

            tr.find('.toggle-sub')
                .removeClass('ti-chevron-right')
                .addClass('ti-chevron-down');

        });

    });
    // let qBankTable;

    // function loadQBankTable() {
    //     if (!$.fn.DataTable.isDataTable('#questionBankTable')) {
    //         qBankTable = $('#questionBankTable').DataTable({
    //             processing: true,
    //             serverSide: true,
    //             ajax: "{{ route('question-banks.index', $subject->id) }}",

    //             columns: [
    //                 { 
    //                     data: 'DT_RowIndex', 
    //                     name: 'DT_RowIndex',
    //                     orderable: false,
    //                     searchable: false
    //                 },
    //                 { data: 'question_short', name: 'question' },
    //                 { data: 'type_badge', orderable: false, searchable: false },
    //                 { data: 'mark' },
    //                 { data: 'difficulty_badge', orderable: false, searchable: false },
    //                 { data: 'usage_count' },
    //                 { data: 'status_badge', orderable: false, searchable: false },
    //                 { data: 'action', orderable: false, searchable: false },
    //             ]
    //         });
    //     } else {
    //         qBankTable.ajax.reload();
    //     }
    // }
    // $('button[data-bs-target="#navs-QnBank"]').on('shown.bs.tab', function() {
    //     loadQBankTable();
    // });
    let qBankTable;

    function loadQBankTable() {
        if (!$.fn.DataTable.isDataTable('#questionBankTable')) {
            qBankTable = $('#questionBankTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('question-banks.index', $subject->id) }}",
                columns: [{
                        data: null,
                        defaultContent: '<i class="icon-base ti tabler-chevron-right toggle-qsub text-primary"></i>',
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        width: '20px'
                    },
                    {
                        data: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },

                    {
                        data: 'module_no',
                        name: 'module_no'
                    }, // ✅ NEW COLUMN

                    {
                        data: 'question_short',
                        name: 'question'
                    },
                    {
                        data: 'mark'
                    },
                    {
                        data: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]
            });

            // ✅ Expandable row click
            $('#questionBankTable tbody').on('click', 'tr', function(e) {

                if ($(e.target).closest('button, a, form').length) return;

                let tr = $(this);
                let row = qBankTable.row(tr);

                if (!row.data()) return;

                if (row.child.isShown()) {
                    row.child.hide();
                    tr.removeClass('shown');
                    tr.find('.toggle-qsub').removeClass('ti-chevron-down').addClass('ti-chevron-right');
                    return;
                }

                // Collapse all others
                qBankTable.rows().every(function() {
                    if (this.child.isShown()) {
                        this.child.hide();
                        $(this.node()).removeClass('shown');
                        $(this.node()).find('.toggle-qsub')
                            .removeClass('ti-chevron-down')
                            .addClass('ti-chevron-right');
                    }
                });

                // Build expanded content
                let d = row.data();
                let expandHtml = `
            <div class="qbank-expand-wrapper">

                <div class="d-flex flex-wrap gap-3 mb-3">

                    <div class="qbank-card">
                        <div class="qbank-label">Type</div>
                        <div class="qbank-value">${d.type_badge ?? '-'}</div>
                    </div>

                    <div class="qbank-card">
                        <div class="qbank-label">Difficulty</div>
                        <div class="qbank-value">${d.difficulty_badge ?? '-'}</div>
                    </div>

                    <div class="qbank-card">
                        <div class="qbank-label">Mark</div>
                        <div class="qbank-value fw-semibold">${d.mark ?? '-'}</div>
                    </div>

                    <div class="qbank-card">
                        <div class="qbank-label">Course Outcome</div>
                        <div class="qbank-value">${d.co ?? '-'}</div>
                    </div>

                    <div class="qbank-card">
                        <div class="qbank-label">Bloom Level</div>
                        <div class="qbank-value">${d.bloom ?? '-'}</div>
                    </div>

                    <div class="qbank-card">
                        <div class="qbank-label">Status</div>
                        <div class="qbank-value">${d.status_badge ?? '-'}</div>
                    </div>

                    <div class="qbank-card">
                        <div class="qbank-label">Sub Module</div>
                        <div class="qbank-value">${d.sub_module ?? '-'}</div>
                    </div>

                </div>

                <div class="qbank-question-box">
                    <div class="qbank-label">Full Question</div>
                    <div class="qbank-value" style="line-height:1.7;">
                        ${d.question_full ?? '-'}
                    </div>
                </div>

            </div>
            `;

                row.child(expandHtml).show();
                tr.addClass('shown');
                tr.find('.toggle-qsub').removeClass('ti-chevron-right').addClass('ti-chevron-down');
            });

        } else {
            qBankTable.ajax.reload();
        }
    }

    $('button[data-bs-target="#navs-QnBank"]').on('shown.bs.tab', function() {
        loadQBankTable();
    });

    $(document).ready(function() {
        if ($('#navs-QnBank').hasClass('show') || $('#navs-QnBank').hasClass('active')) {
            loadQBankTable();
        }
    });

    // load if already active
    $(document).ready(function() {
        if ($('#navs-QnBank').hasClass('show') || $('#navs-QnBank').hasClass('active')) {
            loadQBankTable();
        }
    });
    document.addEventListener('click', function(e) {

        const button = e.target.closest('.btn-delete-module');
        if (!button) return;

        e.preventDefault();

        const form = button.closest('.delete-form');
        if (!form) return;

        Swal.fire({
            title: 'Are you sure?',
            text: 'Deleting this module will also delete all related sub-modules. This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Confirm',
            cancelButtonText: 'Cancel',
            reverseButtons: true,
            buttonsStyling: false,
            customClass: {
                confirmButton: 'btn btn-danger swal-btn',
                cancelButton: 'btn btn-secondary me-2 swal-btn'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });

    });

    //add Course outcome
    let count = 1;

    $('#add-co-form').click(function() {

        let formHtml = `
       <div class="co-form mb-3   position-relative">
    
            <!--  REMOVE BUTTON -->
            <button type="button" class="btn btn-sm btn-danger remove-form"
                style="position:absolute; top:10px; right:10px;">
                ✕
            </button>
            <h5>Course Outcome <span class="count">${count + 1}</span></h5>

            <div class="row">
                <div class="col-sm-6 mb-3">
                    <label>CO Number</label>
                    <input type="text" name="forms[${count}][co_number]" class="form-control" required>
                </div>

                <div class="col-sm-6 mb-3">
                    <label>Bloom Level</label>
                    <select name="forms[${count}][bloom_level_id]" class="form-select" required></select>
                </div>

                <div class="col-sm-12 mb-3">
                    <label>Title</label>
                    <input type="text" name="forms[${count}][title]" class="form-control" required>
                </div>
            </div>
        </div>
    `;

        $('#co-forms-container').append(formHtml);

        // ALWAYS WORKS
        let newSelect = $('#co-forms-container').find('select').last();
        loadBloomLevels(newSelect);

        count++;
    });



    $(document).on('click', '.remove-form', function() {

        $(this).closest('.co-form').remove();

        //  Re-number forms
        $('#co-forms-container .co-form').each(function(index) {

            $(this).find('.count').text(index + 1);

            $(this).find('input, select').each(function() {
                let name = $(this).attr('name');

                if (name) {
                    name = name.replace(/forms\[\d+\]/, `forms[${index}]`);
                    $(this).attr('name', name);
                }
            });
        });

        //  update count
        count = $('#co-forms-container .co-form').length;
    });


    $('#coForm').submit(function(e) {
        e.preventDefault();

        $.ajax({
            url: "{{ route('course-outcomes.store') }}",
            type: "POST",
            data: $(this).serialize(),
            success: function(res) {

                $('#coTable').DataTable().ajax.reload();

                //  CLOSE OFFCANVAS
                let offcanvasEl = document.getElementById('addCourseOutcomeCanvas');
                let offcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl) ||
                    new bootstrap.Offcanvas(offcanvasEl);
                offcanvas.hide();

                //  RESET FORM (NO REBUILD)
                $('#coForm')[0].reset();

                // REMOVE EXTRA FORMS (keep only first)
                $('#co-forms-container .co-form:not(:first)').remove();

                //  RESET FIRST SELECT (reload bloom levels)
                let firstSelect = $('#co-forms-container').find('select').first();
                loadBloomLevels(firstSelect);

                //  RESET COUNT
                count = 1;

                // SUCCESS MESSAGE
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: res.message,
                    timer: 1500,
                    showConfirmButton: 'OK'
                });
            },
            error: function(err) {
                let errors = err.responseJSON.errors;

                let message = '';

                $.each(errors, function(key, value) {
                    message += value[0] + '<br>';
                });

                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    html: message
                });
            }
        });
    });


    //add Course outcome
    //Edit CO
    $(document).on('click', '.btn-edit', function() {

        // CLEAR OLD ERRORS FIRST
        $('#editCoForm')[0].reset(); // reset form values
        $('.text-danger').text(''); // remove error messages
        $('.form-control').removeClass('is-invalid'); // remove red border

        // SET NEW VALUES
        let id = $(this).data('id');
        let co = $(this).data('co');
        let title = $(this).data('title');
        let bloom = $(this).data('bloom');
        $('#edit_id').val(id);
        $('#edit_co_number').val(co);
        $('#edit_title').val(title);
        loadBloomLevels($('#edit_bloom_level'), bloom);

        // OPEN OFFCANVAS
        let offcanvas = new bootstrap.Offcanvas(document.getElementById('editCourseOutcomeCanvas'));
        offcanvas.show();
    });
    $('#editCoForm').submit(function(e) {
        e.preventDefault();

        // clear old errors
        $('.text-danger').text('');
        $('.form-control').removeClass('is-invalid');

        $.ajax({
            url: "{{ route('course-outcomes.update') }}",
            type: "POST",
            data: $(this).serialize(),

            success: function(res) {

                $('#coTable').DataTable().ajax.reload();

                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: res.message,
                    confirmButtonText: 'OK'
                }).then(() => {
                    let offcanvasEl = document.getElementById('editCourseOutcomeCanvas');
                    let offcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl);
                    offcanvas.hide();
                });
            },

            error: function(err) {

                let errors = err.responseJSON.errors;

                $.each(errors, function(key, value) {

                    $('#edit_' + key).addClass('is-invalid');
                    $('.error-' + key).text(value[0]);
                });
            }
        });
    });

    //delete CO
    $(document).on('click', '.btn-delete', function() {

        let id = $(this).data('id');

        Swal.fire({
            title: 'Confirm Deletion',
            text: 'Are you sure you want to delete this Course Outcome?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel',
            reverseButtons: true,
            buttonsStyling: false,
            customClass: {
                confirmButton: 'btn btn-danger swal-btn',
                cancelButton: 'btn btn-secondary me-2 swal-btn'
            }
        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({
                    url: "/admin/course-outcomes/" + id,
                    type: "POST",
                    data: {
                        _method: 'DELETE',
                        _token: "{{ csrf_token() }}"
                    },

                    success: function(res) {

                        $('#coTable').DataTable().ajax.reload();

                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: res.message,
                            confirmButtonText: 'OK'
                        });
                    },

                    error: function(err) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Something went wrong'
                        });
                    }
                });

            }
        });
    });

    $(document).ready(function() {

        let assignCount = 0; // global counter

        /* ===============================
           Function: Load COs into a select
        =============================== */
        function loadAssignCOs(selectElement, selectedCO = '') {
            let subjectId = {{$subject -> id}};

            $.ajax({
                url: '/admin/get-course-outcomes',
                type: 'GET',
                data: {
                    subject_id: subjectId
                },
                success: function(data) {
                    let options = '<option value="">-- Select --</option>';

                    data.forEach(co => {
                        options += `<option value="${co.id}">${co.co_number} - ${co.title}</option>`;
                    });

                    selectElement.html(options);

                    //  SET VALUE AFTER OPTIONS LOADED
                    if (selectedCO) {
                        selectElement.val(selectedCO);
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        }

        /* ===============================
           Function: Add CO Form Row
        =============================== */
        function addAssignCOForm(selectedCO = '', weightage = '', moduleCoId = '') {
            let formHtml = `
        <div class="assign-co-form mb-3 position-relative" data-id="${moduleCoId}">
            <button type="button" class="btn btn-sm btn-danger remove-assign-form" style="position:absolute; top:5px; right:5px;">✕</button>
            <h6>Module Outcome  <span class="count">${assignCount + 1}</span></h6>
            <div class="mb-3">
                <label>Course Outcome</label>
                <select name="forms[${assignCount}][course_outcome_id]" class="form-select assign-co-select" required>
                    <option value="">-- Select --</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Weightage</label>
                <input type="number" name="forms[${assignCount}][weightage]" class="form-control" value="${weightage}" required>
            </div>
        </div>
        `;

            $('#assign-co-forms-container').append(formHtml);

            // Populate COs into this select
            let lastSelect = $('#assign-co-forms-container').find('select').last();
            loadAssignCOs(lastSelect);

            // Set selected CO if editing
            if (selectedCO) {
                let lastSelect = $('#assign-co-forms-container').find('select').last();
                loadAssignCOs(lastSelect, selectedCO);
            }

            assignCount++;
        }

        /* ===============================
           Add new blank form on button click
        =============================== */
        $('#add-assign-co-form').click(function() {

            addAssignCOForm();

        });

        /* ===============================
           Open Offcanvas & Populate Form (Create/Edit)
        =============================== */
        $(document).on('click', '.assign-co-btn', function() {
            let moduleId = $(this).data('module-id');
            let moduleTitle = $(this).data('module-title');

            $('#assign_module_id').val(moduleId);
            $('#assignCOCanvasLabel').text('Assign CO to Module: ' + moduleTitle);

            // Reset form container
            $('#assign-co-forms-container').html('');
            assignCount = 0;

            // AJAX: Get existing module COs
            $.ajax({
                url: `/admin/module-cos/${moduleId}`,
                type: 'GET',
                success: function(data) {
                    if (data.length === 0) {
                        // No CO assigned → show a blank form
                        addAssignCOForm();
                    } else {
                        // Populate existing COs for editing
                        data.forEach(co => {
                            addAssignCOForm(co.course_outcome_id, co.weightage, co.id);
                        });
                    }

                    // Show offcanvas
                    let offcanvasEl = document.getElementById('assignCOCanvas');
                    let offcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl) || new bootstrap.Offcanvas(offcanvasEl);
                    offcanvas.show();
                },
                error: function(err) {
                    console.log(err);
                    addAssignCOForm(); // fallback blank form
                }
            });
        });

        /* ===============================
           Submit Form via AJAX
        =============================== */
        $('#assignCOForm').submit(function(e) {
            e.preventDefault();

            $.ajax({
                url: '/admin/module-cos',
                type: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    let table = $('#coTable').DataTable();

                    if (table.settings()[0].ajax) {
                        table.ajax.reload();
                    } else {
                        table.draw();
                    }

                    Swal.fire('Success', 'CO(s) assigned to module!', 'success');

                    let offcanvas = bootstrap.Offcanvas.getInstance(document.getElementById('assignCOCanvas'));
                    offcanvas.hide();
                },
                error: function(err) {
                    Swal.fire('Error', err.responseJSON?.message || 'Something went wrong', 'error');
                }
            });
        });

        // Load initial COs into any static first select
        loadAssignCOs($('.assign-co-select'));
    });

    /* ===============================
         Remove a MO form row
      =============================== */
    $(document).on('click', '.remove-assign-form', function() {
        let row = $(this).closest('.assign-co-form');
        let moduleCoId = row.data('id');

        //  If exists in DB → confirm + delete
        if (moduleCoId) {

            Swal.fire({
                title: 'Are you sure?',
                text: 'This CO assignment will be deleted!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, cancel',
                // confirmButtonColor: '#d33',
                // cancelButtonColor: '#3085d6',
                reverseButtons: true, // 👈 IMPORTANT

            }).then((result) => {

                if (result.isConfirmed) {

                    $.ajax({
                        url: `/admin/module-cos/${moduleCoId}`,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(res) {
                            row.remove();
                            renumberForms();

                            Swal.fire('Deleted!', res.message, 'success');
                        },
                        error: function(err) {
                            Swal.fire('Error', 'Failed to delete', 'error');
                            console.log(err);
                        }
                    });

                }
            });

        } else {
            //  Not saved yet → remove without alert (or add alert if you want)
            row.remove();
            renumberForms();
        }
    });

    function renumberForms() {
        $('#assign-co-forms-container .assign-co-form').each(function(index) {

            $(this).find('.count').text(index + 1);

            $(this).find('input, select').each(function() {
                let name = $(this).attr('name');

                if (name) {
                    name = name.replace(/forms\[\d+\]/, `forms[${index}]`);
                    $(this).attr('name', name);
                }
            });
        });

        assignCount = $('#assign-co-forms-container .assign-co-form').length;
    }


    //Delete QB
    $(document).on('click', '.btn-delete-question', function() {

        let id = $(this).data('id');

        Swal.fire({
            title: 'Confirm Deletion',
            text: 'Are you sure you want to delete this question?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel',
            buttonsStyling: false,
            reverseButtons: true,
            customClass: {
                confirmButton: 'btn btn-danger',
                cancelButton: 'btn btn-secondary me-2'
            }
        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({
                    url: "/admin/question-banks/" + id,
                    type: "POST",
                    data: {
                        _method: 'DELETE',
                        _token: "{{ csrf_token() }}"
                    },

                    success: function(res) {
                        $('#questionBankTable').DataTable().ajax.reload();

                        Swal.fire('Deleted!', res.message, 'success');
                    },

                    error: function() {
                        Swal.fire('Error!', 'Something went wrong', 'error');
                    }
                });

            }
        });
    });

    /*--------------CO-PO Mapping --------------------------*/

    $(document).ready(function() {

        $.get("{{ route('copo.data', $subject->id) }}", function(data) {

            data.forEach(item => {

                // PO
                if (item.pos_id) {
                    $(`input[name="mapping[${item.cos_id}][po_${item.pos_id}]"]`)
                        .val(item.correlation?.value ?? '');
                }

                // PSO
                if (item.peo_pso_id) {
                    $(`input[name="mapping[${item.cos_id}][pso_${item.peo_pso_id}]"]`)
                        .val(item.correlation?.value ?? '');
                }

            });

        });

    });
    $(document).on('input', '.corr-input', function() {

        $('#copoTable thead th').each(function(colIndex) {

            if (colIndex === 0) return;

            let sum = 0,
                count = 0;

            $('#copoTable tbody tr').each(function() {

                let input = $(this).find('td').eq(colIndex).find('input');

                if (input.length) {
                    let val = parseFloat(input.val());
                    if (!isNaN(val)) {
                        sum += val;
                        count++;
                    }
                }

            });

            let avg = count ? (sum / count).toFixed(1) : 0;

            $('.po-avg').eq(colIndex - 1).text(avg);
        });
    });
    $('#copoForm').submit(function(e) {
        e.preventDefault();

        $.ajax({
            url: "{{ route('copo.store') }}",
            type: "POST",
            data: $(this).serialize(),

            success: function(res) {
                Swal.fire('Saved!', res.message, 'success');

                // ✅ Load justification table
                loadJustification();
            },

            error: function(err) {

                let message = err.responseJSON?.error || "Something went wrong";

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: message
                });
            }
        });
    });

    function loadJustification() {

        $.get("{{ url('/admin/co-po-mapping/justification/'.$subject->id) }}", function(data) {

            let rows = '';

            data.forEach(item => {

                let co = item.course_outcome?.co_number ?? item.course_outcome?.code ?? '';

                let target = item.program_outcome ?
                    item.program_outcome.code :
                    item.branch_outcome?.code ?? '';

                let value = item.correlation?.value ?? '';

                // PRIORITY: outcome > correlation
                let text = item.outcome ?
                    item.outcome :
                    (item.correlation?.correlation ?? '');

                rows += `<tr>
                        <td>${co}</td>
                        <td>${target}</td>
                        <td>${value}</td>
                        <td>${text}</td>
                        </tr>`;
            });

            $('#justificationBody').html(rows);

            // ✅ show table
            $('#justificationSection').show();
        });
    }
    /*------------------Justify--------------------*/
    $(document).on('click', '.justify-btn', function(e) {
        e.preventDefault();

        let co = $(this).data('co');
        let po = $(this).data('po');

        $('#modal_co_id').val(co);
        $('#modal_po_id').val(po);

        // 🔥 Fetch outcome dynamically
        $.ajax({
            url: "/admin/copo/get-outcome",
            type: "GET",
            data: {
                co_id: co,
                po_id: po
            },
            success: function(res) {

                $('#justification').val(res.outcome ?? '');

                $('#justifyModal').modal('show');
            },
            error: function() {
                $('#justification').val('');
                $('#justifyModal').modal('show');
            }
        });
    });

    // SAVE JUSTIFICATION
    $('#saveJustification').on('click', function() {

        $.ajax({
            url: "{{ route('copo.store') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                co_id: $('#modal_co_id').val(),
                po_id: $('#modal_po_id').val(),
                justification: $('#justification').val(),
            },
            success: function(res) {
                if (res.status) {
                    // alert(res.message);

                    // update UI instantly
                    let co = $('#modal_co_id').val();
                    let po = $('#modal_po_id').val();
                    let justification = $('#justification').val();

                    $(`button[data-co="${co}"][data-po="${po}"]`)
                        .closest('tr')
                        .find('td:last')
                        .text(justification);

                    $('#justifyModal').modal('hide');
                }
            },
            error: function(err) {
                alert(err.responseJSON.error);
            }
        });

    });

    // Auto-calculate PO average for CO-PO mapping (on load + input)
    function calculatePOAverage() {

        $('#copoTable thead th').each(function(colIndex) {

            if (colIndex === 0) return;

            let sum = 0,
                count = 0;

            $('#copoTable tbody tr').each(function() {

                let input = $(this).find('td').eq(colIndex).find('input');

                if (input.length) {
                    let val = parseFloat(input.val());
                    if (!isNaN(val)) {
                        sum += val;
                        count++;
                    }
                }

            });

            let avg = count ? (sum / count).toFixed(1) : 0;

            $('.po-avg').eq(colIndex - 1).text(avg);
        });
    }
    
    $.get("{{ route('copo.data', $subject->id) }}", function(data) {

        data.forEach(item => {

            if (item.pos_id) {
                $(`input[name="mapping[${item.cos_id}][po_${item.pos_id}]"]`)
                    .val(item.correlation?.value ?? '');
            }

            if (item.peo_pso_id) {
                $(`input[name="mapping[${item.cos_id}][pso_${item.peo_pso_id}]"]`)
                    .val(item.correlation?.value ?? '');
            }

        });

        calculatePOAverage();
    });

    $(document).on('input', '.corr-input', function() {
        calculatePOAverage();
    });
</script>

@endsection