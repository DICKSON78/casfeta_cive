<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\AttendanceRecord;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class AttendanceSeeder extends Seeder
{
    /**
     * CASFETA Student Fellowship Attendance Records
     */
    public function run(): void
    {
        $year = date('Y');
        $members = Member::where('member_number', 'like', 'CASFETA-' . $year . '-%')->get();
        $admin = User::where('email', 'CASFETA-' . $year . '-0001@casfeta.org')->first();

        if ($members->isEmpty()) {
            $this->command->warn('No members found! Please run MemberSeeder first.');
            return;
        }

        $eventTypes = [
            'Ibada ya Jumapili' => 'weekly',
            'Maombi ya Seli' => 'weekly',
            'Bible Study' => 'weekly',
            'Fellowship Night' => 'monthly',
            'Uinjilisti' => 'monthly',
        ];

        // Create attendance sessions for the past 3 months
        $attendanceSessions = [];
        $startDate = Carbon::now()->subMonths(3);
        $endDate = Carbon::now();

        $currentDate = $startDate->copy();
        while ($currentDate <= $endDate) {
            // Sunday service every week
            if ($currentDate->isSunday()) {
                $attendanceSessions[] = [
                    'title' => 'Ibada ya Jumapili - ' . $currentDate->format('d M Y'),
                    'meeting_type' => 'sunday_service',
                    'meeting_date' => $currentDate->format('Y-m-d'),
                    'description' => 'Ibada ya kawaida ya Jumapili - UDSM Main Campus - LT1',
                    'created_by' => $admin?->id,
                    'created_at' => $currentDate->copy(),
                    'updated_at' => $currentDate->copy(),
                ];
            }

            // Wednesday Bible Study
            if ($currentDate->isWednesday()) {
                $attendanceSessions[] = [
                    'title' => 'Bible Study - ' . $currentDate->format('d M Y'),
                    'meeting_type' => 'midweek',
                    'meeting_date' => $currentDate->format('Y-m-d'),
                    'description' => 'Bible Study - UDSM Nkrumah Hall',
                    'created_by' => $admin?->id,
                    'created_at' => $currentDate->copy(),
                    'updated_at' => $currentDate->copy(),
                ];
            }

            // First Saturday - Fellowship Night
            if ($currentDate->isSaturday() && $currentDate->day <= 7) {
                $attendanceSessions[] = [
                    'title' => 'Fellowship Night - ' . $currentDate->format('M Y'),
                    'meeting_type' => 'special',
                    'meeting_date' => $currentDate->format('Y-m-d'),
                    'description' => 'Fellowship Night - UDSM Dining Hall - Mwezi: ' . $currentDate->format('F'),
                    'created_by' => $admin?->id,
                    'created_at' => $currentDate->copy(),
                    'updated_at' => $currentDate->copy(),
                ];
            }

            $currentDate->addDay();
        }

        // Insert attendance sessions
        foreach ($attendanceSessions as $session) {
            $attendance = Attendance::create($session);

            // Add attendance records for each session
            foreach ($members as $member) {
                // Random attendance (80% present, 15% absent, 5% excused)
                $rand = rand(1, 100);
                if ($rand <= 80) {
                    $status = 'present';
                } elseif ($rand <= 95) {
                    $status = 'absent';
                } else {
                    $status = 'excused';
                }

                AttendanceRecord::create([
                    'attendance_id' => $attendance->id,
                    'member_id' => $member->id,
                    'status' => $status,
                ]);
            }
        }

        $this->command->info('CASFETA Attendance seeded successfully! Sessions: ' . count($attendanceSessions));
    }
}
