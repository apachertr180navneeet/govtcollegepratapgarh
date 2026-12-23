<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Character Certificate</title>
    <style>
        @page {
            margin: 24px;
        }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 14px;
            color: #111;
            margin: 0;
            padding: 0;
        }
        .outer-border {
            border: 3px double #111;
            padding: 6px;
        }
        .inner-border {
            border: 1.5px solid #111;
            padding: 28px 34px;
        }
        .header-college {
            text-align: center;
            font-size: 21px;
            font-weight: bold;
            margin-bottom: 18px;
        }
        .title-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .logo-cell {
            width: 100px;
            vertical-align: middle;
        }
        .logo-cell img {
            width: 88px;
            height: auto;
        }
        .title-cell {
            text-align: center;
            vertical-align: middle;
        }
        .title-box {
            display: inline-block;
            border: 2px solid #222;
            background-color: #f3f3f3;
            padding: 8px 22px;
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
            font-size: 14px;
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
        .line-val {
            display: inline-block;
            border-bottom: 1px solid #111;
            padding: 0 8px 2px 8px;
            font-weight: bold;
        }
        .cert-intro {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin: 14px 0 22px 0;
        }
        .form-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .form-table td {
            padding: 10px 4px 4px 0;
            vertical-align: bottom;
            font-size: 15px;
        }
        .lbl-cell {
            white-space: nowrap;
            width: 1%;
            padding-right: 10px;
        }
        .val-cell {
            border-bottom: 1px solid #111;
            font-weight: bold;
            padding-left: 8px;
        }
        .para-line {
            font-size: 15px;
            line-height: 2.2;
            margin-top: 12px;
        }
        .bottom-date {
            margin-top: 34px;
            font-size: 14px;
        }
        .footer-sign {
            margin-top: 42px;
            text-align: right;
            font-weight: bold;
            font-size: 15px;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    @php
        $logoPath = public_path('assets/college-logo.png');
        $studentName = $student->student_name ?? $application->candidate_name ?? '';
        $fatherName = $student->father_name ?? $application->father_name ?? '';
        $sessionFrom = $student->session ?? '2026';
        $sessionTo = $student->pass_year ?? '2027';
        $characterText = $character ?? 'Good / Satisfactory';
        $issueDate = date('d-m-Y');
    @endphp

    <div class="outer-border">
        <div class="inner-border">
            <div class="header-college">
                Government Post Graduate College, Pratapgarh (Raj.)
            </div>

            <table class="title-table">
                <tr>
                    <td class="logo-cell">
                        @if(file_exists($logoPath))
                            <img src="{{ $logoPath }}" alt="College Logo">
                        @endif
                    </td>
                    <td class="title-cell">
                        <span class="title-box">CHARACTER CERTIFICATE</span>
                    </td>
                    <td style="width: 100px;">&nbsp;</td>
                </tr>
            </table>

            <table class="meta-table">
                <tr>
                    <td style="width: 55%;">
                        <strong>Serial No.:</strong>
                        <span class="serial-no">{{ $certificate_number }}</span>
                    </td>
                    <td style="width: 45%; text-align: right;">
                        <strong>Date:</strong>
                        <span class="line-val" style="min-width: 110px; text-align: center;">{{ $issueDate }}</span>
                    </td>
                </tr>
            </table>

            <div class="cert-intro">This is to certify that -</div>

            <table class="form-table">
                <tr>
                    <td class="lbl-cell">Mr. / Ms. (Candidate Name)</td>
                    <td class="val-cell">{{ $studentName ?: ' ' }}</td>
                </tr>
                <tr>
                    <td class="lbl-cell">Son / Daughter of Shri</td>
                    <td class="val-cell">{{ $fatherName ?: ' ' }}</td>
                </tr>
            </table>

            <div class="para-line">
                has been a regular student of this college from session
                <span class="line-val" style="min-width: 90px; text-align: center;">{{ $sessionFrom }}</span>
                to
                <span class="line-val" style="min-width: 90px; text-align: center;">{{ $sessionTo }}</span>.
            </div>

            <div class="para-line">
                During this period, his / her conduct and character has been
                <span class="line-val" style="min-width: 190px; text-align: center;">{{ $characterText }}</span>.
            </div>

            <div class="bottom-date">
                <strong>Date:</strong>
                <span class="line-val" style="min-width: 120px; text-align: center;">{{ $issueDate }}</span>
            </div>

            <div class="footer-sign">
                Principal<br>
                Government Post Graduate College<br>
                Pratapgarh (Raj.)
            </div>
        </div>
    </div>
</body>
</html>
