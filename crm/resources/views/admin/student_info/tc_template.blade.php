<!DOCTYPE html>
<html lang="hi">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Transfer Certificate</title>
    <style>
        @font-face {
            font-family: 'Mangal';
            src: url("{{ str_replace('\\', '/', public_path('fonts/mangal.ttf')) }}") format('truetype');
            font-weight: normal;
            font-style: normal;
        }
        @font-face {
            font-family: 'Mangal';
            src: url("{{ str_replace('\\', '/', public_path('fonts/mangalb.ttf')) }}") format('truetype');
            font-weight: bold;
            font-style: normal;
        }
        @page {
            margin: 14px 24px;
        }
        body {
            font-family: 'Mangal', 'DejaVu Sans', sans-serif;
            font-size: 12.5px;
            color: #111;
            margin: 0;
            padding: 0;
            line-height: 1.35;
        }
        .header-college {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 6px;
        }
        .title-wrap {
            text-align: center;
            margin-bottom: 8px;
        }
        .title-box {
            display: inline-block;
            background-color: #6b7280;
            color: #ffffff;
            border: 2px solid #111;
            border-radius: 8px;
            padding: 4px 24px;
            font-size: 17px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2px;
        }
        .meta-table td {
            padding: 2px 0;
            vertical-align: bottom;
            font-size: 13px;
        }
        .en {
            font-family: "Times New Roman", Times, serif;
        }
        .serial-no {
            color: #b91c1c;
            font-weight: bold;
            font-size: 15px;
            padding-left: 14px;
            font-family: "Times New Roman", Times, serif;
        }
        .enroll-row {
            text-align: center;
            margin: 2px 0 6px 0;
            font-size: 13px;
        }
        .line-val {
            display: inline-block;
            border-bottom: 1.2px solid #111;
            padding: 0 8px 1px 8px;
            font-weight: bold;
        }
        .field-table {
            width: 100%;
            border-collapse: collapse;
        }
        .field-table td {
            padding: 3px 4px 1px 0;
            vertical-align: bottom;
            font-size: 12.5px;
        }
        .lbl-cell {
            white-space: nowrap;
            width: 1%;
            font-weight: bold;
            padding-right: 8px;
        }
        .val-cell {
            border-bottom: 1.2px solid #111;
            padding-left: 8px;
            font-family: "Times New Roman", Times, serif;
        }
        .nowrap-val {
            white-space: nowrap;
        }
        .subjects-block {
            margin: 4px 0;
        }
        .subject-row {
            padding: 1px 0 1px 8px;
            font-size: 12.5px;
        }
        .char-row {
            margin-top: 4px;
            font-size: 12.5px;
        }
        .footer-sign {
            margin-top: 12px;
            margin-bottom: 6px;
            text-align: right;
            font-weight: bold;
            font-size: 13px;
            line-height: 1.35;
        }
        .dues-row {
            margin: 2px 0 6px 0;
            font-size: 12.5px;
            font-weight: bold;
        }
        .lecture-heading {
            text-align: center;
            font-weight: bold;
            font-size: 12.5px;
            margin: 4px 0;
        }
        .lecture-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        .lecture-table th {
            padding: 3px 6px;
            text-align: left;
            font-weight: bold;
        }
        .lecture-table td {
            padding: 3px 6px;
            vertical-align: bottom;
            height: 16px;
        }
        .num-col {
            width: 28px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    @php
        $studentName = $student->student_name ?? $application->candidate_name ?? '';
        $fatherName = $student->father_name ?? $application->father_name ?? '';
        $className = $student->class ?? $student->course_name ?? '';
        $sessionVal = $student->session ?? '2026-27';
        $leavingReason = $leaving_reason ?? '';
        $lastExam = $student->course_name ?? $student->class ?? '';
        $passYear = $student->pass_year ?? '';
        $failedExam = $failed_exam ?? '';
        $subjects = [
            $student->subject_combination_1 ?? '',
            $student->subject_combination_2 ?? '',
            $student->subject_combination_3 ?? '',
        ];
        $characterVal = $character ?? 'उत्तम';
        $issueDate = date('d-m-Y');
    @endphp

    <div class="header-college">
        राजकीय स्नातकोत्तर महाविद्यालय, प्रतापगढ़ (राज.)
    </div>

    <div class="title-wrap">
        <span class="title-box">स्थानान्तरण प्रमाण-पत्र</span>
    </div>

    <table class="meta-table">
        <tr>
            <td style="width: 55%;">
                <strong>क्रमांक</strong>
                <span class="serial-no">{{ $certificate_number }}</span>
            </td>
            <td style="width: 45%; text-align: right;">
                <strong>दिनांक</strong>
                <span class="line-val en" style="min-width: 120px; text-align: center;">{{ $issueDate }}</span>
            </td>
        </tr>
    </table>

    <div class="enroll-row">
        <strong>विश्वविद्यालय नामांकन संख्या</strong>
        <span class="line-val en" style="min-width: 170px; text-align: center;">{{ $enrollment_number }}</span>
    </div>

    <table class="field-table">
        <tr>
            <td class="lbl-cell">नाम</td>
            <td class="val-cell" colspan="3">{{ $studentName ?: ' ' }}</td>
        </tr>
        <tr>
            <td class="lbl-cell">पिता का नाम</td>
            <td class="val-cell" colspan="3">{{ $fatherName ?: ' ' }}</td>
        </tr>
        <tr>
            <td class="lbl-cell">कक्षा</td>
            <td class="val-cell" style="width: 52%;">{{ $className ?: ' ' }}</td>
            <td class="lbl-cell" style="padding-left: 10px;">सत्र</td>
            <td class="val-cell nowrap-val" style="width: 22%;">{{ $sessionVal }}</td>
        </tr>
        <tr>
            <td class="lbl-cell">महाविद्यालय छोड़ने का कारण</td>
            <td class="val-cell" colspan="3">{{ $leavingReason ?: ' ' }}</td>
        </tr>
        <tr>
            <td class="lbl-cell">अन्तिम उत्तीर्ण परीक्षा</td>
            <td class="val-cell">{{ $lastExam ?: ' ' }}</td>
            <td class="lbl-cell" style="padding-left: 10px;">सत्र</td>
            <td class="val-cell nowrap-val">{{ $passYear ?: ' ' }}</td>
        </tr>
        <tr>
            <td class="lbl-cell">अनुत्तीर्ण परीक्षा</td>
            <td class="val-cell" colspan="3">{{ $failedExam ?: ' ' }}</td>
        </tr>
    </table>

    <div class="subjects-block">
        <div style="font-weight: bold; margin-bottom: 3px;">विषय :</div>
        <div class="subject-row"><strong>1.</strong> &nbsp;<span class="en">{{ $subjects[0] }}</span></div>
        <div class="subject-row"><strong>2.</strong> &nbsp;<span class="en">{{ $subjects[1] }}</span></div>
        <div class="subject-row"><strong>3.</strong> &nbsp;<span class="en">{{ $subjects[2] }}</span></div>
    </div>

    <div class="char-row">
        <strong>चरित्र</strong>
        <span class="line-val" style="min-width: 190px; text-align: center;">{{ $characterVal }}</span>
    </div>

    <div class="footer-sign">
        प्राचार्य &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br>
        राजकीय स्नातकोत्तर महाविद्यालय, प्रतापगढ़ (राज.)
    </div>

    <div class="dues-row">
        सभी बकाया चुका दिया &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; हाँ / नहीं
    </div>

    <div class="lecture-heading">
        व्याख्यान &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; उपस्थिति निम्नानुसार
    </div>

    <table class="lecture-table">
        <thead>
            <tr>
                <th class="num-col"></th>
                <th style="width: 30%;">विषय</th>
                <th style="width: 22%;">व्याख्यान दिये गये</th>
                <th style="width: 22%;">व्याख्यान उपस्थिति</th>
                <th style="width: 26%;">विशेष विवरण</th>
            </tr>
        </thead>
        <tbody>
            @for ($i = 1; $i <= 5; $i++)
                <tr>
                    <td class="num-col">{{ $i }}.</td>
                    <td class="en">{{ $subjects[$i - 1] ?? '' }}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            @endfor
        </tbody>
    </table>
</body>
</html>
