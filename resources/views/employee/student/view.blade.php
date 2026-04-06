<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Review</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .sticky-header {
            position: sticky;
            top: 0;
            background: white;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .navbar {
            background: #3563a1;
        }

        .navbar-brand {
            color: white;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <header class="sticky-header">
        <nav class="navbar">
            <div class="container">
                <span class="navbar-brand">Student Profile</span>
            </div>
        </nav>
    </header>

    <div class="container mt-4">

        <div class="accordion" id="reviewAccordion">

            <!-- ================= PERSONAL ================= -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#personalDetails">
                        Personal Details
                    </button>
                </h2>

                <div id="personalDetails" class="accordion-collapse collapse show">
                    <div class="accordion-body">

                        <div class="row">

                            <!-- LEFT -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Personal Info</h5>
                                    </div>
                                    <div class="card-body">

                                        <table class="table table-bordered">

                                            <tr>
                                                <th>Name</th>
                                                <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                                            </tr>

                                            <tr>
                                                <th>Email</th>
                                                <td>{{ $student->email }}</td>
                                            </tr>

                                            <tr>
                                                <th>Phone</th>
                                                <td>{{ $student->phone }}</td>
                                            </tr>

                                            <tr>
                                                <th>Gender</th>
                                                <td>{{ $student->gender }}</td>
                                            </tr>

                                            <tr>
                                                <th>DOB</th>
                                                <td>{{ $student->date_of_birth }}</td>
                                            </tr>

                                            <tr>
                                                <th>Religion</th>
                                                <td>{{ $student->religion }}</td>
                                            </tr>

                                            <tr>
                                                <th>Caste</th>
                                                <td>{{ $student->caste }}</td>
                                            </tr>

                                            <tr>
                                                <th>Aadhaar</th>
                                                <td>{{ $student->aadhar_no }}</td>
                                            </tr>

                                            <tr>
                                                <th>Address</th>
                                                <td>
                                                    @foreach($student->viewAddress as $addr)
                                                    <strong>{{ ucfirst($addr->type) }}:</strong>
                                                    {{ $addr->address_line1 }},
                                                    {{ $addr->city }},
                                                    {{ $addr->state }} <br>
                                                    @endforeach
                                                </td>
                                            </tr>

                                        </table>

                                    </div>
                                </div>
                            </div>

                            <!-- RIGHT -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Family Info</h5>
                                    </div>
                                    <div class="card-body">

                                        <table class="table table-bordered">

                                            @if($student->viewFamily->count())
                                            @foreach($student->viewFamily as $fam)
                                            <tr>
                                                <th>{{ ucfirst($fam->relation) }}</th>
                                                <td>
                                                    {{ $fam->full_name }} <br>
                                                    {{ $fam->phone }} <br>
                                                    {{ $fam->occupation }}
                                                </td>
                                            </tr>
                                            @endforeach
                                            @else
                                            <tr>
                                                <td>No Family Data</td>
                                            </tr>
                                            @endif

                                        </table>

                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>

            <!-- ================= EDUCATION ================= -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#educationDetails">
                        Education
                    </button>
                </h2>

                <div id="educationDetails" class="accordion-collapse collapse">
                    <div class="accordion-body">

                        <table class="table table-bordered">

                            @foreach($student->viewEducation as $edu)
                            <tr>
                                <th>Degree</th>
                                <td>{{ $edu->degree }}</td>
                            </tr>
                            <tr>
                                <th>Institution</th>
                                <td>{{ $edu->institution }}</td>
                            </tr>
                            <tr>
                                <th>Board</th>
                                <td>{{ $edu->board }}</td>
                            </tr>
                            <tr>
                                <th>Pass Year</th>
                                <td>{{ $edu->passYear }}</td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <hr>
                                </td>
                            </tr>
                            @endforeach

                        </table>

                    </div>
                </div>
            </div>

            <!-- ================= DOCUMENTS ================= -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#documents">
                        Documents
                    </button>
                </h2>

                <div id="documents" class="accordion-collapse collapse">
                    <div class="accordion-body">

                        <table class="table table-bordered">
                            <tr>
                                <th>Document</th>
                                <th>File</th>
                            </tr>

                            @foreach($student->viewDocuments as $doc)
                            <tr>
                                <td>{{ $doc->document_type }}</td>
                                <td>
                                    @if(!empty($doc->file_path))
                                    <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="btn btn-sm btn-primary">
                                        View
                                    </a>
                                    @else
                                    <span class="text-muted">No File</span>
                                    @endif

                                </td>
                            </tr>
                            @endforeach
                        </table>

                    </div>
                </div>
            </div>

            <!-- ================= ACADEMIC ================= -->
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#academic">
                        Academic
                    </button>
                </h2>

                <div id="academic" class="accordion-collapse collapse">
                    <div class="accordion-body">

                        <table class="table table-bordered">

                            <tr>
                                <th>Department</th>
                                <td>{{ $student->viewDepartment->department_id ?? '-' }}</td>
                            </tr>

                            <tr>
                                <th>Semester</th>
                                <td>{{ $student->viewSemester->semester_id ?? '-' }}</td>
                            </tr>

                        </table>

                    </div>
                </div>
            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>