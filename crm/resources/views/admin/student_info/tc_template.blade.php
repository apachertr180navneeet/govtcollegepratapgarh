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
            font-size: 12.5px;
            font-weight: bold;
            color: #111;
            line-height: 1;
            white-space: nowrap;
        }
        .serial-box {
            color: #b91c1c;
            font-size: 15px;
            padding: 2px 6px;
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
        $sessionVal = !empty($student->session) ? $student->session : '2026-27';
        $leavingReason = $leaving_reason ?? '';
        $lastExam = !empty($student->course_name) ? $student->course_name : ($student->class ?? '');
        $passYear = $student->pass_year ?? '';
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
        <div class="field serial-box" style="top: 16.0%; left: 19.0%;">{{ $certificate_number }}</div>

        <!-- दिनांक (Date) -->
        <div class="field" style="top: 15.6%; left: 77%;">{{ $issueDate }}</div>

        <!-- विश्वविद्यालय नामांकन संख्या (Enrollment No) -->
        <div class="field" style="top: 19.3%; left: 53%;">{{ $enrollment_number }}</div>

        <!-- नाम (Name) -->
        <div class="field" style="top: 23.6%; left: 18%;">{{ $studentName }}</div>

        <!-- पिता का नाम (Father's Name) -->
        <div class="field" style="top: 25.4%; left: 23%;">{{ $fatherName }}</div>

        <!-- कक्षा (Class) & सत्र (Session) -->
        <div class="field" style="top: 30.3%; left: 15%;">{{ $className }}</div>
        <div class="field" style="top: 30.3%; left: 57%;">{{ $sessionVal }}</div>

        <!-- महाविद्यालय छोड़ने का कारण (Reason) -->
        <div class="field" style="top: 33.6%; left: 38%;">{{ $leavingReason }}</div>

        <!-- अन्तिम उत्तीर्ण परीक्षा (Last Exam Passed) & सत्र -->
        <div class="field" style="top: 36.5%; left: 31%;">{{ $lastExam }}</div>
        <div class="field" style="top: 36.8%; left: 71%;">{{ $passYear }}</div>

        <!-- अनुत्तीर्ण परीक्षा (Failed Exam) -->
        <div class="field" style="top: 40.5%; left: 25%;">{{ $failedExam }}</div>

        <!-- विषय (Subjects 1, 2, 3) -->
        <div class="field" style="top: 48.0%; left: 13%;">{{ $subjects[0] }}</div>
        <div class="field" style="top: 51.4%; left: 13%;">{{ $subjects[1] }}</div>
        <div class="field" style="top: 54.8%; left: 13%;">{{ $subjects[2] }}</div>

        <!-- चरित्र (Character) -->
        <div class="field" style="top: 57.6%; left: 16%;">{{ $characterVal }}</div>

        <!-- Lecture / Attendance Subjects (Rows 1-3) -->
        <div class="field" style="top: 79.2%; left: 13%; font-size: 11px;">{{ $subjects[0] }}</div>
        <div class="field" style="top: 83.0%; left: 13%; font-size: 11px;">{{ $subjects[1] }}</div>
        <div class="field" style="top: 86.7%; left: 13%; font-size: 11px;">{{ $subjects[2] }}</div>
    </div>
</body>
</html>
