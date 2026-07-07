<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Ripoti ya Wanafunzi - CASFETA</title>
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

        .summary-box { border: 1px solid #000; padding: 8px; margin-bottom: 8px; }
        .summary-box h4 { font-size: 9pt; font-weight: bold; margin-bottom: 4px; }

        .two-col { width: 100%; }
        .two-col td { width: 50%; vertical-align: top; padding-right: 8px; }
        .two-col td:last-child { padding-right: 0; padding-left: 8px; }

        .footer { margin-top: 15px; border-top: 1px solid #000; padding-top: 5px; font-size: 7pt; color: #555; }
        .footer-table { width: 100%; }
        .footer-table td { vertical-align: top; }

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
                <div class="report-title">RIPOTI YA WANAFUNZI</div>
                <div class="report-meta">Kipindi: {{ $dateRange['text'] }} | Imeandaliwa: {{ now()->format('d/m/Y H:i') }}</div>
            </td>
        </tr>
    </table>

    <!-- Summary Statistics -->
    <div class="section-title">MUHTASARI WA TAKWIMU</div>
    <table class="two-col">
        <tr>
            <td>
                <table class="stats-table">
                    <tr><td class="stat-label">Jumla ya Wanafunzi</td><td class="stat-value">{{ number_format($totalMembers) }}</td></tr>
                    <tr><td class="stat-label">Wanafunzi Hai</td><td class="stat-value">{{ number_format($activeMembers) }}</td></tr>
                    <tr><td class="stat-label">Wanafunzi Wapya (Kipindi)</td><td class="stat-value">{{ number_format($newMembers) }}</td></tr>
                </table>
            </td>
            <td>
                <table class="stats-table">
                    <tr><td class="stat-label">Wanaume (ME)</td><td class="stat-value">{{ number_format($maleMembers) }}</td></tr>
                    <tr><td class="stat-label">Wanawake (KE)</td><td class="stat-value">{{ number_format($femaleMembers) }}</td></tr>
                    <tr><td class="stat-label">Uwiano ME:KE</td><td class="stat-value">{{ $femaleMembers > 0 ? round($maleMembers / $femaleMembers, 2) : '-' }}:1</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Members by Year of Study -->
    <div class="section-title">WANAFUNZI KWA MWAKA WA MASOMO</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Mwaka wa Masomo</th>
                <th class="num">Idadi</th>
                <th class="num">Asilimia (%)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($membersByYear as $year)
            <tr>
                <td>Mwaka wa {{ $year->year_of_study }}</td>
                <td class="num">{{ number_format($year->count) }}</td>
                <td class="num">{{ $totalMembers > 0 ? round(($year->count / $totalMembers) * 100, 1) : 0 }}%</td>
            </tr>
            @endforeach
            <tr style="font-weight: bold; background: #e8e8e8;">
                <td>JUMLA</td>
                <td class="num">{{ number_format($membersByYear->sum('count')) }}</td>
                <td class="num">100%</td>
            </tr>
        </tbody>
    </table>

    <!-- Members by Seli -->
    <div class="section-title">WANAFUNZI KWA SELI</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Jina la Seli</th>
                <th class="num">Idadi</th>
                <th class="num">Asilimia (%)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($membersBySeli as $index => $seli)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $seli->name }}</td>
                <td class="num">{{ number_format($seli->members_count) }}</td>
                <td class="num">{{ $totalMembers > 0 ? round(($seli->members_count / $totalMembers) * 100, 1) : 0 }}%</td>
            </tr>
            @endforeach
            <tr style="font-weight: bold; background: #e8e8e8;">
                <td colspan="2">JUMLA</td>
                <td class="num">{{ number_format($membersBySeli->sum('members_count')) }}</td>
                <td class="num">100%</td>
            </tr>
        </tbody>
    </table>

    <!-- Members by Course -->
    @if($membersByCourse->count() > 0)
    <div class="section-title">WANAFUNZI KWA PROGRAM (TOP 10)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Program/Course</th>
                <th class="num">Idadi</th>
                <th class="num">Asilimia (%)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($membersByCourse as $index => $course)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $course->course_program }}</td>
                <td class="num">{{ number_format($course->count) }}</td>
                <td class="num">{{ $totalMembers > 0 ? round(($course->count / $totalMembers) * 100, 1) : 0 }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <!-- Signature & Footer -->
    <div class="signature-area">
        <table style="width: 100%;">
            <tr>
                <td style="width: 50%;">
                    <div class="sig-line"></div>
                    <div class="sig-label">Imeandaliwa na (Jina & Sahihi)</div>
                </td>
                <td style="width: 50%; text-align: right;">
                    <div class="sig-line"></div>
                    <div class="sig-label">Tarehe</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <table class="footer-table">
            <tr>
                <td>CASFETA Fellowship - Ripoti ya Wanafunzi</td>
                <td style="text-align: right;">Imetengenezwa na CASFETA MIS | {{ now()->format('d/m/Y H:i:s') }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
