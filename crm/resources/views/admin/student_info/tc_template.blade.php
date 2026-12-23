<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Transfer Certificate</title>
    <style>
        @page {
            margin: 20px;
        }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 13px;
            color: #111;
            margin: 0;
            padding: 0;
        }
        .container {
            border: 2px solid #111;
            padding: 18px 24px;
        }
        .header-college {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .title-wrap {
            text-align: center;
            margin-bottom: 14px;
        }
        .title-box {
            display: inline-block;
            border: 2px solid #222;
            background-color: #f3f3f3;
            padding: 6px 22px;
            font-size: 17px;
            font-weight: bold;
            letter-spacing: 0.4px;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
            font-size: 13px;
        }
        .meta-table td {
            padding: 3px 0;
            vertical-align: bottom;
        }
        .serial-no {
            color: #b91c1c;
            font-weight: bold;
            font-size: 14px;
        }
        .line-val {
            display: inline-block;
            border-bottom: 1px solid #111;
            padding: 0 6px 1px 6px;
            font-weight: bold;
        }
        .enroll-row {
            text-align: center;
            margin: 4px 0 10px 0;
            font-size: 13px;
        }
        .field-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2px;
        }
        .field-table td {
            padding: 6px 4px 2px 0;
            vertical-align: bottom;
            font-size: 13px;
        }
        .lbl-cell {
            white-space: nowrap;
            width: 1%;
            font-weight: bold;
            padding-right: 10px;
        }
        .val-cell {
            border-bottom: 1px solid #111;
            padding-left: 6px;
        }
        .subjects-list {
            margin: 4px 0 6px 0;
            padding-left: 16px;
            line-height: 1.55;
        }
        .footer-sign {
            margin-top: 18px;
            margin-bottom: 10px;
            text-align: right;
            font-weight: bold;
            font-size: 13.5px;
            line-height: 1.45;
        }
        .dues-row {
            margin: 6px 0 10px 0;
            font-size: 13px;
            font-weight: bold;
        }
        .lecture-heading {
            text-align: center;
            font-weight: bold;
            font-size: 13px;
            margin: 6px 0 5px 0;
        }
        .lecture-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        .lecture-table th,
        .lecture-table td {
            border: 1px solid #111;
            padding: 5px;
            text-align: center;
            height: 18px;
        }
        .lecture-table th {
            background-color: #f5f5f5;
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
                    <span class="line-val" style="min-width: 110px; text-align: center;">{{ $issueDate }}</span>
                </td>
            </tr>
        </table>

        <div class="enroll-row">
            <strong>University Enrollment No.:</strong>
            <span class="line-val" style="min-width: 170px; text-align: center;">{{ $enrollment_number }}</span>
        </div>

        <table class="field-table">
            <tr>
                <td class="lbl-cell">Name</td>
                <td class="val-cell" colspan="3">{{ $studentName ?: ' ' }}</td>
            </tr>
            <tr>
                <td class="lbl-cell">Father's Name</td>
                <td class="val-cell" colspan="3">{{ $fatherName ?: ' ' }}</td>
            </tr>
            <tr>
                <td class="lbl-cell">Class</td>
                <td class="val-cell" style="width: 48%;">{{ $className ?: ' ' }}</td>
                <td class="lbl-cell" style="padding-left: 12px;">Session</td>
                <td class="val-cell" style="width: 24%;">{{ $sessionVal }}</td>
            </tr>
            <tr>
                <td class="lbl-cell">Reason for Leaving College</td>
                <td class="val-cell" colspan="3">&nbsp;</td>
            </tr>
            <tr>
                <td class="lbl-cell">Last Exam Passed</td>
                <td class="val-cell">{{ $lastExam ?: ' ' }}</td>
                <td class="lbl-cell" style="padding-left: 12px;">Session</td>
                <td class="val-cell">{{ $passYear ?: ' ' }}</td>
            </tr>
            <tr>
                <td class="lbl-cell">Failed Examination</td>
                <td class="val-cell" colspan="3">&nbsp;</td>
            </tr>
        </table>

        <div style="margin-top: 8px; font-weight: bold;">Subjects:</div>
        <div class="subjects-list">
            <div>1. {{ $subjects[0] }}</div>
            <div>2. {{ $subjects[1] }}</div>
            <div>3. {{ $subjects[2] }}</div>
        </div>

        <div style="margin-top: 6px;">
            <strong>Character:</strong>
            <span class="line-val" style="min-width: 160px;">Good</span>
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
