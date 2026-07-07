<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Ripoti ya Matukio - CASFETA</title>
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

        .status-active { font-weight: bold; }
        .status-completed { color: #555; }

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
                <div class="report-title">RIPOTI YA MATUKIO</div>
                <div class="report-meta">Kipindi: {{ $dateRange['text'] }} | Imeandaliwa: {{ now()->format('d/m/Y H:i') }}</div>
            </td>
        </tr>
    </table>

    <!-- Summary Statistics -->
    <div class="section-title">MUHTASARI WA MATUKIO</div>
    <table class="two-col">
        <tr>
            <td>
                <table class="stats-table">
                    <tr><td class="stat-label">Jumla ya Matukio</td><td class="stat-value">{{ number_format($totalEvents) }}</td></tr>
                    <tr><td class="stat-label">Matukio Yaliyo Hai</td><td class="stat-value">{{ number_format($activeEvents) }}</td></tr>
                </table>
            </td>
            <td>
                <table class="stats-table">
                    <tr><td class="stat-label">Matukio Yaliyopita</td><td class="stat-value">{{ number_format($pastEvents) }}</td></tr>
                    <tr><td class="stat-label">Matukio Yajayo</td><td class="stat-value">{{ number_format($upcomingEvents) }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Events List -->
    <div class="section-title">ORODHA YA MATUKIO</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Tukio</th>
                <th>Tarehe</th>
                <th>Sehemu</th>
                <th>Hali</th>
            </tr>
        </thead>
        <tbody>
            @forelse($events as $index => $event)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $event->title }}</td>
                <td>{{ $event->event_date ? $event->event_date->format('d/m/Y') : '-' }}</td>
                <td>{{ $event->location ?? '-' }}</td>
                <td>
                    @if($event->is_active && $event->event_date && $event->event_date->isFuture())
                        Lijalo
                    @elseif($event->is_active)
                        Hai
                    @else
                        Limepita
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align: center;">Hakuna matukio katika kipindi hiki</td></tr>
            @endforelse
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
                <td>CASFETA Fellowship - Ripoti ya Matukio</td>
                <td style="text-align: right;">Imetengenezwa na CASFETA MIS | {{ now()->format('d/m/Y H:i:s') }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
