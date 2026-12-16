<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Character Certificate</title>
    <style>
        @page {
            margin: 22px;
        }
        body {
            font-family: "DejaVu Serif", "Times New Roman", serif;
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
            padding: 26px 32px;
        }
        .header-college {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 0.3px;
            margin-bottom: 18px;
        }
        .title-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .logo-cell {
            width: 120px;
            vertical-align: middle;
        }
        .logo-cell img {
            width: 95px;
            height: auto;
        }
        .title-cell {
            text-align: center;
            vertical-align: middle;
            padding-right: 120px;
        }
        .title-box {
            display: inline-block;
            border: 2px solid #222;
            border-radius: 6px;
            background: #f3f3f3;
            padding: 8px 26px;
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            margin-bottom: 24px;
            font-size: 14px;
        }
        .meta-table td {
            padding: 4px 0;
            vertical-align: bottom;
        }
        .line-fill {
            display: inline-block;
            border-bottom: 1.5px solid #111;
            padding: 0 8px 2px 8px;
            font-weight: bold;
        }
        .serial-no {
            color: #b91c1c;
            font-weight: bold;
            font-size: 16px;
        }
        .cert-intro {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin: 18px 0 24px 0;
        }
        .cert-line {
            font-size: 15px;
            line-height: 2.3;
            margin: 6px 0;
        }
        .full-line {
            width: 68%;
            min-width: 300px;
        }
        .mid-line {
            min-width: 130px;
            text-align: center;
        }
        .bottom-date {
            margin-top: 32px;
            font-size: 14px;
        }
        .footer-sign {
            margin-top: 40px;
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
                        <span class="line-fill" style="min-width: 120px; text-align: center;">{{ $issueDate }}</span>
                    </td>
                </tr>
            </table>

            <div class="cert-intro">This is to certify that &mdash;</div>

            <div class="cert-line">
                Mr. / Ms. (Student Name):
                <span class="line-fill full-line">{{ $studentName ?: ' ' }}</span>
            </div>

            <div class="cert-line">
                Son / Daughter of Shri:
                <span class="line-fill full-line">{{ $fatherName ?: ' ' }}</span>
            </div>

            <div class="cert-line">
                has been a regular student of this college from session
                <span class="line-fill mid-line">{{ $sessionFrom }}</span>
                to
                <span class="line-fill mid-line">{{ $sessionTo }}</span>.
            </div>

            <div class="cert-line">
                During this period, his / her conduct and character has been
                <span class="line-fill" style="min-width: 210px; text-align: center;">{{ $characterText }}</span>.
            </div>

            <div class="bottom-date">
                <strong>Date:</strong>
                <span class="line-fill" style="min-width: 140px; text-align: center;">{{ $issueDate }}</span>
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
