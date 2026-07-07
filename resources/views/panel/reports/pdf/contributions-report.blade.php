<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Ripoti ya Michango - CASFETA</title>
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

        .amount { font-family: 'Courier New', monospace; }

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
                <div class="report-title">RIPOTI YA MICHANGO</div>
                <div class="report-meta">Kipindi: {{ $dateRange['text'] }} | Imeandaliwa: {{ now()->format('d/m/Y H:i') }}</div>
            </td>
        </tr>
    </table>

    <!-- Summary Statistics -->
    <div class="section-title">MUHTASARI WA FEDHA</div>
    <table class="two-col">
        <tr>
            <td>
                <table class="stats-table">
                    <tr><td class="stat-label">Jumla ya Michango</td><td class="stat-value amount">TZS {{ number_format($totalContributions, 2) }}</td></tr>
                    <tr><td class="stat-label">Idadi ya Michango</td><td class="stat-value">{{ number_format($contributionCount) }}</td></tr>
                </table>
            </td>
            <td>
                <table class="stats-table">
                    <tr><td class="stat-label">Wastani wa Mchango</td><td class="stat-value amount">TZS {{ number_format($averageContribution, 2) }}</td></tr>
                    <tr><td class="stat-label">Wachangiaji Tofauti</td><td class="stat-value">{{ number_format($uniqueContributors) }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Contributions by Type -->
    @if($contributionsByType->count() > 0)
    <div class="section-title">MICHANGO KWA AINA</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Aina ya Mchango</th>
                <th class="num">Kiasi (TZS)</th>
                <th class="num">Asilimia (%)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contributionsByType as $index => $type)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $type->description ?? 'Mchango wa Kawaida' }}</td>
                <td class="num amount">{{ number_format($type->total, 2) }}</td>
                <td class="num">{{ $totalContributions > 0 ? round(($type->total / $totalContributions) * 100, 1) : 0 }}%</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="2">JUMLA</td>
                <td class="num amount">TZS {{ number_format($contributionsByType->sum('total'), 2) }}</td>
                <td class="num">100%</td>
            </tr>
        </tbody>
    </table>
    @endif

    <!-- Monthly Trend -->
    @if($contributionTrend->count() > 0)
    <div class="section-title">MWENENDO WA MICHANGO KWA MWEZI</div>
    @php
        $months = ['', 'Januari', 'Februari', 'Machi', 'Aprili', 'Mei', 'Juni', 'Julai', 'Agosti', 'Septemba', 'Oktoba', 'Novemba', 'Desemba'];
    @endphp
    <table class="data-table">
        <thead>
            <tr>
                <th>Mwezi</th>
                <th class="num">Idadi</th>
                <th class="num">Kiasi (TZS)</th>
                <th class="num">Wastani (TZS)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contributionTrend as $trend)
            <tr>
                <td>{{ $months[$trend->month] ?? $trend->month }} {{ $trend->year }}</td>
                <td class="num">{{ number_format($trend->count) }}</td>
                <td class="num amount">{{ number_format($trend->total, 2) }}</td>
                <td class="num amount">{{ $trend->count > 0 ? number_format($trend->total / $trend->count, 2) : '0.00' }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td>JUMLA</td>
                <td class="num">{{ number_format($contributionTrend->sum('count')) }}</td>
                <td class="num amount">TZS {{ number_format($contributionTrend->sum('total'), 2) }}</td>
                <td class="num"></td>
            </tr>
        </tbody>
    </table>
    @endif

    <!-- Top Contributors -->
    @if($topContributors->count() > 0)
    <div class="section-title">WACHANGIAJI WAKUBWA (TOP 10)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Jina</th>
                <th>Namba</th>
                <th class="num">Kiasi (TZS)</th>
                <th class="num">Asilimia (%)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($topContributors as $index => $member)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $member->first_name }} {{ $member->last_name }}</td>
                <td>{{ $member->member_number }}</td>
                <td class="num amount">{{ number_format($member->total_contribution, 2) }}</td>
                <td class="num">{{ $totalContributions > 0 ? round(($member->total_contribution / $totalContributions) * 100, 1) : 0 }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <!-- Signature -->
    <div class="signature-area">
        <table style="width: 100%;">
            <tr>
                <td style="width: 33%;"><div class="sig-line"></div><div class="sig-label">Imeandaliwa na</div></td>
                <td style="width: 33%; text-align: center;"><div class="sig-line"></div><div class="sig-label">Imehakikiwa na (Mhasibu)</div></td>
                <td style="width: 33%; text-align: right;"><div class="sig-line"></div><div class="sig-label">Tarehe</div></td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <table class="footer-table">
            <tr>
                <td>CASFETA Fellowship - Ripoti ya Michango</td>
                <td style="text-align: right;">Imetengenezwa na CASFETA MIS | {{ now()->format('d/m/Y H:i:s') }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
