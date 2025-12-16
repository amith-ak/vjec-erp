<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Applicant Print</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            margin: 30px;
        }
        h2 { border-bottom: 1px solid #000; padding-bottom: 4px; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #444;
            padding: 6px;
            text-align: left;
        }
        .section { margin-bottom: 30px; }
    </style>
</head>
<body>

    <h2>Applicant Information</h2>
    <table>
        <tr><th>Name</th><td>{{ $applicant->prefix }} {{ $applicant->name }}</td></tr>
        <tr><th>Email</th><td>{{ $applicant->email }}</td></tr>
        <tr><th>Mobile</th><td>{{ $applicant->mobile }}</td></tr>
        <tr><th>Admission For</th><td>{{ $applicant->admissionFor }}</td></tr>
        <tr><th>Category</th><td>{{ optional($applicant->viewAdmissionCategory)->title ?? 'N/A' }}</td></tr>
        <tr><th>State</th><td>{{ $applicant->viewState->title ?? 'N/A' }}</td></tr>
    </table>

    <div class="section">
        <h2>Parent Details</h2>
        <table>
            @if($applicant->viewFamily)
                <tr><th>Father Name</th><td>{{ $applicant->viewFamily->fatherName }}</td></tr>
                <tr><th>Mother Name</th><td>{{ $applicant->viewFamily->motherName }}</td></tr>
                <tr><th>Guardian Name</th><td>{{ $applicant->viewFamily->guardName }}</td></tr>
            @else
                <tr><td colspan="2">Not available</td></tr>
            @endif
        </table>
    </div>

    <div class="section">
        <h2>Educational Details</h2>
        <table>
            <tr><th>Qualification</th><td>{{ $applicant->viewEducation->qualification ?? 'N/A' }}</td></tr>
            <tr><th>Institution</th><td>{{ $applicant->viewEducation->institution ?? 'N/A' }}</td></tr>
            <tr><th>University</th><td>{{ $applicant->viewEducation->university ?? 'N/A' }}</td></tr>
            @if($applicant->viewEducation)
                <tr><th>Physics</th><td>{{ $applicant->viewEducation->phyMarks }}/{{ $applicant->viewEducation->phyMax }}</td></tr>
                <tr><th>Chemistry</th><td>{{ $applicant->viewEducation->chemMarks }}/{{ $applicant->viewEducation->chemMax }}</td></tr>
                <tr><th>Maths</th><td>{{ $applicant->viewEducation->mathsMarks }}/{{ $applicant->viewEducation->mathMax }}</td></tr>
                <tr><th>PCM</th><td>{{ $applicant->viewEducation->pcm }}</td></tr>
                <tr><th>Percentage</th><td>{{ $applicant->viewEducation->percentage }}</td></tr>
                <tr><th>Grade</th><td>{{ $applicant->viewEducation->grade }}</td></tr>
            @endif
        </table>
    </div>

    <div class="section">
        <h2>Preferences</h2>
        <table>
            @for($i = 1; $i <= 10; $i++)
                @php
                    $option = 'viewOption' . $i;
                @endphp
                @if(optional($applicant->viewPreference)->$option)
                    <tr>
                        <th>Option {{ $i }}</th>
                        <td>{{ optional($applicant->viewPreference)->$option->title }}</td>
                    </tr>
                @endif
            @endfor
        </table>
    </div>

    <div class="section">
        <h2>Entrance Exams</h2>
        <table>
            <thead>
                <tr>
                    <th>Exam</th><th>App. No</th><th>Roll No</th><th>Score</th><th>KEAM Percentile</th><th>Rank</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applicant->viewEntrance as $entrance)
                    <tr>
                        <td>{{ $entrance->examType }}</td>
                        <td>{{ $entrance->applicationNo }}</td>
                        <td>{{ $entrance->rollNo }}</td>
                        <td>{{ $entrance->normalized_score }}</td>
                        <td>{{ $entrance->keam_percentile }}</td>
                        <td>{{ $entrance->rank }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6">No entrance exam records.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Uploaded Certificates</h2>
        @php
            $certs = $applicant->viewCertificates->filter(fn($c) => $c->certificate && $c->certificate != 0);
        @endphp
        @if($certs->isNotEmpty())
            <table>
                <thead><tr><th>Title</th></tr></thead>
                <tbody>
                    @foreach($certs as $cert)
                        <tr>
                            <td>{{ $cert->title }}</td>
                            
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No certificates uploaded.</p>
        @endif
    </div>

    <script>
        window.onload = function () {
            window.print();
        };
    </script>
</body>
</html>
