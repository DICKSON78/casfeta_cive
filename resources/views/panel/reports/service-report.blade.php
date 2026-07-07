<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            background: #fff;
        }

        .page {
            max-width: 180mm;
            margin: 0 auto;
        }

        /* Header */
        .header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
        }

        .logo {
            width: 55px;
            height: 55px;
            flex-shrink: 0;
        }

        .header-title {
            font-size: 11pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            line-height: 1.3;
        }

        /* Date line */
        .date-line {
            margin: 12px 0 10px 0;
            font-weight: bold;
            font-size: 11pt;
        }

        .underline-value {
            border-bottom: 1px solid #000;
            display: inline-block;
            min-width: 120px;
            text-align: center;
            padding: 0 8px;
        }

        /* Attendance Table (MAHUDHURIO) */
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
            background: #f5f5f5;
        }

        .att-table .label {
            text-align: left;
            font-weight: bold;
        }

        .att-table .value {
            text-align: center;
            min-width: 50px;
        }

        /* Form rows - simple label: value with underline */
        .form-line {
            display: flex;
            align-items: baseline;
            margin: 7px 0;
            font-size: 10.5pt;
        }

        .form-line .label {
            font-weight: bold;
            white-space: nowrap;
            margin-right: 5px;
        }

        .form-line .dotted {
            flex: 1;
            border-bottom: 1px dotted #000;
            min-height: 16px;
            padding-left: 5px;
        }

        /* Wageni inline */
        .wageni-row {
            display: flex;
            align-items: baseline;
            gap: 15px;
            margin: 7px 0;
            font-size: 10.5pt;
        }

        .wageni-row .label {
            font-weight: bold;
        }

        .wageni-row .item {
            display: flex;
            align-items: baseline;
            gap: 3px;
        }

        .wageni-row .item .val {
            border-bottom: 1px dotted #000;
            min-width: 50px;
            display: inline-block;
            text-align: center;
        }

        /* Converts grid */
        .converts-title {
            font-weight: bold;
            font-size: 10.5pt;
            margin: 7px 0 5px 0;
        }

        .converts-grid {
            display: flex;
            gap: 30px;
        }

        .converts-col {
            flex: 1;
        }

        .convert-item {
            display: flex;
            align-items: baseline;
            margin: 3px 0;
            font-size: 10pt;
        }

        .convert-item .num {
            font-weight: bold;
            min-width: 18px;
        }

        .convert-item .name {
            flex: 1;
            border-bottom: 1px dotted #000;
            min-height: 16px;
            padding-left: 3px;
        }

        /* Mapato section */
        .section-header {
            font-weight: bold;
            font-size: 11pt;
            margin: 10px 0 5px 0;
            text-transform: uppercase;
        }

        /* Imeandaliwa na */
        .prepared-row {
            display: flex;
            align-items: baseline;
            gap: 20px;
            margin: 7px 0;
            font-size: 10.5pt;
        }

        .prepared-row .label {
            font-weight: bold;
            white-space: nowrap;
        }

        .prepared-item {
            display: flex;
            align-items: baseline;
            gap: 3px;
        }

        .prepared-item .num {
            font-weight: bold;
        }

        .prepared-item .val {
            border-bottom: 1px dotted #000;
            min-width: 150px;
            display: inline-block;
            padding-left: 3px;
        }

        /* Signature */
        .signature-section {
            margin-top: 25px;
            display: flex;
            justify-content: space-between;
        }

        .sig-box {
            text-align: center;
        }

        .sig-line {
            border-bottom: 1px solid #000;
            width: 200px;
            height: 30px;
            margin-bottom: 3px;
        }

        .sig-label {
            font-size: 9pt;
            font-style: italic;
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

        /* Print */
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
            .page { padding: 0; }
        }

        .print-btn {
            position: fixed;
            top: 15px;
            right: 15px;
            padding: 10px 20px;
            background: #333;
            color: #fff;
            border: none;
            cursor: pointer;
            font-size: 14px;
            border-radius: 5px;
            z-index: 100;
        }

        .print-btn:hover { background: #555; }

        .download-btn {
            position: fixed;
            top: 15px;
            right: 180px;
            padding: 10px 20px;
            background: #1a56db;
            color: #fff;
            border: none;
            cursor: pointer;
            font-size: 14px;
            border-radius: 5px;
            z-index: 100;
            text-decoration: none;
        }

        .download-btn:hover { background: #1e40af; }
    </style>
</head>
<body>
    <button class="print-btn no-print" onclick="window.print()">Chapisha / Print</button>
    <a href="{{ route('reports.service.pdf', $attendance->id) }}" class="download-btn no-print">PDF Download</a>

    <div class="page">
        <!-- Header -->
        <div class="header">
            <img src="{{ asset('images/casfeta.png') }}" alt="CASFETA" class="logo" onerror="this.style.display='none'">
            <div class="header-title">
                THE CHRIST'S AMBASSADORS STUDENTS FELLOWSHIP TANZANIA (CASFETA)
            </div>
        </div>

        <!-- Date Line -->
        <div class="date-line">
            TAARIFA YA IBADA YA <span class="underline-value">{{ $attendance->meeting_date->locale('sw')->translatedFormat('l') }}</span>
            TAREHE <span class="underline-value">{{ $attendance->meeting_date->format('d/m/Y') }}</span>
        </div>

        <!-- MAHUDHURIO Table -->
        <table class="att-table">
            <tr>
                <th class="label" style="width:45%;">WATU WALIOKUWEPO</th>
                <th style="width:18%;">ME</th>
                <th style="width:18%;">KE</th>
                <th style="width:19%;">JUMLA</th>
            </tr>
            <tr>
                <td class="label">Wanafunzi</td>
                <td class="value">{{ $attendance->presentMaleCount() }}</td>
                <td class="value">{{ $attendance->presentFemaleCount() }}</td>
                <td class="value"><strong>{{ $attendance->presentCount() }}</strong></td>
            </tr>
        </table>

        <!-- MUDA WA IBADA -->
        <table class="att-table">
            <tr>
                <th class="label" style="width:45%;">WATU WALIOKUWEPO</th>
                <th style="width:18%;">ME</th>
                <th style="width:18%;">KE</th>
                <th style="width:19%;">JUMLA</th>
            </tr>
            <tr>
                <td class="label">Wageni</td>
                <td class="value">{{ $attendance->visitors_male ?? 0 }}</td>
                <td class="value">{{ $attendance->visitors_female ?? 0 }}</td>
                <td class="value"><strong>{{ $attendance->visitors_total }}</strong></td>
            </tr>
        </table>

        <!-- Time fields -->
        <div class="form-line">
            <span class="label">MUDA WA KUANZA MAOMBI</span>
            <span class="dotted">{{ $attendance->prayer_start_time ? \Carbon\Carbon::parse($attendance->prayer_start_time)->format('H:i') : '' }}</span>
        </div>
        <div class="form-line">
            <span class="label">MUDA WA KUMALIZA MAOMBI</span>
            <span class="dotted">{{ $attendance->prayer_end_time ? \Carbon\Carbon::parse($attendance->prayer_end_time)->format('H:i') : '' }}</span>
        </div>
        <div class="form-line">
            <span class="label">MUDA WA KUANZA IBADA KUU</span>
            <span class="dotted">{{ $attendance->service_start_time ? \Carbon\Carbon::parse($attendance->service_start_time)->format('H:i') : '' }}</span>
        </div>
        <div class="form-line">
            <span class="label">MUDA WA KUMALIZA IBADA KUU</span>
            <span class="dotted">{{ $attendance->service_end_time ? \Carbon\Carbon::parse($attendance->service_end_time)->format('H:i') : '' }}</span>
        </div>

        <!-- Service details -->
        <div class="form-line">
            <span class="label">IBADI YA TIKU YA KUSIFU NA KUABUDU WALIOKUWEPO</span>
            <span class="dotted">{{ $attendance->praise_worship_leader ?? '' }}</span>
        </div>
        <div class="form-line">
            <span class="label">MHUDUMU / MSIMAMIZI WA IBADA</span>
            <span class="dotted">{{ $attendance->service_minister ?? '' }}</span>
        </div>
        <div class="form-line">
            <span class="label">SOMO LILOFUNDISHWA NA</span>
            <span class="dotted">{{ $attendance->lesson_teacher ?? '' }}</span>
        </div>
        <div class="form-line">
            <span class="label">MAANDIKO</span>
            <span class="dotted">{{ $attendance->scripture_reference ?? '' }}</span>
        </div>

        <!-- Wageni -->
        <div class="wageni-row">
            <span class="label">WAGENI</span>
            <span class="item">ME <span class="val">{{ $attendance->visitors_male ?? '' }}</span></span>
            <span class="item">KE <span class="val">{{ $attendance->visitors_female ?? '' }}</span></span>
            <span class="item">JUMLA <span class="val">{{ $attendance->visitors_total > 0 ? $attendance->visitors_total : '' }}</span></span>
        </div>

        <!-- Waliookoka/Kuhamia -->
        <div class="converts-title">WALIOOKOKA/KUHAMIA</div>
        @php
            $converts = $attendance->new_converts_array;
        @endphp
        <div class="converts-grid">
            <div class="converts-col">
                @for($i = 1; $i <= 4; $i++)
                <div class="convert-item">
                    <span class="num">{{ $i }}.</span>
                    <span class="name">{{ $converts[$i-1] ?? '' }}</span>
                </div>
                @endfor
            </div>
            <div class="converts-col">
                @for($i = 5; $i <= 8; $i++)
                <div class="convert-item">
                    <span class="num">{{ $i }}.</span>
                    <span class="name">{{ $converts[$i-1] ?? '' }}</span>
                </div>
                @endfor
            </div>
        </div>

        <!-- MAPATO -->
        <div class="section-header">MAPATO</div>
        <div class="form-line">
            <span class="label">SADAKA YA IBADA</span>
            <span class="dotted">{{ $attendance->service_offering > 0 ? 'TZS ' . number_format($attendance->service_offering, 2) : '' }}</span>
        </div>

        <!-- Imeandaliwa na -->
        <div class="prepared-row">
            <span class="label">IMEANDALIWA NA</span>
            <span class="prepared-item">
                <span class="num">1.</span>
                <span class="val">{{ $attendance->prepared_by ?? '' }}</span>
            </span>
            <span class="prepared-item">
                <span class="num">2.</span>
                <span class="val"></span>
            </span>
        </div>

        <!-- Signature -->
        <div class="signature-section">
            <div class="sig-box">
                <div class="sig-line"></div>
                <div class="sig-label">Sahihi ya katibu wa kumita</div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            MADHHIRISHO YA UTENDAJI KAZI WA NGUVU ZA MUNGU
        </div>
    </div>

    <script>
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('print') === 'true') {
            window.onload = function() { window.print(); };
        }
    </script>
</body>
</html>
