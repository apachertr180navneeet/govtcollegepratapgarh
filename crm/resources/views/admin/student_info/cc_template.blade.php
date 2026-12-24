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
            font-size: 13.5px;
            font-weight: bold;
            color: #111;
            line-height: 1;
            white-space: nowrap;
        }
        .serial-box {
            color: #b91c1c;
            font-size: 15.5px;
            padding: 2px 6px;
        }
    </style>
</head>
<body>
    @php
        $bgPath = public_path('assets/certificates/cc_bg.jpg');
        $bgSrc = file_exists($bgPath) ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($bgPath)) : '';

        $studentName = !empty($student->student_name) ? $student->student_name : ($application->candidate_name ?? '');
        $fatherName = !empty($student->father_name) ? $student->father_name : ($application->father_name ?? '');
        $sessionFrom = !empty($student->session) ? $student->session : '2026';
        $sessionTo = !empty($student->pass_year) ? $student->pass_year : '2027';
        $characterText = $character ?? 'Good';
        $issueDate = date('d-m-Y');
    @endphp

    <div class="cert-wrap">
        @if($bgSrc)
            <img src="{{ $bgSrc }}" class="cert-bg" alt="CC Background">
        @endif

        <!-- क्रमांक (Serial No) - covers stamped 443 -->
        <div class="field serial-box" style="top: 26.6%; left: 26.2%;">{{ $certificate_number }}</div>

        <!-- दिनांक (Top Right Date) -->
        <div class="field" style="top: 28.0%; left: 73%;">{{ $issueDate }}</div>

        <!-- श्री छात्र/छात्रा (Student Name) -->
        <div class="field" style="top: 39.2%; left: 30%;">{{ $studentName }}</div>

        <!-- आत्मज/आत्मजा श्री (Father Name) -->
        <div class="field" style="top: 45.2%; left: 38%;">{{ $fatherName }}</div>

        <!-- सत्र (From) से (To) -->
        <div class="field" style="top: 51.0%; left: 19%;">{{ $sessionFrom }}</div>
        <div class="field" style="top: 51.0%; left: 46%;">{{ $sessionTo }}</div>

        <!-- आचरण एवं चरित्र (Character) -->
        <div class="field" style="top: 63.8%; left: 54%;">{{ $characterText }}</div>

        <!-- दिनांक (Bottom Left Date) -->
        <div class="field" style="top: 76.4%; left: 22%;">{{ $issueDate }}</div>
    </div>
</body>
</html>
