<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Ripoti ya Mahudhurio - CASFETA</title>
    <style>
        @page { size: A4 portrait; margin: 12mm 15mm; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 9pt; color: #000; line-height: 1.3; }

        .header-table { width: 100%; margin-bottom: 5px; border-bottom: 2px solid #000; padding-bottom: 8px; }
        .header-table td { vertical-align: middle; }
        .logo { width: 45px; height: 45px; }
        .org-name { font-size: 11pt; font-weight: bold; text-transform: uppercase; }
        .report-title { font-size: 10pt; font-weight: bold; margin-top: 3px; }
        .report-meta { font-size: 8pt; color: #333; margin-top: 2px; }

        .section-title { font-size: 10pt; font-weight: bold; text-transform: uppercase; background: #e8e8e8; padding: 5px 8px; margin: 10px 0 5px 0; border-left: 3px solid #000; }

        .stats-table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        .stats-table td { padding: 6px 10px; border: 1px solid #999; font-size: 9pt; }
        .stats-table .stat-label { font-weight: bold; background: #f5f5f5; width: 50%; }
        .stats-table .stat-value { text-align: right; font-weight: bold; }

        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        .data-table th { background: #333; color: #fff; font-size: 8pt; padding: 5px 6px; text-align: left; font-weight: bold; text-transform: uppercase; }
        .data-table td { padding: 4px 6px; border-bottom: 1px solid #ddd; font-size: 8pt; }
        .data-table tr:nth-child(even) { background: #f9f9f9; }
        .data-table .num { text-align: right; }
        .data-table .total-row { font-weight: bold; background: #e8e8e8 !important; }

        .two-col { width: 100%; }
        .two-col td { width: 50%; vertical-align: top; padding-right: 8px; }
        .two-col td:last-child { padding-right: 0; padding-left: 8px; }

        .highlight-box { border: 2px solid #000; padding: 8px; margin: 8px 0; text-align: center; }
        .highlight-box .big-num { font-size: 18pt; font-weight: bold; }
        .highlight-box .label { font-size: 8pt; }

        .footer { margin-top: 15px; border-top: 1px solid #000; padding-top: 5px; font-size: 7pt; color: #555; }
        .footer-table { width: 100%; }

        .signature-area { margin-top: 20px; }
        .sig-line { border-bottom: 1px solid #000; width: 200px; height: 25px; display: inline-block; }
        .sig-label { font-size: 7pt; color: #555; }
    </style>
</head>
<body>
    <!-- Header -->
    <table class="header-table">
        <tr>
            <td style="width: 50px;"><img src="{{ public_path('images/casfeta.png') }}" class="logo" alt="CASFETA"></td>
            <td>
                <div class="org-name">THE CHRIST'S AMBASSADORS STUDENTS FELLOWSHIP TANZANIA (CASFETA)</div>
                <div class="report-title">RIPOTI YA MAHUDHURIO</div>
                <div class="report-meta">Kipindi: {{ $dateRange['text'] }} | Imeandaliwa: {{ now()->format('d/m/Y H:i') }}</div>
            </td>
        </tr>
    </table>

    <!-- Summary Statistics -->
    <div class="section-title">MUHTASARI WA TAKWIMU ZA MAHUDHURIO</div>
    <table class="two-col">
        <tr>
            <td>
                <table class="stats-table">
                    <tr><td class="stat-label">Jumla ya Mikutano</td><td class="stat-value">{{ number_format($totalSessions) }}</td></tr>
                    <tr><td class="stat-label">Asilimia ya Mahudhurio</td><td class="stat-value">{{ $attendanceRate }}%</td></tr>
                </table>
            </td>
            <td>
                <table class="stats-table">
                    <tr><td class="stat-label">Walihudhuria</td><td class="stat-value">{{ number_format($presentCount) }}</td></tr>
                    <tr><td class="stat-label">Hawakuhudhuria</td><td class="stat-value">{{ number_format($absentCount) }}</td></tr>
                    <tr><td class="stat-label">Ruhusa</td><td class="stat-value">{{ number_format($excusedCount) }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Attendance by Meeting Type -->
    <div class="section-title">MAHUDHURIO KWA AINA YA MKUTANO</div>
    @php
        $typeLabels = [
            'praise_worship' => 'Kusifu na Kuabudu (Jumatatu)',
            'word' => 'Neno (Jumanne)',
            'bible_study' => 'Bible Study (Jumatano)',
            'word_thursday' => 'Neno (Alhamisi)',
            'testimony' => 'Shuhuda (Ijumaa)',
            'special' => 'Mkutano Maalum',
        ];
    @endphp
    <table class="data-table">
        <thead>
            <tr>
                <th>Aina ya Mkutano</th>
                <th class="num">Mikutano</th>
                <th class="num">Asilimia (%)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendanceByType as $type)
            <tr>
                <td>{{ $typeLabels[$type->meeting_type] ?? $type->meeting_type }}</td>
                <td class="num">{{ number_format($type->sessions) }}</td>
                <td class="num">{{ $totalSessions > 0 ? round(($type->sessions / $totalSessions) * 100, 1) : 0 }}%</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td>JUMLA</td>
                <td class="num">{{ number_format($attendanceByType->sum('sessions')) }}</td>
                <td class="num">100%</td>
            </tr>
        </tbody>
    </table>

    <!-- Attendance by Seli -->
    <div class="section-title">MAHUDHURIO KWA SELI</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Seli</th>
                <th class="num">Wanachama</th>
                <th class="num">Walihudhuria</th>
                <th class="num">Hawakuhudhuria</th>
                <th class="num">Ruhusa</th>
                <th class="num">Asilimia (%)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendanceBySeli as $index => $seli)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $seli->name }}</td>
                <td class="num">{{ $seli->members_count }}</td>
                <td class="num">{{ $seli->total_present ?? 0 }}</td>
                <td class="num">{{ $seli->total_absent ?? 0 }}</td>
                <td class="num">{{ $seli->total_excused ?? 0 }}</td>
                <td class="num">{{ $seli->attendance_rate ?? 0 }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Sessions Detail -->
    <div class="section-title">ORODHA YA MIKUTANO</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Tarehe</th>
                <th>Aina</th>
                <th class="num">Walihudhuria</th>
                <th class="num">Hawakuhudhuria</th>
                <th class="num">Ruhusa</th>
                <th class="num">Jumla</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendanceSessions as $index => $session)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $session->meeting_date->format('d/m/Y') }}</td>
                <td>{{ $session->meeting_type_short_label }}</td>
                <td class="num">{{ $session->presentCount() }}</td>
                <td class="num">{{ $session->absentCount() }}</td>
                <td class="num">{{ $session->excusedCount() }}</td>
                <td class="num">{{ $session->totalCount() }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Top Attendees -->
    <div class="section-title">WANAFUNZI WENYE MAHUDHURIO MAZURI (TOP 10)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Jina</th>
                <th>Namba</th>
                <th class="num">Mahudhurio</th>
            </tr>
        </thead>
        <tbody>
            @foreach($topAttendees as $index => $member)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $member->first_name }} {{ $member->last_name }}</td>
                <td>{{ $member->member_number }}</td>
                <td class="num">{{ $member->present_count ?? 0 }} mara</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Signature -->
    <div class="signature-area">
        <table style="width: 100%;">
            <tr>
                <td style="width: 50%;"><div class="sig-line"></div><div class="sig-label">Imeandaliwa na (Jina & Sahihi)</div></td>
                <td style="width: 50%; text-align: right;"><div class="sig-line"></div><div class="sig-label">Tarehe</div></td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <table class="footer-table">
            <tr>
                <td>CASFETA Fellowship - Ripoti ya Mahudhurio</td>
                <td style="text-align: right;">Imetengenezwa na CASFETA MIS | {{ now()->format('d/m/Y H:i:s') }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
