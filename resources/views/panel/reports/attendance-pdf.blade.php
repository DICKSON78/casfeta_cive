<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ripoti ya Mahudhurio kwa Seli</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #3B82F6;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #3B82F6;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .info-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .info-box strong {
            color: #3B82F6;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background: #3B82F6;
            color: white;
            padding: 12px 8px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
        }
        td {
            padding: 10px 8px;
            border-bottom: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-blue {
            background: #dbeafe;
            color: #1e40af;
        }
        .badge-green {
            background: #d1fae5;
            color: #065f46;
        }
        .badge-red {
            background: #fee2e2;
            color: #991b1b;
        }
        .badge-yellow {
            background: #fef3c7;
            color: #92400e;
        }
        .progress-bar {
            width: 60px;
            height: 8px;
            background: #e5e7eb;
            border-radius: 4px;
            overflow: hidden;
            display: inline-block;
            margin-right: 5px;
        }
        .progress-fill {
            height: 100%;
            background: #3B82F6;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #666;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Ripoti ya Mahudhurio kwa Seli</h1>
        <p><strong>CASFETA Student Fellowship - UDOM CIVE</strong></p>
        <p>Kipindi: {{ $period == 'week' ? 'Wiki Hii' : ($period == 'month' ? 'Mwezi Huu' : ($period == 'year' ? 'Mwaka Huu' : 'Custom')) }}</p>
        <p>Tarehe: {{ $dateRange['start']->format('d M Y') }} - {{ $dateRange['end']->format('d M Y') }}</p>
    </div>

    <div class="info-box">
        <strong>Maelezo:</strong> Ripoti hii inaonyesha mahudhurio ya wanafunzi kulingana na seli zao. 
        Inajumuisha idadi ya wanafunzi waliokwenda, wasiokwenda, waliodhuriwa, na kiwango cha mahudhurio kwa kila seli.
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center">#</th>
                <th>Seli</th>
                <th class="text-center">Wanafunzi</th>
                <th class="text-center">Wamehudhuria</th>
                <th class="text-center">Hawajahudhuria</th>
                <th class="text-center">Ruhusiwa</th>
                <th class="text-center">Kiwango cha Mahudhurio</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendanceBySeli as $index => $seli)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td><strong>{{ $seli->name }}</strong></td>
                <td class="text-center">
                    <span class="badge badge-blue">{{ $seli->total_members }}</span>
                </td>
                <td class="text-center">
                    <span class="badge badge-green">{{ $seli->total_present }}</span>
                </td>
                <td class="text-center">
                    <span class="badge badge-red">{{ $seli->total_absent }}</span>
                </td>
                <td class="text-center">
                    <span class="badge badge-yellow">{{ $seli->total_excused }}</span>
                </td>
                <td class="text-center">
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ $seli->attendance_rate }}%"></div>
                    </div>
                    <strong>{{ $seli->attendance_rate }}%</strong>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">
                    <em>Hakuna data ya mahudhurio kwa seli kwa kipindi hicho</em>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($attendanceBySeli->count() > 0)
    <div class="info-box">
        <strong>Muhtasari:</strong><br>
        Jumla ya Seli: {{ $attendanceBySeli->count() }}<br>
        Jumla ya Wanafunzi: {{ $attendanceBySeli->sum('total_members') }}<br>
        Jumla ya Mahudhurio: {{ $attendanceBySeli->sum('total_present') }}<br>
        Jumla ya Waliokosa: {{ $attendanceBySeli->sum('total_absent') }}<br>
        Jumla ya Waliodhuriwa: {{ $attendanceBySeli->sum('total_excused') }}<br>
        <strong>Kiwango cha Jumla: {{ round($attendanceBySeli->sum('total_present') / ($attendanceBySeli->sum('total_members') * max(1, \App\Models\Attendance::whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']])->count())) * 100, 1) }}%</strong>
    </div>
    @endif

    <div class="footer">
        <p>Ripoti hii ilitengenezwa tarehe {{ $generatedAt }} kwa kutumia CASFETA Management System</p>
        <p>&copy; {{ date('Y') }} CASFETA Student Fellowship - UDOM CIVE</p>
    </div>
</body>
</html>
