<!DOCTYPE html>
<html lang="hi">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Character Certificate</title>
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
            margin: 22px;
        }
        body {
            font-family: 'Mangal', 'DejaVu Sans', sans-serif;
            font-size: 14px;
            color: #111;
            margin: 0;
            padding: 0;
            line-height: 1.5;
        }
        .en {
            font-family: "Times New Roman", Times, serif;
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
            margin-bottom: 16px;
        }
        .title-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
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
            background-color: #6b7280;
            color: #ffffff;
            border: 2px solid #111;
            border-radius: 8px;
            padding: 6px 26px;
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
            font-size: 14px;
        }
        .meta-table td {
            padding: 4px 0;
            vertical-align: bottom;
        }
        .serial-no {
            color: #b91c1c;
            font-weight: bold;
            font-size: 16px;
            padding-left: 12px;
            font-family: "Times New Roman", Times, serif;
        }
        .line-val {
            display: inline-block;
            border-bottom: 1.2px solid #111;
            padding: 0 8px 2px 8px;
            font-weight: bold;
        }
        .cert-intro {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin: 12px 0 20px 0;
        }
        .form-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .form-table td {
            padding: 10px 4px 3px 0;
            vertical-align: bottom;
            font-size: 15px;
        }
        .lbl-cell {
            white-space: nowrap;
            width: 1%;
            font-weight: bold;
            padding-right: 10px;
        }
        .val-cell {
            border-bottom: 1.2px solid #111;
            font-weight: bold;
            padding-left: 8px;
            font-family: "Times New Roman", Times, serif;
        }
        .para-line {
            font-size: 15px;
            line-height: 2.2;
            margin-top: 10px;
        }
        .bottom-date {
            margin-top: 30px;
            font-size: 14px;
        }
        .footer-sign {
            margin-top: 36px;
            text-align: right;
            font-weight: bold;
            font-size: 15px;
            line-height: 1.45;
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
        $characterText = $character ?? 'उत्तम';
        $issueDate = date('d-m-Y');
    @endphp

    <div class="outer-border">
        <div class="inner-border">
            <div class="header-college">
                राजकीय स्नातकोत्तर महाविद्यालय, प्रतापगढ़ (राज.)
            </div>

            <table class="title-table">
                <tr>
                    <td class="logo-cell">
                        @if(file_exists($logoPath))
                            <img src="data:image/png;base64,{{ base64_encode(file_get_contents($logoPath)) }}" alt="College Logo">
                        @endif
                    </td>
                    <td class="title-cell">
                        <span class="title-box">चरित्र प्रमाण-पत्र</span>
                    </td>
                    <td style="width: 100px;">&nbsp;</td>
                </tr>
            </table>

            <table class="meta-table">
                <tr>
                    <td style="width: 55%;">
                        <strong>क्रमांक</strong>
                        <span class="serial-no">{{ $certificate_number }}</span>
                    </td>
                    <td style="width: 45%; text-align: right;">
                        <strong>दिनांक</strong>
                        <span class="line-val en" style="min-width: 110px; text-align: center;">{{ $issueDate }}</span>
                    </td>
                </tr>
            </table>

            <div class="cert-intro">प्रमाणित किया जाता है कि &ndash;</div>

            <table class="form-table">
                <tr>
                    <td class="lbl-cell">श्री छात्र/छात्रा</td>
                    <td class="val-cell">{{ $studentName ?: ' ' }}</td>
                </tr>
                <tr>
                    <td class="lbl-cell">आत्मज/आत्मजा श्री</td>
                    <td class="val-cell">{{ $fatherName ?: ' ' }}</td>
                </tr>
            </table>

            <div class="para-line">
                सत्र <span class="line-val en" style="min-width: 90px; text-align: center;">{{ $sessionFrom }}</span>
                से <span class="line-val en" style="min-width: 90px; text-align: center;">{{ $sessionTo }}</span>
                तक इस महाविद्यालय के नियमित छात्र/छात्रा रहे/रही है।
            </div>

            <div class="para-line">
                इस अवधि में इनका आचरण एवं चरित्र
                <span class="line-val" style="min-width: 180px; text-align: center;">{{ $characterText }}</span>
                रहा है/था।
            </div>

            <div class="bottom-date">
                <strong>दिनांक</strong>
                <span class="line-val en" style="min-width: 120px; text-align: center;">{{ $issueDate }}</span>
            </div>

            <div class="footer-sign">
                प्राचार्य<br>
                राजकीय स्नातकोत्तर महाविद्यालय<br>
                प्रतापगढ़ (राज.)
            </div>
        </div>
    </div>
</body>
</html>
