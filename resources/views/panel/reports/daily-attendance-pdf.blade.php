<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ripoti ya Mahudhurio - {{ $attendance->meeting_date->format('d M Y') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 14px;
            font-weight: normal;
        }
        .meeting-info {
            background: #f5f5f5;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .meeting-info div {
            margin: 5px 0;
        }
        .attendance-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .attendance-table th,
        .attendance-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .attendance-table th {
            background: #333;
            color: white;
            font-weight: bold;
        }
        .attendance-table tr:nth-child(even) {
            background: #f9f9f9;
        }
        .checkbox {
            width: 20px;
            height: 20px;
            border: 2px solid #333;
            display: inline-block;
            text-align: center;
            line-height: 20px;
            font-weight: bold;
            margin: 0 auto;
        }
        .checked {
            background: #333;
            color: white;
        }
        .checked::after {
            content: '✓';
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        .summary {
            background: #e8f4f8;
            padding: 10px;
            margin: 20px 0;
            border-radius: 5px;
            border-left: 4px solid #007bff;
        }
        .summary strong {
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>CASFETA FELLOWSHIP</h1>
        <h2>RIPORTI YA MAHUDHURIO</h2>
        <h2>{{ $attendance->meeting_date->format('d M Y') }}</h2>
    </div>

    <div class="meeting-info">
        <div><strong>Mkutano:</strong> {{ $attendance->title }}</div>
        <div><strong>Aina ya Mkutano:</strong> {{ \App\Http\Controllers\AttendanceController::getMeetingTypeName($attendance->meeting_type) }}</div>
        <div><strong>Tarehe:</strong> {{ $attendance->meeting_date->format('d M Y') }}</div>
        <div><strong>Imeandaliwa na:</strong> {{ $attendance->creator->name ?? 'System' }}</div>
        <div><strong>Imeandaliwa:</strong> {{ $attendance->created_at->format('d M Y, H:i') }}</div>
    </div>

    <div class="summary">
        <div><strong>Jumla ya Wanafunzi:</strong> {{ $attendance->records_count }}</div>
        <div><strong>Waliopo:</strong> {{ $attendance->records->where('status', 'present')->count() }}</div>
        <div><strong>Hawapo:</strong> {{ $attendance->records->where('status', 'absent')->count() }}</div>
        <div><strong>Ruhusiwa:</strong> {{ $attendance->records->where('status', 'excused')->count() }}</div>
    </div>

    <table class="attendance-table">
        <thead>
            <tr>
                <th width="40">#</th>
                <th width="80">Namba ya Kadi</th>
                <th width="200">Jina Kamili</th>
                <th width="100">Seli</th>
                <th width="80">Mwaka</th>
                <th width="60">Hudhuria</th>
                <th width="60">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendance->records->sortBy('member.first_name') as $index => $record)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $record->member->member_number ?? '' }}</td>
                <td>{{ $record->member->full_name ?? '' }}</td>
                <td>{{ $record->member->jumuiya->name ?? '' }}</td>
                <td>{{ $record->member->academic_year ?? '' }}</td>
                <td style="text-align: center;">
                    @if($record->status == 'present')
                        <div class="checkbox checked"></div>
                    @else
                        <div class="checkbox"></div>
                    @endif
                </td>
                <td>
                    @if($record->status == 'present')
                        <span style="color: green; font-weight: bold;">AMEHUDHURIA</span>
                    @elseif($record->status == 'absent')
                        <span style="color: red; font-weight: bold;">HAYAPO</span>
                    @else
                        <span style="color: orange; font-weight: bold;">RUHUSIWA</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Ripoti hii imetengenezwa tarehe {{ now()->format('d M Y, H:i') }}</p>
        <p>CASFETA Fellowship Management System</p>
    </div>
</body>
</html>
