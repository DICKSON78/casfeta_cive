<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CASFETA Fellowship - Ripoti Kamili</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.5;
        }
        .header {
            text-align: center;
            padding: 20px 0;
            border-bottom: 3px solid #FF9B51;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 24px;
            color: #FF9B51;
            margin-bottom: 5px;
        }
        .header p {
            color: #666;
            font-size: 11px;
        }
        .period {
            text-align: center;
            background: #FFF8F2;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        .section-title {
            background: #FF9B51;
            color: white;
            padding: 8px 15px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .stats-grid {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }
        .stats-row {
            display: table-row;
        }
        .stat-box {
            display: table-cell;
            width: 25%;
            text-align: center;
            padding: 10px;
            border: 1px solid #ddd;
            background: #f9f9f9;
        }
        .stat-box .value {
            font-size: 20px;
            font-weight: bold;
            color: #FF9B51;
        }
        .stat-box .label {
            font-size: 10px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        table th {
            background: #FF9B51;
            color: white;
            padding: 8px;
            text-align: left;
            font-size: 11px;
        }
        table td {
            padding: 6px 8px;
            border-bottom: 1px solid #ddd;
            font-size: 11px;
        }
        table tr:nth-child(even) {
            background: #f9f9f9;
        }
        .summary-box {
            background: #FFF8F2;
            border: 2px solid #FF9B51;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .summary-box h3 {
            color: #FF9B51;
            margin-bottom: 10px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px solid #FFD4A8;
        }
        .summary-row:last-child {
            border-bottom: none;
        }
        .footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            margin-top: 30px;
            font-size: 10px;
            color: #999;
        }
        .page-break {
            page-break-after: always;
        }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-primary {
            background: #FFE8D6;
            color: #B85C00;
        }
        .badge-green {
            background: #D1FAE5;
            color: #065F46;
        }
        .badge-blue {
            background: #DBEAFE;
            color: #1E40AF;
        }
        .two-column {
            display: table;
            width: 100%;
        }
        .two-column .column {
            display: table-cell;
            width: 50%;
            padding: 10px;
            vertical-align: top;
        }
        .progress-bar {
            background: #ddd;
            border-radius: 10px;
            height: 15px;
            margin-top: 5px;
        }
        .progress-fill {
            background: #10B981;
            height: 100%;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>{{ $settings->company_name ?? 'CASFETA Fellowship' }}</h1>
        <p>{{ $settings->address ?? 'UDOM CIVE' }}</p>
        @if($settings->phone)<p>Simu: {{ $settings->phone }}</p>@endif
        @if($settings->email)<p>Barua pepe: {{ $settings->email }}</p>@endif
    </div>

    <!-- Period -->
    <div class="period">
        <strong>RIPOTI KAMILI - {{ $dateRange['text'] }}</strong>
        <br>
        <small>Imetengenezwa: {{ now()->format('d M Y, H:i') }}</small>
    </div>

    <!-- Summary Section -->
    <div class="summary-box">
        <h3>MUHTASARI WA FELLOWSHIP</h3>
        <div class="stats-grid">
            <div class="stats-row">
                <div class="stat-box">
                    <div class="value">{{ number_format($totalMembers) }}</div>
                    <div class="label">Wanafunzi</div>
                </div>
                <div class="stat-box">
                    <div class="value">{{ number_format($totalSeli) }}</div>
                    <div class="label">Seli</div>
                </div>
                <div class="stat-box">
                    <div class="value">{{ number_format($totalSessions) }}</div>
                    <div class="label">Mikutano</div>
                </div>
                <div class="stat-box">
                    <div class="value">{{ number_format($totalEvents) }}</div>
                    <div class="label">Matukio</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Members Section -->
    <div class="section">
        <div class="section-title">
            <i class="fas fa-users"></i> WANAFUNZI
        </div>
        <div class="stats-grid">
            <div class="stats-row">
                <div class="stat-box">
                    <div class="value">{{ number_format($totalMembers) }}</div>
                    <div class="label">Jumla</div>
                </div>
                <div class="stat-box">
                    <div class="value">{{ number_format($activeMembers) }}</div>
                    <div class="label">Hai</div>
                </div>
                <div class="stat-box">
                    <div class="value">{{ number_format($maleMembers) }}</div>
                    <div class="label">Wanaume</div>
                </div>
                <div class="stat-box">
                    <div class="value">{{ number_format($femaleMembers) }}</div>
                    <div class="label">Wanawake</div>
                </div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Mwaka wa Masomo</th>
                    <th>Idadi ya Wanafunzi</th>
                    <th>Asilimia</th>
                </tr>
            </thead>
            <tbody>
                @foreach($membersByYear as $year)
                <tr>
                    <td>Mwaka {{ $year->year_of_study }}</td>
                    <td>{{ $year->count }}</td>
                    <td>{{ $totalMembers > 0 ? round(($year->count / $totalMembers) * 100, 1) : 0 }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Attendance Section -->
    <div class="section">
        <div class="section-title">
            MAHUDHURIO
        </div>
        <div class="stats-grid">
            <div class="stats-row">
                <div class="stat-box">
                    <div class="value">{{ number_format($totalSessions) }}</div>
                    <div class="label">Mikutano</div>
                </div>
                <div class="stat-box">
                    <div class="value">{{ $attendanceRate }}%</div>
                    <div class="label">Asilimia ya Mahudhurio</div>
                </div>
                <div class="stat-box">
                    <div class="value">{{ number_format($presentCount) }}</div>
                    <div class="label">Walihudhuria</div>
                </div>
                <div class="stat-box">
                    <div class="value">{{ $totalSessions > 0 ? round($presentCount / $totalSessions) : 0 }}</div>
                    <div class="label">Wastani kwa Mkutano</div>
                </div>
            </div>
        </div>
        <div style="margin-top: 10px;">
            <p><strong>Asilimia ya Mahudhurio:</strong> {{ $attendanceRate }}%</p>
            <div class="progress-bar">
                <div class="progress-fill" style="width: {{ $attendanceRate }}%"></div>
            </div>
        </div>
    </div>

    <!-- Contributions Section -->
    <div class="section">
        <div class="section-title">
            MICHANGO
        </div>
        <div class="stats-grid">
            <div class="stats-row">
                <div class="stat-box">
                    <div class="value">TZS {{ number_format($totalContributions) }}</div>
                    <div class="label">Jumla ya Michango</div>
                </div>
                <div class="stat-box">
                    <div class="value">{{ number_format($contributionCount) }}</div>
                    <div class="label">Idadi ya Michango</div>
                </div>
                <div class="stat-box">
                    <div class="value">TZS {{ $contributionCount > 0 ? number_format(round($totalContributions / $contributionCount)) : 0 }}</div>
                    <div class="label">Wastani wa Mchango</div>
                </div>
                <div class="stat-box">
                    <div class="value">TZS {{ $activeMembers > 0 ? number_format(round($totalContributions / $activeMembers)) : 0 }}</div>
                    <div class="label">Wastani kwa Mwanafunzi</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Events Section -->
    <div class="section">
        <div class="section-title">
            MATUKIO
        </div>
        <div class="stats-grid">
            <div class="stats-row">
                <div class="stat-box">
                    <div class="value">{{ number_format($totalEvents) }}</div>
                    <div class="label">Matukio Yote</div>
                </div>
                <div class="stat-box">
                    <div class="value">{{ number_format($totalSessions) }}</div>
                    <div class="label">Mikutano</div>
                </div>
                <div class="stat-box">
                    <div class="value">{{ number_format($totalSeli) }}</div>
                    <div class="label">Seli</div>
                </div>
                <div class="stat-box">
                    <div class="value">{{ $totalEvents > 0 && $totalMembers > 0 ? round($totalEvents / ($totalMembers / 10), 1) : 0 }}</div>
                    <div class="label">Matukio kwa Wanafunzi 10</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p><strong>CASFETA Fellowship - {{ $settings->company_name ?? 'CASFETA' }}</strong></p>
        <p>Ripoti hii imetengenezwa na Mfumo wa CASFETA</p>
        <p>{{ now()->format('d M Y, H:i:s') }}</p>
    </div>
</body>
</html>
