<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ripoti ya Mahudhurio ya Wiki - {{ $weekStart->format('d M Y') }} hadi {{ $weekEnd->format('d M Y') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            line-height: 1.3;
            margin: 0;
            padding: 15px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
        }
        .header h2 {
            margin: 3px 0;
            font-size: 12px;
            font-weight: normal;
        }
        .week-info {
            background: #f5f5f5;
            padding: 8px;
            margin-bottom: 15px;
            border-radius: 5px;
            text-align: center;
        }
        .attendance-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 9px;
        }
        .attendance-table th,
        .attendance-table td {
            border: 1px solid #ddd;
            padding: 4px;
            text-align: center;
            vertical-align: middle;
        }
        .attendance-table th {
            background: #333;
            color: white;
            font-weight: bold;
            font-size: 8px;
        }
        .attendance-table td.name-cell {
            text-align: left;
            font-weight: bold;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 120px;
        }
        .attendance-table tr:nth-child(even) {
            background: #f9f9f9;
        }
        .checkbox {
            width: 12px;
            height: 12px;
            border: 1px solid #333;
            display: inline-block;
            text-align: center;
            line-height: 12px;
            font-weight: bold;
            margin: 0 auto;
        }
        .checked {
            background: #333;
            color: white;
        }
        .checked::after {
            content: '✓';
            font-size: 8px;
        }
        .crossed {
            background: #fff;
            color: red;
        }
        .crossed::after {
            content: '✗';
            font-size: 8px;
        }
        .day-header {
            writing-mode: vertical-rl;
            text-orientation: mixed;
            height: 60px;
            font-weight: bold;
            font-size: 8px;
        }
        .summary {
            background: #e8f4f8;
            padding: 8px;
            margin: 15px 0;
            border-radius: 5px;
            border-left: 4px solid #007bff;
            font-size: 9px;
        }
        .summary strong {
            color: #007bff;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 8px;
            color: #666;
        }
        .total-row {
            background: #333 !important;
            color: white !important;
            font-weight: bold;
        }
        .total-row td {
            border: 1px solid #ddd;
        }
        .present-count {
            background: #d4edda;
            color: #155724;
            font-weight: bold;
            border-radius: 3px;
            padding: 2px 4px;
        }
        .absent-count {
            background: #f8d7da;
            color: #721c24;
            font-weight: bold;
            border-radius: 3px;
            padding: 2px 4px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>CASFETA FELLOWSHIP</h1>
        <h2>RIPORTI YA MAHUDHURIO YA WIKI</h2>
        <h2>{{ $weekStart->format('d M Y') }} - {{ $weekEnd->format('d M Y') }}</h2>
    </div>

    <div class="week-info">
        <strong>Kipindi cha Wiki: {{ $weekStart->format('d M Y') }} hadi {{ $weekEnd->format('d M Y') }}</strong>
    </div>

    @php
        // Get all members with their attendance for the week
        $members = \App\Models\Member::with(['attendanceRecords.attendance', 'jumuiya'])
            ->where('status', 'active')
            ->orderBy('first_name')
            ->get();
            
        // Get all days in the week
        $weekDays = [];
        $current = clone $weekStart;
        while ($current <= $weekEnd) {
            $weekDays[] = [
                'date' => clone $current,
                'day_name' => $current->format('D'),
                'date_formatted' => $current->format('d/m')
            ];
            $current->addDay();
        }
        
        // Calculate attendance summary
        $totalMembers = $members->count();
        $totalPresent = 0;
        $totalAbsent = 0;
        
        foreach ($members as $member) {
            foreach ($weekDays as $day) {
                $attendance = $member->attendanceRecords
                    ->where('status', 'present')
                    ->firstWhere('attendance.meeting_date', $day['date']->format('Y-m-d'));
                    
                if ($attendance) {
                    $totalPresent++;
                } else {
                    $totalAbsent++;
                }
            }
        }
    @endphp

    <div class="summary">
        <div><strong>Jumla ya Wanafunzi:</strong> {{ $totalMembers }}</div>
        <div><strong>Jumla ya Mahudhurio:</strong> <span class="present-count">{{ $totalPresent }}</span></div>
        <div><strong>Jumla ya Ukosefu:</strong> <span class="absent-count">{{ $totalAbsent }}</span></div>
        <div><strong>Kiwango cha Uhudhuru:</strong> {{ $totalPresent > 0 ? round(($totalPresent / ($totalPresent + $totalAbsent)) * 100, 1) : 0 }}%</div>
    </div>

    <table class="attendance-table">
        <thead>
            <tr>
                <th width="30">#</th>
                <th width="120" class="name-cell">Jina la Mwanafunzi</th>
                <th width="60">Seli</th>
                @foreach($weekDays as $day)
                <th width="25" class="day-header">{{ $day['day_name'] }}<br>{{ $day['date_formatted'] }}</th>
                @endforeach
                <th width="40">Hudhuria</th>
                <th width="40">Hajafika</th>
                <th width="40">%</th>
            </tr>
        </thead>
        <tbody>
            @foreach($members as $index => $member)
            @php
                $memberPresent = 0;
                $memberAbsent = 0;
            @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td class="name-cell">{{ $member->full_name }}</td>
                <td>{{ $member->jumuiya->name ?? '' }}</td>
                
                @foreach($weekDays as $day)
                @php
                    $attendance = $member->attendanceRecords
                        ->where('status', 'present')
                        ->firstWhere('attendance.meeting_date', $day['date']->format('Y-m-d'));
                        
                    if ($attendance) {
                        $memberPresent++;
                        $checkboxClass = 'checked';
                    } else {
                        $memberAbsent++;
                        $checkboxClass = 'crossed';
                    }
                @endphp
                <td>
                    <div class="checkbox {{ $checkboxClass }}"></div>
                </td>
                @endforeach
                
                <td><span class="present-count">{{ $memberPresent }}</span></td>
                <td><span class="absent-count">{{ $memberAbsent }}</span></td>
                <td>{{ ($memberPresent + $memberAbsent) > 0 ? round(($memberPresent / ($memberPresent + $memberAbsent)) * 100, 0) : 0 }}%</td>
            </tr>
            @endforeach
            
            <tr class="total-row">
                <td colspan="3"><strong>JUMLA</strong></td>
                @foreach($weekDays as $day)
                @php
                    $dayPresent = 0;
                    foreach ($members as $member) {
                        $attendance = $member->attendanceRecords
                            ->where('status', 'present')
                            ->firstWhere('attendance.meeting_date', $day['date']->format('Y-m-d'));
                        if ($attendance) $dayPresent++;
                    }
                @endphp
                <td><strong>{{ $dayPresent }}</strong></td>
                @endforeach
                <td><strong>{{ $totalPresent }}</strong></td>
                <td><strong>{{ $totalAbsent }}</strong></td>
                <td><strong>{{ $totalPresent > 0 ? round(($totalPresent / ($totalPresent + $totalAbsent)) * 100, 1) : 0 }}%</strong></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Ripoti hii imetengenezwa tarehe {{ now()->format('d M Y, H:i') }}</p>
        <p>CASFETA Fellowship Management System</p>
    </div>
</body>
</html>
