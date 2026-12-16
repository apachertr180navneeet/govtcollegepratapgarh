<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Transfer Certificate</title>
    <style>
        @page {
            margin: 22px;
        }
        body {
            font-family: "DejaVu Serif", "Times New Roman", serif;
            font-size: 13.5px;
            color: #111;
            margin: 0;
            padding: 0;
        }
        .container {
            border: 2px solid #111;
            padding: 22px 26px;
        }
        .header-college {
            text-align: center;
            font-size: 21px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .title-wrap {
            text-align: center;
            margin-bottom: 16px;
        }
        .title-box {
            display: inline-block;
            border: 2px solid #222;
            border-radius: 6px;
            background: #f3f3f3;
            padding: 6px 24px;
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 0.4px;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
            font-size: 13.5px;
        }
        .meta-table td {
            padding: 4px 0;
            vertical-align: bottom;
        }
        .serial-no {
            color: #b91c1c;
            font-weight: bold;
            font-size: 15px;
        }
        .line-fill {
            display: inline-block;
            border-bottom: 1px solid #111;
            padding: 0 6px 1px 6px;
            font-weight: bold;
        }
        .enroll-row {
            text-align: center;
            margin: 6px 0 12px 0;
            font-size: 13.5px;
        }
        .field-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }
        .field-table td {
            padding: 5px 2px;
            vertical-align: bottom;
            font-size: 13.5px;
        }
        .field-label {
            width: 220px;
            font-weight: bold;
        }
        .field-value {
            border-bottom: 1px solid #111;
            min-height: 16px;
        }
        .subjects-list {
            margin: 6px 0 8px 0;
            padding-left: 16px;
            line-height: 1.7;
        }
        .footer-sign {
            margin-top: 26px;
            margin-bottom: 14px;
            text-align: right;
            font-weight: bold;
            font-size: 14px;
            line-height: 1.5;
        }
        .dues-row {
            margin: 8px 0 12px 0;
            font-size: 13.5px;
            font-weight: bold;
        }
        .lecture-heading {
            text-align: center;
            font-weight: bold;
            font-size: 13.5px;
            margin: 8px 0 6px 0;
        }
        .lecture-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.5px;
        }
        .lecture-table th,
        .lecture-table td {
            border: 1px solid #111;
            padding: 6px;
            text-align: center;
            height: 22px;
        }
        .lecture-table th {
            background: #f5f5f5;
        }
    </style>
</head>
<body>
    @php
        $studentName = $student->student_name ?? $application->candidate_name ?? '';
        $fatherName = $student->father_name ?? $application->father_name ?? '';
        $className = $student->class ?? $student->course_name ?? '';
        $sessionVal = $student->session ?? '2026-27';
        $lastExam = $student->course_name ?? $student->class ?? '';
        $passYear = $student->pass_year ?? '';
        $subjects = [
            $student->subject_combination_1 ?? '',
            $student->subject_combination_2 ?? '',
            $student->subject_combination_3 ?? '',
        ];
        $issueDate = date('d-m-Y');
    @endphp

    <div class="container">
        <div class="header-college">
            Government Post Graduate College, Pratapgarh (Raj.)
        </div>

        <div class="title-wrap">
            <span class="title-box">TRANSFER CERTIFICATE</span>
        </div>

        <table class="meta-table">
            <tr>
                <td style="width: 50%;">
                    <strong>Serial No.:</strong>
                    <span class="serial-no">{{ $certificate_number }}</span>
                </td>
                <td style="width: 50%; text-align: right;">
                    <strong>Date:</strong>
                    <span class="line-fill" style="min-width: 120px; text-align: center;">{{ $issueDate }}</span>
                </td>
            </tr>
        </table>

        <div class="enroll-row">
            <strong>University Enrollment No.:</strong>
            <span class="line-fill" style="min-width: 180px; text-align: center;">{{ $enrollment_number }}</span>
        </div>

        <table class="field-table">
            <tr>
                <td class="field-label">Name</td>
                <td class="field-value" colspan="3">{{ $studentName }}</td>
            </tr>
            <tr>
                <td class="field-label">Father's Name</td>
                <td class="field-value" colspan="3">{{ $fatherName }}</td>
            </tr>
            <tr>
                <td class="field-label">Class</td>
                <td class="field-value" style="width: 34%;">{{ $className }}</td>
                <td style="width: 70px; text-align: right; font-weight: bold;">Session</td>
                <td class="field-value" style="width: 24%;">{{ $sessionVal }}</td>
            </tr>
            <tr>
                <td class="field-label">Reason for Leaving College</td>
                <td class="field-value" colspan="3">&nbsp;</td>
            </tr>
            <tr>
                <td class="field-label">Last Exam Passed</td>
                <td class="field-value">{{ $lastExam }}</td>
                <td style="text-align: right; font-weight: bold;">Session</td>
                <td class="field-value">{{ $passYear }}</td>
            </tr>
            <tr>
                <td class="field-label">Failed Examination</td>
                <td class="field-value" colspan="3">&nbsp;</td>
            </tr>
        </table>

        <div style="margin-top: 10px; font-weight: bold;">Subjects:</div>
        <div class="subjects-list">
            <div>1. {{ $subjects[0] }}</div>
            <div>2. {{ $subjects[1] }}</div>
            <div>3. {{ $subjects[2] }}</div>
        </div>

        <div style="margin-top: 8px;">
            <strong>Character:</strong>
            <span class="line-fill" style="min-width: 180px;">Good</span>
        </div>

        <div class="footer-sign">
            Principal<br>
            Government Post Graduate College, Pratapgarh (Raj.)
        </div>

        <div class="dues-row">
            All Dues Paid: &nbsp;&nbsp; Yes / No
        </div>

        <div class="lecture-heading">Lecture / Attendance Details as follows</div>
        <table class="lecture-table">
            <thead>
                <tr>
                    <th style="width: 10%;">S.No.</th>
                    <th style="width: 30%;">Subject</th>
                    <th style="width: 20%;">Lectures Delivered</th>
                    <th style="width: 20%;">Lectures Attended</th>
                    <th style="width: 20%;">Remarks</th>
                </tr>
            </thead>
            <tbody>
                @for ($i = 1; $i <= 5; $i++)
                    <tr>
                        <td>{{ $i }}</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                @endfor
            </tbody>
        </table>
    </div>
</body>
</html>
