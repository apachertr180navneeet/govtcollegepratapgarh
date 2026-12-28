<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Transfer Certificate</title>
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
            height: 663pt;
        }
        .cert-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 575pt;
            height: 663pt;
        }
        .field {
            position: absolute;
            font-size: 13pt;
            font-weight: bold;
            color: #111;
            line-height: 1;
            white-space: nowrap;
        }
        .field-name {
            font-size: 13.5pt;
        }
        .field-sm {
            font-size: 12pt;
        }
        .field-tbl {
            font-size: 10.5pt;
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
        $bgPath = public_path('assets/certificates/tc_bg.jpg');
        $bgSrc = file_exists($bgPath) ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($bgPath)) : '';

        $studentName = !empty($student->student_name) ? $student->student_name : ($application->candidate_name ?? '');
        $fatherName = !empty($student->father_name) ? $student->father_name : ($application->father_name ?? '');
        $className = !empty($student->class) ? $student->class : ($student->course_name ?? '');

        $appStartYear = trim((string) ($application->start_year ?? ''));
        $appEndYear = trim((string) ($application->end_year ?? ''));
        if ($appStartYear !== '' && $appEndYear !== '') {
            $sessionVal = $appStartYear . '-' . $appEndYear;
        } elseif ($appStartYear !== '') {
            $sessionVal = $appStartYear;
        } elseif ($appEndYear !== '') {
            $sessionVal = $appEndYear;
        } else {
            $sessionVal = !empty($student->session) ? $student->session : '2026-27';
        }

        $leavingReason = $leaving_reason ?? '';
        $lastExam = !empty($student->course_name) ? $student->course_name : ($student->class ?? '');
        $passYear = $appEndYear !== '' ? $appEndYear : ($student->pass_year ?? '');
        $failedExam = $failed_exam ?? '';
        $subjects = [
            $student->subject_combination_1 ?? '',
            $student->subject_combination_2 ?? '',
            $student->subject_combination_3 ?? '',
        ];
        $characterVal = $character ?? 'Good';
        $issueDate = date('d-m-Y');
    @endphp

    <div class="cert-wrap">
        @if($bgSrc)
            <img src="{{ $bgSrc }}" class="cert-bg" alt="TC Background">
        @endif

        <!-- क्रमांक (Serial No) - covers stamped 692 -->
        <div class="field serial-box" style="top: 108.5pt; left: 96pt;">{{ $certificate_number }}</div>

        <!-- दिनांक (Date) -->
        <div class="field field-center" style="top: 107.8pt; left: 420pt; width: 118pt; font-size: 12.5pt;">{{ $issueDate }}</div>

        <!-- विश्वविद्यालय नामांकन संख्या (Enrollment No) -->
        <div class="field field-center" style="top: 131.9pt; left: 291pt; width: 148pt;">{{ $enrollment_number }}</div>

        <!-- नाम (Name) -->
        <div class="field field-name" style="top: 155.5pt; left: 92pt;">{{ $studentName }}</div>

        <!-- पिता का नाम (Father's Name) -->
        <div class="field" style="top: 170.0pt; left: 126pt;">{{ $fatherName }}</div>

        <!-- कक्षा (Class) & सत्र (Session) -->
        <div class="field field-sm" style="top: 199.5pt; left: 86pt;">{{ $className }}</div>
        <div class="field field-sm" style="top: 199.7pt; left: 326pt;">{{ $sessionVal }}</div>

        <!-- महाविद्यालय छोड़ने का कारण (Reason) -->
        <div class="field field-sm" style="top: 215.7pt; left: 216pt;">{{ $leavingReason }}</div>

        <!-- अन्तिम उत्तीर्ण परीक्षा (Last Exam Passed) & सत्र -->
        <div class="field field-sm" style="top: 241.6pt; left: 172pt;">{{ $lastExam }}</div>
        <div class="field field-sm" style="top: 247.9pt; left: 408pt;">{{ $passYear }}</div>

        <!-- अनुत्तीर्ण परीक्षा (Failed Exam) -->
        <div class="field field-sm" style="top: 263.8pt; left: 142pt;">{{ $failedExam }}</div>

        <!-- विषय (Subjects 1, 2, 3) -->
        <div class="field field-sm" style="top: 320.6pt; left: 74pt;">{{ $subjects[0] }}</div>
        <div class="field field-sm" style="top: 342.8pt; left: 74pt;">{{ $subjects[1] }}</div>
        <div class="field field-sm" style="top: 365.0pt; left: 74pt;">{{ $subjects[2] }}</div>

        <!-- चरित्र (Character) -->
        <div class="field" style="top: 378.9pt; left: 98pt;">{{ $characterVal }}</div>

        <!-- Lecture / Attendance Subjects (Rows 1-3) -->
        <div class="field field-tbl" style="top: 526.6pt; left: 76pt;">{{ $subjects[0] }}</div>
        <div class="field field-tbl" style="top: 550.2pt; left: 76pt;">{{ $subjects[1] }}</div>
        <div class="field field-tbl" style="top: 574.3pt; left: 76pt;">{{ $subjects[2] }}</div>
    </div>
</body>
</html>
