<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Taarifa ya Ibada - {{ $attendance->meeting_date->format('d/m/Y') }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm 15mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #000;
        }

        /* Header */
        .header-table {
            width: 100%;
            margin-bottom: 8px;
        }

        .header-table td {
            vertical-align: middle;
        }

        .logo {
            width: 50px;
            height: 50px;
        }

        .header-title {
            font-size: 11pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding-left: 10px;
        }

        /* Date line */
        .date-line {
            margin: 12px 0 10px 0;
            font-weight: bold;
            font-size: 11pt;
        }

        .underline-value {
            border-bottom: 1px solid #000;
            padding: 0 15px;
        }

        /* Attendance tables */
        .att-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .att-table td, .att-table th {
            border: 1px solid #000;
            padding: 5px 8px;
            font-size: 10pt;
        }

        .att-table th {
            font-weight: bold;
            text-align: center;
            background-color: #f0f0f0;
        }

        .att-table .label-cell {
            text-align: left;
            font-weight: bold;
            width: 45%;
        }

        .att-table .value-cell {
            text-align: center;
            width: 18%;
        }

        /* Form lines table */
        .form-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2px;
        }

        .form-table td {
            padding: 4px 0;
            font-size: 10.5pt;
            vertical-align: bottom;
        }

        .form-table .form-label {
            font-weight: bold;
            white-space: nowrap;
            padding-right: 5px;
        }

        .form-table .form-value {
            border-bottom: 1px dotted #000;
            width: 100%;
        }

        /* Wageni inline */
        .wageni-table {
            width: 100%;
            margin: 5px 0;
        }

        .wageni-table td {
            font-size: 10.5pt;
            padding: 3px 5px;
            vertical-align: bottom;
        }

        .wageni-label {
            font-weight: bold;
        }

        .wageni-val {
            border-bottom: 1px dotted #000;
            text-align: center;
            min-width: 40px;
        }

        /* Converts */
        .converts-title {
            font-weight: bold;
            font-size: 10.5pt;
            margin: 7px 0 3px 0;
        }

        .converts-table {
            width: 100%;
        }

        .converts-table td {
            font-size: 10pt;
            padding: 2px 3px;
            vertical-align: bottom;
        }

        .convert-num {
            font-weight: bold;
            width: 20px;
        }

        .convert-name {
            border-bottom: 1px dotted #000;
        }

        /* Section header */
        .section-header {
            font-weight: bold;
            font-size: 11pt;
            margin: 10px 0 3px 0;
            text-transform: uppercase;
        }

        /* Prepared by */
        .prepared-table {
            width: 100%;
            margin: 5px 0;
        }

        .prepared-table td {
            font-size: 10.5pt;
            padding: 3px 5px;
            vertical-align: bottom;
        }

        .prepared-label {
            font-weight: bold;
            white-space: nowrap;
        }

        .prepared-val {
            border-bottom: 1px dotted #000;
        }

        /* Signature */
        .signature-table {
            width: 100%;
            margin-top: 25px;
        }

        .sig-line {
            border-bottom: 1px solid #000;
            height: 30px;
        }

        .sig-label {
            font-size: 9pt;
            font-style: italic;
            text-align: center;
            padding-top: 3px;
        }

        /* Footer */
        .footer {
            margin-top: 20px;
            text-align: center;
            font-weight: bold;
            font-size: 10pt;
            text-transform: uppercase;
            border-top: 2px solid #000;
            padding-top: 8px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <table class="header-table">
        <tr>
            <td style="width: 55px;">
                <img src="{{ public_path('images/casfeta.png') }}" class="logo" alt="CASFETA">
            </td>
            <td class="header-title">
                THE CHRIST'S AMBASSADORS STUDENTS FELLOWSHIP TANZANIA (CASFETA)
            </td>
        </tr>
    </table>

    <!-- Date Line -->
    <div class="date-line">
        TAARIFA YA IBADA YA <span class="underline-value">{{ $attendance->meeting_date->locale('sw')->translatedFormat('l') }}</span>
        TAREHE <span class="underline-value">{{ $attendance->meeting_date->format('d/m/Y') }}</span>
    </div>

    <!-- MAHUDHURIO - Wanafunzi -->
    <table class="att-table">
        <tr>
            <th class="label-cell">WATU WALIOKUWEPO</th>
            <th class="value-cell">ME</th>
            <th class="value-cell">KE</th>
            <th class="value-cell">JUMLA</th>
        </tr>
        <tr>
            <td class="label-cell">Wanafunzi</td>
            <td class="value-cell">{{ $attendance->presentMaleCount() }}</td>
            <td class="value-cell">{{ $attendance->presentFemaleCount() }}</td>
            <td class="value-cell"><strong>{{ $attendance->presentCount() }}</strong></td>
        </tr>
    </table>

    <!-- MAHUDHURIO - Wageni -->
    <table class="att-table">
        <tr>
            <th class="label-cell">WATU WALIOKUWEPO</th>
            <th class="value-cell">ME</th>
            <th class="value-cell">KE</th>
            <th class="value-cell">JUMLA</th>
        </tr>
        <tr>
            <td class="label-cell">Wageni</td>
            <td class="value-cell">{{ $attendance->visitors_male ?? 0 }}</td>
            <td class="value-cell">{{ $attendance->visitors_female ?? 0 }}</td>
            <td class="value-cell"><strong>{{ $attendance->visitors_total }}</strong></td>
        </tr>
    </table>

    <!-- Time fields -->
    <table class="form-table">
        <tr>
            <td class="form-label">MUDA WA KUANZA MAOMBI</td>
            <td class="form-value">{{ $attendance->prayer_start_time ? \Carbon\Carbon::parse($attendance->prayer_start_time)->format('H:i') : '' }}</td>
        </tr>
    </table>
    <table class="form-table">
        <tr>
            <td class="form-label">MUDA WA KUMALIZA MAOMBI</td>
            <td class="form-value">{{ $attendance->prayer_end_time ? \Carbon\Carbon::parse($attendance->prayer_end_time)->format('H:i') : '' }}</td>
        </tr>
    </table>
    <table class="form-table">
        <tr>
            <td class="form-label">MUDA WA KUANZA IBADA KUU</td>
            <td class="form-value">{{ $attendance->service_start_time ? \Carbon\Carbon::parse($attendance->service_start_time)->format('H:i') : '' }}</td>
        </tr>
    </table>
    <table class="form-table">
        <tr>
            <td class="form-label">MUDA WA KUMALIZA IBADA KUU</td>
            <td class="form-value">{{ $attendance->service_end_time ? \Carbon\Carbon::parse($attendance->service_end_time)->format('H:i') : '' }}</td>
        </tr>
    </table>

    <!-- Service details -->
    <table class="form-table">
        <tr>
            <td class="form-label">IBADI YA TIKU YA KUSIFU NA KUABUDU WALIOKUWEPO</td>
            <td class="form-value">{{ $attendance->praise_worship_leader ?? '' }}</td>
        </tr>
    </table>
    <table class="form-table">
        <tr>
            <td class="form-label">MHUDUMU / MSIMAMIZI WA IBADA</td>
            <td class="form-value">{{ $attendance->service_minister ?? '' }}</td>
        </tr>
    </table>
    <table class="form-table">
        <tr>
            <td class="form-label">SOMO LILOFUNDISHWA NA</td>
            <td class="form-value">{{ $attendance->lesson_teacher ?? '' }}</td>
        </tr>
    </table>
    <table class="form-table">
        <tr>
            <td class="form-label">MAANDIKO</td>
            <td class="form-value">{{ $attendance->scripture_reference ?? '' }}</td>
        </tr>
    </table>

    <!-- Wageni inline -->
    <table class="wageni-table">
        <tr>
            <td class="wageni-label" style="width: 60px;">WAGENI</td>
            <td style="width: 25px;">ME</td>
            <td class="wageni-val" style="width: 60px;">{{ $attendance->visitors_male ?? '' }}</td>
            <td style="width: 25px;">KE</td>
            <td class="wageni-val" style="width: 60px;">{{ $attendance->visitors_female ?? '' }}</td>
            <td style="width: 45px;">JUMLA</td>
            <td class="wageni-val" style="width: 60px;">{{ $attendance->visitors_total > 0 ? $attendance->visitors_total : '' }}</td>
            <td></td>
        </tr>
    </table>

    <!-- Waliookoka/Kuhamia -->
    <div class="converts-title">WALIOOKOKA/KUHAMIA</div>
    @php
        $converts = $attendance->new_converts_array;
    @endphp
    <table class="converts-table">
        @for($i = 0; $i < 4; $i++)
        <tr>
            <td class="convert-num">{{ $i + 1 }}.</td>
            <td class="convert-name">{{ $converts[$i] ?? '' }}</td>
            <td style="width: 30px;"></td>
            <td class="convert-num">{{ $i + 5 }}.</td>
            <td class="convert-name">{{ $converts[$i + 4] ?? '' }}</td>
        </tr>
        @endfor
    </table>

    <!-- MAPATO -->
    <div class="section-header">MAPATO</div>
    <table class="form-table">
        <tr>
            <td class="form-label">SADAKA YA IBADA</td>
            <td class="form-value">{{ $attendance->service_offering > 0 ? 'TZS ' . number_format($attendance->service_offering, 2) : '' }}</td>
        </tr>
    </table>

    <!-- Imeandaliwa na -->
    <table class="prepared-table">
        <tr>
            <td class="prepared-label" style="width: 130px;">IMEANDALIWA NA</td>
            <td style="width: 15px;">1.</td>
            <td class="prepared-val">{{ $attendance->prepared_by ?? '' }}</td>
            <td style="width: 15px;">2.</td>
            <td class="prepared-val"></td>
        </tr>
    </table>

    <!-- Signature -->
    <table class="signature-table">
        <tr>
            <td style="width: 250px;">
                <div class="sig-line"></div>
                <div class="sig-label">Sahihi ya katibu wa kumita</div>
            </td>
            <td></td>
        </tr>
    </table>

    <!-- Footer -->
    <div class="footer">
        MADHHIRISHO YA UTENDAJI KAZI WA NGUVU ZA MUNGU
    </div>
</body>
</html>
