<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weekly Attendance Sheet - CASFETA</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 8mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9pt;
            line-height: 1.2;
            color: #000;
            background: #fff;
        }

        .container {
            width: 100%;
            max-width: 297mm;
            margin: 0 auto;
        }

        /* Header */
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 15px;
            background: linear-gradient(135deg, #4a7c59 0%, #6b9b7a 100%);
            color: white;
            margin-bottom: 10px;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo {
            width: 50px;
            height: 50px;
            background: white;
            border-radius: 50%;
            padding: 3px;
        }

        .header-text h1 {
            font-size: 11pt;
            font-weight: bold;
            margin-bottom: 2px;
        }

        .header-text p {
            font-size: 9pt;
            opacity: 0.9;
        }

        .header-right {
            text-align: right;
        }

        .header-right h2 {
            font-size: 12pt;
            font-weight: bold;
        }

        .header-right p {
            font-size: 9pt;
        }

        /* Seli Section */
        .seli-section {
            margin-bottom: 8px;
            break-inside: avoid;
        }

        .seli-header {
            background: #4a7c59;
            color: white;
            padding: 4px 10px;
            font-weight: bold;
            font-size: 9pt;
        }

        /* Table */
        .attendance-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8pt;
        }

        .attendance-table th {
            background: #8fbc8f;
            color: #1a3a1a;
            padding: 5px 3px;
            text-align: center;
            font-weight: bold;
            border: 1px solid #4a7c59;
            font-size: 8pt;
        }

        .attendance-table th.name-col {
            text-align: left;
            padding-left: 8px;
            width: 200px;
        }

        .attendance-table th.num-col {
            width: 30px;
        }

        .attendance-table th.day-col {
            width: 60px;
        }

        .attendance-table td {
            padding: 4px 3px;
            border: 1px solid #a8d5a8;
            text-align: center;
            vertical-align: middle;
        }

        .attendance-table td.name-col {
            text-align: left;
            padding-left: 8px;
            font-size: 8pt;
        }

        .attendance-table td.num-col {
            font-weight: bold;
            color: #4a7c59;
        }

        .attendance-table tbody tr:nth-child(odd) {
            background-color: #e8f5e9;
        }

        .attendance-table tbody tr:nth-child(even) {
            background-color: #c8e6c9;
        }

        .attendance-table tbody tr:hover {
            background-color: #a5d6a7;
        }

        /* Checkmark cell */
        .check-cell {
            width: 60px;
            height: 22px;
            font-size: 14pt;
            color: #2e7d32;
        }

        .check-cell.present::before {
            content: "✓";
            font-weight: bold;
        }

        /* Print styles */
        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .no-print {
                display: none !important;
            }

            .seli-section {
                break-inside: avoid;
            }
        }

        /* Print button */
        .print-btn {
            position: fixed;
            top: 10px;
            right: 10px;
            padding: 10px 20px;
            background: #4a7c59;
            color: #fff;
            border: none;
            cursor: pointer;
            font-size: 14px;
            border-radius: 5px;
            z-index: 1000;
        }

        .print-btn:hover {
            background: #3d6b4a;
        }

        /* Footer */
        .footer {
            margin-top: 10px;
            padding: 5px;
            text-align: center;
            font-size: 8pt;
            color: #666;
            border-top: 1px solid #4a7c59;
        }
    </style>
</head>
<body>
    <button class="print-btn no-print" onclick="window.print()">
        🖨️ Chapisha / Print
    </button>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-left">
                <img src="{{ asset('images/casfeta.png') }}" alt="CASFETA" class="logo" onerror="this.style.display='none'">
                <div class="header-text">
                    <h1>CASFETA</h1>
                    <p>CASFETA CIVE MEMBERS {{ $year ?? date('Y') }}/{{ ($year ?? date('Y')) + 1 }}</p>
                </div>
            </div>
            <div class="header-right">
                <h2>SEMESTER {{ $semester ?? 'I' }} WEEK {{ $week ?? now()->weekOfYear }}</h2>
                <p>{{ isset($startDate) ? $startDate->format('d/m/Y') : now()->startOfWeek()->format('d/m/Y') }} - {{ isset($endDate) ? $endDate->format('d/m/Y') : now()->endOfWeek()->format('d/m/Y') }}</p>
            </div>
        </div>

        <!-- Members by Seli -->
        @foreach($membersBySeli as $seli)
        @if($seli->members->count() > 0)
        <div class="seli-section">
            <div class="seli-header">SELI NO {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} - {{ strtoupper($seli->name) }}</div>
            <table class="attendance-table">
                <thead>
                    <tr>
                        <th class="num-col">N/S</th>
                        <th class="name-col">NAME</th>
                        <th class="day-col">Monday</th>
                        <th class="day-col">Tuesday</th>
                        <th class="day-col">Wednesday</th>
                        <th class="day-col">Thursday</th>
                        <th class="day-col">Friday</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($seli->members->sortBy('first_name') as $member)
                    <tr>
                        <td class="num-col">{{ $loop->iteration }}</td>
                        <td class="name-col">{{ strtoupper($member->full_name) }}</td>
                        @php
                            $memberAttendance = $weeklyAttendance[$member->id] ?? [];
                        @endphp
                        <td class="check-cell {{ ($memberAttendance['monday'] ?? false) ? 'present' : '' }}"></td>
                        <td class="check-cell {{ ($memberAttendance['tuesday'] ?? false) ? 'present' : '' }}"></td>
                        <td class="check-cell {{ ($memberAttendance['wednesday'] ?? false) ? 'present' : '' }}"></td>
                        <td class="check-cell {{ ($memberAttendance['thursday'] ?? false) ? 'present' : '' }}"></td>
                        <td class="check-cell {{ ($memberAttendance['friday'] ?? false) ? 'present' : '' }}"></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
        @endforeach

        <div class="footer">
            CASFETA - Christ's Ambassadors Students Fellowship Tanzania | Generated: {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>
</body>
</html>
