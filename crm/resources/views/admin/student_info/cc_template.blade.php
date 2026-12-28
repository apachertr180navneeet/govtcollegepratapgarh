<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Character Certificate</title>
    <style>
        @page {
            margin: 10pt;
        }
        body {
            margin: 0;
            padding: 0;
            font-family: "Times New Roman", Times, serif;
            color: #111;
        }
        .cert-wrap {
            position: relative;
            width: 575pt;
            height: 643pt;
        }
        .cert-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 575pt;
            height: 643pt;
        }
        .field {
            position: absolute;
            font-size: 13.5pt;
            font-weight: bold;
            color: #111;
            line-height: 1;
            white-space: nowrap;
        }
        .field-name {
            font-size: 14pt;
        }
        .field-date {
            font-size: 13pt;
            text-align: center;
        }
        .field-center {
            text-align: center;
        }
        .serial-box {
            color: #b91c1c;
            font-size: 16pt;
            padding: 0;
        }
    </style>
</head>
<body>
    @php
        $bgPath = public_path('assets/certificates/cc_bg.jpg');
        $bgSrc = file_exists($bgPath) ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($bgPath)) : '';

        $studentName = !empty($student->student_name) ? $student->student_name : ($application->candidate_name ?? '');
        $fatherName = !empty($student->father_name) ? $student->father_name : ($application->father_name ?? '');
        $sessionFrom = !empty($application->start_year) ? $application->start_year : (!empty($student->session) ? $student->session : '2026');
        $sessionTo = !empty($application->end_year) ? $application->end_year : (!empty($student->pass_year) ? $student->pass_year : '2027');
        $characterText = $character ?? 'Good';
        $issueDate = date('d-m-Y');
    @endphp

    <div class="cert-wrap">
        @if($bgSrc)
            <img src="{{ $bgSrc }}" class="cert-bg" alt="CC Background">
        @endif

        <!-- क्रमांक (Serial No) - covers stamped 443 -->
        <div class="field serial-box" style="top: 178.2pt; left: 126pt;">{{ $certificate_number }}</div>

        <!-- दिनांक (Top Right Date) -->
        <div class="field field-date" style="top: 181.0pt; left: 404pt; width: 125pt;">{{ $issueDate }}</div>

        <!-- श्री छात्र/छात्रा (Student Name) -->
        <div class="field field-name" style="top: 248.8pt; left: 172pt;">{{ $studentName }}</div>

        <!-- आत्मज/आत्मजा श्री (Father Name) -->
        <div class="field field-name" style="top: 287.3pt; left: 215pt;">{{ $fatherName }}</div>

        <!-- सत्र (From) से (To) -->
        <div class="field field-center" style="top: 335.8pt; left: 95pt; width: 141pt;">{{ $sessionFrom }}</div>
        <div class="field field-center" style="top: 336.7pt; left: 256pt; width: 121pt;">{{ $sessionTo }}</div>

        <!-- आचरण एवं चरित्र (Character) -->
        <div class="field" style="top: 409.7pt; left: 316pt;">{{ $characterText }}</div>

        <!-- दिनांक (Bottom Left Date) -->
        <div class="field field-date" style="top: 489.5pt; left: 114pt; width: 123pt;">{{ $issueDate }}</div>
    </div>
</body>
</html>
