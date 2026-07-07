<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Attendance;
use App\Models\AttendanceRecord;
use App\Models\Contribution;
use App\Models\Event;
use App\Models\Jumuiya;
use App\Models\Setting;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Get settings for reports
     */
    private function getSettings()
    {
        $settings = (object) [
            'company_name' => 'CASFETA Fellowship',
            'address' => 'UDOM CIVE',
            'phone' => null,
            'email' => null,
        ];

        try {
            $settings->company_name = Setting::get('company_name') ?? 'CASFETA Fellowship';
            $settings->address = Setting::get('address');
            $settings->phone = Setting::get('phone');
            $settings->email = Setting::get('email');
        } catch (\Exception $e) {
            // ignore
        }

        return $settings;
    }

    /**
     * Get date range based on period type
     */
    private function getDateRange($period, $startDate = null, $endDate = null)
    {
        switch ($period) {
            case 'week':
                return [
                    'start' => Carbon::now()->startOfWeek(),
                    'end' => Carbon::now()->endOfWeek(),
                    'text' => 'Wiki Hii (' . Carbon::now()->startOfWeek()->format('d/m/Y') . ' - ' . Carbon::now()->endOfWeek()->format('d/m/Y') . ')'
                ];
            case 'month':
                return [
                    'start' => Carbon::now()->startOfMonth(),
                    'end' => Carbon::now()->endOfMonth(),
                    'text' => 'Mwezi Huu (' . Carbon::now()->format('F Y') . ')'
                ];
            case 'year':
                return [
                    'start' => Carbon::now()->startOfYear(),
                    'end' => Carbon::now()->endOfYear(),
                    'text' => 'Mwaka Huu (' . Carbon::now()->format('Y') . ')'
                ];
            case 'custom':
                $start = $startDate ? Carbon::parse($startDate)->startOfDay() : Carbon::now()->startOfMonth();
                $end = $endDate ? Carbon::parse($endDate)->endOfDay() : Carbon::now()->endOfDay();
                return [
                    'start' => $start,
                    'end' => $end,
                    'text' => 'Kipindi Maalum (' . $start->format('d/m/Y') . ' - ' . $end->format('d/m/Y') . ')'
                ];
            default:
                return [
                    'start' => Carbon::now()->startOfMonth(),
                    'end' => Carbon::now()->endOfDay(),
                    'text' => 'Mwezi Huu'
                ];
        }
    }

    /**
     * Display reports index page
     */
    public function index()
    {
        // Get members statistics for the tab
        $period = 'year';
        $dateRange = $this->getDateRange($period);

        // Get members statistics
        $totalMembers = Member::count();
        $activeMembers = Member::where('is_active', true)->count();
        $maleMembers = Member::where('gender', 'Mme')->count();
        $femaleMembers = Member::where('gender', 'Mke')->count();

        // Members by year of study
        $membersByYear = Member::select('year_of_study', DB::raw('count(*) as count'))
            ->whereNotNull('year_of_study')
            ->groupBy('year_of_study')
            ->orderBy('year_of_study')
            ->get();

        // Members by course/program
        $membersByCourse = Member::select('course_program', DB::raw('count(*) as count'))
            ->whereNotNull('course_program')
            ->groupBy('course_program')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        // Members by Seli
        $membersBySeli = Jumuiya::withCount('members')
            ->orderByDesc('members_count')
            ->get();

        // New members in period
        $newMembers = Member::whereBetween('created_at', [$dateRange['start'], $dateRange['end']])->count();

        // Monthly registration trend
        $registrationTrend = Member::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('YEAR(created_at) as year'),
            DB::raw('count(*) as count')
        )
            ->where('created_at', '>=', Carbon::now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // Get attendance statistics
        $totalSessions = Attendance::whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']])->count();
        $attendanceRecords = AttendanceRecord::whereHas('attendance', function($query) use ($dateRange) {
            $query->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
        })->get();
        
        $presentCount = $attendanceRecords->where('status', 'present')->count();
        $absentCount = $attendanceRecords->where('status', 'absent')->count();
        $excusedCount = $attendanceRecords->where('status', 'excused')->count();
        $attendanceRate = $attendanceRecords->count() > 0 ? 
            round(($presentCount / $attendanceRecords->count()) * 100, 1) : 0;

        $attendanceBySession = Attendance::with(['records.member'])
            ->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']])
            ->orderBy('meeting_date', 'desc')
            ->get();

        // Attendance by type (like attendance controller)
        $attendanceByType = Attendance::select('meeting_type', DB::raw('count(*) as sessions'))
            ->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']])
            ->groupBy('meeting_type')
            ->get();

        // Weekly attendance trend (like attendance controller)
        $attendanceTrend = Attendance::select(
            DB::raw('WEEK(meeting_date) as week'),
            DB::raw('YEAR(meeting_date) as year'),
            DB::raw('count(*) as sessions')
        )
            ->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']])
            ->groupBy('year', 'week')
            ->orderBy('year')
            ->orderBy('week')
            ->get();

        // Top attendees (like attendance controller)
        $topAttendees = Member::withCount(['attendanceRecords as present_count' => function($q) use ($dateRange) {
            $q->where('status', 'present')
              ->whereHas('attendance', function($sq) use ($dateRange) {
                  $sq->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
              });
        }])
            ->whereHas('attendanceRecords', function($q) use ($dateRange) {
                $q->whereHas('attendance', function($sq) use ($dateRange) {
                    $sq->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
                });
            })
            ->orderBy('present_count', 'desc')
            ->limit(10)
            ->get();

        // Attendance by Seli (Grouped by small groups)
        $attendanceBySeli = Jumuiya::with(['members' => function($query) use ($dateRange) {
            $query->withCount(['attendanceRecords as present_count' => function($q) use ($dateRange) {
                $q->where('status', 'present')
                  ->whereHas('attendance', function($sq) use ($dateRange) {
                      $sq->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
                  });
            }])
            ->withCount(['attendanceRecords as absent_count' => function($q) use ($dateRange) {
                $q->where('status', 'absent')
                  ->whereHas('attendance', function($sq) use ($dateRange) {
                      $sq->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
                  });
            }])
            ->withCount(['attendanceRecords as excused_count' => function($q) use ($dateRange) {
                $q->where('status', 'excused')
                  ->whereHas('attendance', function($sq) use ($dateRange) {
                      $sq->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
                  });
            }])
            ->whereHas('attendanceRecords', function($q) use ($dateRange) {
                $q->whereHas('attendance', function($sq) use ($dateRange) {
                    $sq->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
                });
            });
        }])
        ->whereHas('members.attendanceRecords', function($q) use ($dateRange) {
            $q->whereHas('attendance', function($sq) use ($dateRange) {
                $sq->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
            });
        })
        ->get()
        ->map(function($jumuiya) {
            $totalSessions = Attendance::whereBetween('meeting_date', [request('start_date', now()->subMonths(3)), request('end_date', now())])->count();
            $jumuiya->total_members = $jumuiya->members->count();
            $jumuiya->total_present = $jumuiya->members->sum('present_count');
            $jumuiya->total_absent = $jumuiya->members->sum('absent_count');
            $jumuiya->total_excused = $jumuiya->members->sum('excused_count');
            $jumuiya->attendance_rate = $totalSessions > 0 ? round(($jumuiya->total_present / ($jumuiya->total_members * $totalSessions)) * 100, 1) : 0;
            return $jumuiya;
        });

        // Get contributions statistics
        $totalContributions = Contribution::whereBetween('contribution_date', [$dateRange['start'], $dateRange['end']])
            ->sum('amount');
        $contributionCount = Contribution::whereBetween('contribution_date', [$dateRange['start'], $dateRange['end']])
            ->count();
        
        $averageContribution = $contributionCount > 0 ? round($totalContributions / $contributionCount) : 0;
        
        // Contributors count (like contributions controller)
        $uniqueContributors = Contribution::whereBetween('contribution_date', [$dateRange['start'], $dateRange['end']])
            ->distinct('member_id')
            ->count('member_id');
        
        // Monthly contribution trend (like contributions controller)
        $contributionTrend = Contribution::select(
            DB::raw('MONTH(contribution_date) as month'),
            DB::raw('YEAR(contribution_date) as year'),
            DB::raw('SUM(amount) as total'),
            DB::raw('COUNT(*) as count')
        )
            ->where('contribution_date', '>=', Carbon::now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();
        
        // Contributions by month for chart (like contributions controller)
        $contributionsByMonth = Contribution::select(
                DB::raw('DATE_FORMAT(contribution_date, "%Y-%m") as month'),
                DB::raw('SUM(amount) as total'),
                DB::raw('COUNT(*) as count')
            )
            ->whereBetween('contribution_date', [$dateRange['start'], $dateRange['end']])
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        // Contributions by type (like contributions controller)
        $contributionsByType = Contribution::select('description', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as count'))
            ->whereBetween('contribution_date', [$dateRange['start'], $dateRange['end']])
            ->groupBy('description')
            ->orderByDesc('total')
            ->limit(10)
            ->get();
        
        // Top contributors (like contributions controller)
        $topContributors = Member::withSum(['contributions as total_contribution' => function($q) use ($dateRange) {
            $q->whereBetween('contribution_date', [$dateRange['start'], $dateRange['end']]);
        }], 'amount')
            ->having('total_contribution', '>', 0)
            ->orderByDesc('total_contribution')
            ->limit(10)
            ->get();
        
        // Recent contributions (like contributions controller)
        $recentContributions = Contribution::with('member')
            ->whereBetween('contribution_date', [$dateRange['start'], $dateRange['end']])
            ->orderBy('contribution_date', 'desc')
            ->limit(10)
            ->get();

        // Get events statistics (like events controller)
        $totalEvents = Event::whereBetween('event_date', [$dateRange['start'], $dateRange['end']])->count();
        $upcomingEvents = Event::where('event_date', '>', Carbon::now())
            ->whereBetween('event_date', [$dateRange['start'], $dateRange['end']])
            ->orderBy('event_date')
            ->take(5)
            ->get();
        $pastEvents = Event::where('event_date', '<', Carbon::now())
            ->whereBetween('event_date', [$dateRange['start'], $dateRange['end']])
            ->orderBy('event_date', 'desc')
            ->take(10)
            ->get();
        
        // Events by type (like events controller)
        $eventsByType = Event::select('event_type', DB::raw('COUNT(*) as count'))
            ->whereBetween('event_date', [$dateRange['start'], $dateRange['end']])
            ->groupBy('event_type')
            ->orderByDesc('count')
            ->get();
        
        // Monthly events trend (like events controller)
        $eventsTrend = Event::select(
            DB::raw('MONTH(event_date) as month'),
            DB::raw('YEAR(event_date) as year'),
            DB::raw('count(*) as count')
        )
            ->where('event_date', '>=', Carbon::now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();
        
        // Recent events list (like events controller)
        $recentEvents = Event::whereBetween('event_date', [$dateRange['start'], $dateRange['end']])
            ->orderByDesc('event_date')
            ->limit(20)
            ->get();

        return view('panel.reports.index', compact(
            'totalMembers',
            'activeMembers',
            'maleMembers',
            'femaleMembers',
            'membersByYear',
            'membersByCourse',
            'membersBySeli',
            'newMembers',
            'registrationTrend',
            'dateRange',
            'period',
            'totalSessions',
            'presentCount',
            'absentCount',
            'excusedCount',
            'attendanceRate',
            'attendanceBySession',
            'attendanceByType',
            'attendanceTrend',
            'attendanceBySeli',
            'topAttendees',
            'totalContributions',
            'contributionCount',
            'averageContribution',
            'uniqueContributors',
            'contributionTrend',
            'contributionsByMonth',
            'contributionsByType',
            'topContributors',
            'recentContributions',
            'totalEvents',
            'upcomingEvents',
            'pastEvents',
            'eventsByType',
            'eventsTrend',
            'recentEvents'
        ));
    }

    /**
     * Members report
     */
    public function members(Request $request)
    {
        $period = $request->get('period', 'year');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $dateRange = $this->getDateRange($period, $startDate, $endDate);

        // Get members statistics
        $totalMembers = Member::count();
        $activeMembers = Member::where('is_active', true)->count();
        $maleMembers = Member::where('gender', 'Mme')->count();
        $femaleMembers = Member::where('gender', 'Mke')->count();

        // Members by year of study
        $membersByYear = Member::select('year_of_study', DB::raw('count(*) as count'))
            ->whereNotNull('year_of_study')
            ->groupBy('year_of_study')
            ->orderBy('year_of_study')
            ->get();

        // Members by course/program
        $membersByCourse = Member::select('course_program', DB::raw('count(*) as count'))
            ->whereNotNull('course_program')
            ->groupBy('course_program')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        // Members by Seli
        $membersBySeli = Jumuiya::withCount('members')
            ->orderByDesc('members_count')
            ->get();

        // New members in period
        $newMembers = Member::whereBetween('created_at', [$dateRange['start'], $dateRange['end']])->count();

        // Monthly registration trend
        $registrationTrend = Member::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('YEAR(created_at) as year'),
            DB::raw('count(*) as count')
        )
            ->where('created_at', '>=', Carbon::now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        return view('panel.reports.members', compact(
            'totalMembers',
            'activeMembers',
            'maleMembers',
            'femaleMembers',
            'membersByYear',
            'membersByCourse',
            'membersBySeli',
            'newMembers',
            'registrationTrend',
            'dateRange',
            'period'
        ));
    }

    /**
     * Attendance report
     */
    public function attendance(Request $request)
    {
        $period = $request->get('period', 'month');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $dateRange = $this->getDateRange($period, $startDate, $endDate);

        // Get attendance sessions in period
        $attendanceSessions = Attendance::whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']])
            ->orderByDesc('meeting_date')
            ->get();

        $totalSessions = $attendanceSessions->count();

        // Get attendance records statistics
        $presentCount = AttendanceRecord::whereHas('attendance', function($q) use ($dateRange) {
            $q->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
        })->where('status', 'present')->count();

        $absentCount = AttendanceRecord::whereHas('attendance', function($q) use ($dateRange) {
            $q->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
        })->where('status', 'absent')->count();

        $excusedCount = AttendanceRecord::whereHas('attendance', function($q) use ($dateRange) {
            $q->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
        })->where('status', 'excused')->count();

        $totalRecords = $presentCount + $absentCount + $excusedCount;
        $attendanceRate = $totalRecords > 0 ? round(($presentCount / $totalRecords) * 100, 1) : 0;

        // Attendance by meeting type
        $attendanceByType = Attendance::select('meeting_type', DB::raw('count(*) as sessions'))
            ->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']])
            ->groupBy('meeting_type')
            ->get();

        // Weekly attendance trend
        $attendanceTrend = Attendance::select(
            DB::raw('WEEK(meeting_date) as week'),
            DB::raw('YEAR(meeting_date) as year'),
            DB::raw('count(*) as sessions')
        )
            ->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']])
            ->groupBy('year', 'week')
            ->orderBy('year')
            ->orderBy('week')
            ->get();

        // Per-session attendance data for line chart
        $sessionTrend = Attendance::withCount([
                'records as present' => function($q) { $q->where('status', 'present'); },
                'records as absent' => function($q) { $q->where('status', 'absent'); },
                'records as excused' => function($q) { $q->where('status', 'excused'); },
            ])
            ->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']])
            ->orderBy('meeting_date')
            ->get()
            ->map(function($a) {
                return [
                    'date' => $a->meeting_date->format('d/m'),
                    'label' => $a->meeting_type_short_label . ' ' . $a->meeting_date->format('d/m'),
                    'present' => $a->present,
                    'absent' => $a->absent,
                    'excused' => $a->excused,
                ];
            });

        // Top attendees
        $topAttendees = Member::withCount(['attendanceRecords as present_count' => function($q) use ($dateRange) {
            $q->where('status', 'present')
              ->whereHas('attendance', function($sq) use ($dateRange) {
                  $sq->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
              });
        }])
            ->orderByDesc('present_count')
            ->limit(10)
            ->get();

        // Attendance by Seli
        $attendanceBySeli = Jumuiya::with(['members' => function($query) use ($dateRange) {
            $query->withCount(['attendanceRecords as present_count' => function($q) use ($dateRange) {
                $q->where('status', 'present')
                  ->whereHas('attendance', function($sq) use ($dateRange) {
                      $sq->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
                  });
            }])
            ->withCount(['attendanceRecords as absent_count' => function($q) use ($dateRange) {
                $q->where('status', 'absent')
                  ->whereHas('attendance', function($sq) use ($dateRange) {
                      $sq->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
                  });
            }])
            ->withCount(['attendanceRecords as excused_count' => function($q) use ($dateRange) {
                $q->where('status', 'excused')
                  ->whereHas('attendance', function($sq) use ($dateRange) {
                      $sq->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
                  });
            }]);
        }])
        ->withCount('members')
        ->get()
        ->map(function($jumuiya) use ($totalSessions) {
            $jumuiya->total_present = $jumuiya->members->sum('present_count');
            $jumuiya->total_absent = $jumuiya->members->sum('absent_count');
            $jumuiya->total_excused = $jumuiya->members->sum('excused_count');
            $jumuiya->attendance_rate = ($totalSessions > 0 && $jumuiya->members_count > 0)
                ? round(($jumuiya->total_present / ($jumuiya->members_count * $totalSessions)) * 100, 1)
                : 0;
            return $jumuiya;
        });

        return view('panel.reports.attendance', compact(
            'totalSessions',
            'presentCount',
            'absentCount',
            'excusedCount',
            'attendanceRate',
            'attendanceByType',
            'attendanceTrend',
            'sessionTrend',
            'attendanceBySeli',
            'topAttendees',
            'attendanceSessions',
            'dateRange',
            'period'
        ));
    }

    /**
     * Generate Attendance PDF Report
     */
    public function attendancePDF(Request $request)
    {
        $period = $request->get('period', 'month');
        $dateRange = $this->getDateRange($period);

        // Get attendance data by seli
        $attendanceBySeli = Jumuiya::with(['members' => function($query) use ($dateRange) {
            $query->withCount(['attendanceRecords as present_count' => function($q) use ($dateRange) {
                $q->where('status', 'present')
                  ->whereHas('attendance', function($sq) use ($dateRange) {
                      $sq->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
                  });
            }])
            ->withCount(['attendanceRecords as absent_count' => function($q) use ($dateRange) {
                $q->where('status', 'absent')
                  ->whereHas('attendance', function($sq) use ($dateRange) {
                      $sq->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
                  });
            }])
            ->withCount(['attendanceRecords as excused_count' => function($q) use ($dateRange) {
                $q->where('status', 'excused')
                  ->whereHas('attendance', function($sq) use ($dateRange) {
                      $sq->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
                  });
            }])
            ->whereHas('attendanceRecords', function($q) use ($dateRange) {
                $q->whereHas('attendance', function($sq) use ($dateRange) {
                    $sq->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
                });
            });
        }])
        ->whereHas('members.attendanceRecords', function($q) use ($dateRange) {
            $q->whereHas('attendance', function($sq) use ($dateRange) {
                $sq->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
            });
        })
        ->get()
        ->map(function($jumuiya) use ($dateRange) {
            $totalSessions = Attendance::whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']])->count();
            $jumuiya->total_members = $jumuiya->members->count();
            $jumuiya->total_present = $jumuiya->members->sum('present_count');
            $jumuiya->total_absent = $jumuiya->members->sum('absent_count');
            $jumuiya->total_excused = $jumuiya->members->sum('excused_count');
            $jumuiya->attendance_rate = $totalSessions > 0 ? round(($jumuiya->total_present / ($jumuiya->total_members * $totalSessions)) * 100, 1) : 0;
            return $jumuiya;
        });

        // Generate PDF
        $pdf = Pdf::loadView('panel.reports.attendance-pdf', [
            'attendanceBySeli' => $attendanceBySeli,
            'period' => $period,
            'dateRange' => $dateRange,
            'generatedAt' => now()->format('d M Y, H:i')
        ]);

        $filename = 'attendance-report-' . $period . '-' . now()->format('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }

    /**
     * Generate Daily Attendance PDF
     */
    public function dailyAttendancePDF(Request $request)
    {
        $date = $request->get('date', now()->format('Y-m-d'));
        $meetingType = $request->get('meeting_type');

        // Get attendance for the specific date
        $query = Attendance::with(['records.member', 'creator'])
            ->whereDate('meeting_date', $date);
            
        if ($meetingType) {
            $query->where('meeting_type', $meetingType);
        }
        
        $attendance = $query->first();
        
        if (!$attendance) {
            return redirect()->back()->with('error', 'Hakuna mahudhurio kwa tarehe uliyochagua.');
        }

        // Get attendance by seli for this meeting
        $attendanceBySeli = \App\Models\Jumuiya::with(['members' => function($query) use ($date) {
            $query->withCount(['attendanceRecords as present_count' => function($q) use ($date) {
                $q->where('status', 'present')
                  ->whereHas('attendance', function($sq) use ($date) {
                      $sq->whereDate('meeting_date', $date);
                  });
            }])
            ->withCount(['attendanceRecords as absent_count' => function($q) use ($date) {
                $q->where('status', 'absent')
                  ->whereHas('attendance', function($sq) use ($date) {
                      $sq->whereDate('meeting_date', $date);
                  });
            }])
            ->withCount(['attendanceRecords as excused_count' => function($q) use ($date) {
                $q->where('status', 'excused')
                  ->whereHas('attendance', function($sq) use ($date) {
                      $sq->whereDate('meeting_date', $date);
                  });
            }])
            ->whereHas('attendanceRecords', function($q) use ($date) {
                $q->whereHas('attendance', function($sq) use ($date) {
                    $sq->whereDate('meeting_date', $date);
                });
            });
        }])
        ->whereHas('members.attendanceRecords', function($q) use ($date) {
            $q->whereHas('attendance', function($sq) use ($date) {
                $sq->whereDate('meeting_date', $date);
            });
        })
        ->get()
        ->map(function($jumuiya) use ($date) {
            $totalSessions = Attendance::whereDate('meeting_date', $date)->count();
            $jumuiya->total_members = $jumuiya->members->count();
            $jumuiya->total_present = $jumuiya->members->sum('present_count');
            $jumuiya->total_absent = $jumuiya->members->sum('absent_count');
            $jumuiya->total_excused = $jumuiya->members->sum('excused_count');
            $jumuiya->attendance_rate = $totalSessions > 0 ? round(($jumuiya->total_present / ($jumuiya->total_members * $totalSessions)) * 100, 1) : 0;
            return $jumuiya;
        });

        $pdf = PDF::loadView('panel.reports.daily-attendance-pdf', compact('attendance', 'attendanceBySeli'));
        
        $filename = 'daily-attendance-' . $date . '.pdf';
        
        return $pdf->download($filename);
    }

    /**
     * Generate Weekly Attendance PDF
     */
    public function weeklyAttendancePDF(Request $request)
    {
        $weekStart = $request->get('week_start') 
            ? \Carbon\Carbon::parse($request->get('week_start'))->startOfWeek() 
            : now()->startOfWeek();
        $weekEnd = clone $weekStart;
        $weekEnd->endOfWeek();

        $pdf = PDF::loadView('panel.reports.weekly-attendance-pdf', compact('weekStart', 'weekEnd'));
        
        $filename = 'weekly-attendance-' . $weekStart->format('Y-m-d') . '-to-' . $weekEnd->format('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }

    /**
     * Contributions report
     */
    public function contributions(Request $request)
    {
        $period = $request->get('period', 'month');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $dateRange = $this->getDateRange($period, $startDate, $endDate);

        // Total contributions in period
        $totalContributions = Contribution::whereBetween('contribution_date', [$dateRange['start'], $dateRange['end']])
            ->sum('amount');

        $contributionCount = Contribution::whereBetween('contribution_date', [$dateRange['start'], $dateRange['end']])
            ->count();

        $averageContribution = $contributionCount > 0 ? round($totalContributions / $contributionCount) : 0;

        // Contributors count
        $uniqueContributors = Contribution::whereBetween('contribution_date', [$dateRange['start'], $dateRange['end']])
            ->distinct('member_id')
            ->count('member_id');

        // Monthly contribution trend
        $contributionTrend = Contribution::select(
            DB::raw('MONTH(contribution_date) as month'),
            DB::raw('YEAR(contribution_date) as year'),
            DB::raw('SUM(amount) as total'),
            DB::raw('COUNT(*) as count')
        )
            ->where('contribution_date', '>=', Carbon::now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // Contributions by type (from description)
        $contributionsByType = Contribution::select('description', DB::raw('SUM(amount) as total'))
            ->whereBetween('contribution_date', [$dateRange['start'], $dateRange['end']])
            ->groupBy('description')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // Top contributors
        $topContributors = Member::withSum(['contributions as total_contribution' => function($q) use ($dateRange) {
            $q->whereBetween('contribution_date', [$dateRange['start'], $dateRange['end']]);
        }], 'amount')
            ->having('total_contribution', '>', 0)
            ->orderByDesc('total_contribution')
            ->limit(10)
            ->get();

        return view('panel.reports.contributions', compact(
            'totalContributions',
            'contributionCount',
            'averageContribution',
            'uniqueContributors',
            'contributionTrend',
            'contributionsByType',
            'topContributors',
            'dateRange',
            'period'
        ));
    }

    /**
     * Events report
     */
    public function events(Request $request)
    {
        $period = $request->get('period', 'year');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $dateRange = $this->getDateRange($period, $startDate, $endDate);

        // Events statistics
        $totalEvents = Event::whereBetween('event_date', [$dateRange['start'], $dateRange['end']])->count();
        $upcomingEvents = Event::where('event_date', '>', Carbon::now())->count();
        $pastEvents = Event::where('event_date', '<', Carbon::now())
            ->whereBetween('event_date', [$dateRange['start'], $dateRange['end']])
            ->count();

        // Events by type
        $eventsByType = Event::select('event_type', DB::raw('count(*) as count'))
            ->whereBetween('event_date', [$dateRange['start'], $dateRange['end']])
            ->groupBy('event_type')
            ->orderByDesc('count')
            ->get();

        // Monthly events trend
        $eventsTrend = Event::select(
            DB::raw('MONTH(event_date) as month'),
            DB::raw('YEAR(event_date) as year'),
            DB::raw('count(*) as count')
        )
            ->where('event_date', '>=', Carbon::now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // Recent events list
        $recentEvents = Event::whereBetween('event_date', [$dateRange['start'], $dateRange['end']])
            ->orderByDesc('event_date')
            ->limit(20)
            ->get();

        return view('panel.reports.events', compact(
            'totalEvents',
            'upcomingEvents',
            'pastEvents',
            'eventsByType',
            'eventsTrend',
            'recentEvents',
            'dateRange',
            'period'
        ));
    }

    /**
     * Download report
     */
    public function download(Request $request, string $filename)
    {
        $safeFilename = basename($filename);
        if ($safeFilename !== $filename) {
            abort(404);
        }

        if (!preg_match('/^[A-Za-z0-9_.-]+$/', $safeFilename)) {
            abort(404);
        }

        $paths = [
            'exports/reports/' . $safeFilename,
            'exports/' . $safeFilename,
        ];

        foreach ($paths as $path) {
            if (Storage::disk('public')->exists($path)) {
                return Storage::disk('public')->download($path, $safeFilename);
            }
        }

        abort(404);
    }

    /**
     * Generate grand PDF report
     */
    public function grandReport(Request $request)
    {
        $period = $request->get('period', 'month');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $dateRange = $this->getDateRange($period, $startDate, $endDate);
        $settings = $this->getSettings();

        // Members stats
        $totalMembers = Member::count();
        $activeMembers = Member::where('is_active', true)->count();
        $maleMembers = Member::where('gender', 'Mme')->count();
        $femaleMembers = Member::where('gender', 'Mke')->count();
        $membersByYear = Member::select('year_of_study', DB::raw('count(*) as count'))
            ->whereNotNull('year_of_study')
            ->groupBy('year_of_study')
            ->orderBy('year_of_study')
            ->get();

        // Attendance stats
        $totalSessions = Attendance::whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']])->count();
        $presentCount = AttendanceRecord::whereHas('attendance', function($q) use ($dateRange) {
            $q->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
        })->where('status', 'present')->count();
        $totalRecords = AttendanceRecord::whereHas('attendance', function($q) use ($dateRange) {
            $q->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
        })->count();
        $attendanceRate = $totalRecords > 0 ? round(($presentCount / $totalRecords) * 100, 1) : 0;

        // Contributions stats
        $totalContributions = Contribution::whereBetween('contribution_date', [$dateRange['start'], $dateRange['end']])->sum('amount');
        $contributionCount = Contribution::whereBetween('contribution_date', [$dateRange['start'], $dateRange['end']])->count();

        // Events stats
        $totalEvents = Event::whereBetween('event_date', [$dateRange['start'], $dateRange['end']])->count();

        // Seli stats
        $totalSeli = Jumuiya::count();

        $data = compact(
            'settings',
            'dateRange',
            'totalMembers',
            'activeMembers',
            'maleMembers',
            'femaleMembers',
            'membersByYear',
            'totalSessions',
            'presentCount',
            'attendanceRate',
            'totalContributions',
            'contributionCount',
            'totalEvents',
            'totalSeli'
        );

        if ($request->get('download') === 'pdf') {
            $pdf = Pdf::loadView('panel.reports.pdf.grand-report', $data);
            $pdf->setPaper('A4', 'portrait');
            $filename = 'CASFETA_Grand_Report_' . now()->format('Y-m-d_H-i-s') . '.pdf';
            return $pdf->download($filename);
        }

        return view('panel.reports.grand', $data);
    }

    /**
     * Get members report content for AJAX loading
     */
    public function membersContent(Request $request)
    {
        $period = $request->get('period', 'month');
        $dateRange = $this->getDateRange($period);
        
        // Get members data
        $totalMembers = Member::count();
        $activeMembers = Member::where('is_active', true)->count();
        $maleMembers = Member::where('gender', 'Mme')->count();
        $femaleMembers = Member::where('gender', 'Mke')->count();
        
        $membersByYear = Member::select('year_of_study', DB::raw('count(*) as count'))
            ->groupBy('year_of_study')
            ->orderBy('year_of_study')
            ->get();
        
        $membersByJumuiya = Member::with('jumuiya')
            ->select('jumuiya_id', DB::raw('count(*) as count'))
            ->groupBy('jumuiya_id')
            ->get();
        
        $recentMembers = Member::with('jumuiya')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
        
        return response()->json([
            'html' => view('panel.reports.partials.members-content', compact(
                'dateRange',
                'totalMembers',
                'activeMembers',
                'maleMembers',
                'femaleMembers',
                'membersByYear',
                'membersByJumuiya',
                'recentMembers'
            ))->render()
        ]);
    }

    /**
     * Get attendance report content for AJAX loading
     */
    public function attendanceContent(Request $request)
    {
        $period = $request->get('period', 'month');
        $dateRange = $this->getDateRange($period);
        
        // Get attendance data
        $totalSessions = Attendance::whereBetween('date', [$dateRange['start'], $dateRange['end']])->count();
        $attendanceRecords = AttendanceRecord::whereHas('attendance', function($query) use ($dateRange) {
            $query->whereBetween('date', [$dateRange['start'], $dateRange['end']]);
        })->get();
        
        $presentCount = $attendanceRecords->where('status', 'present')->count();
        $absentCount = $attendanceRecords->where('status', 'absent')->count();
        $attendanceRate = $attendanceRecords->count() > 0 ? 
            round(($presentCount / $attendanceRecords->count()) * 100, 1) : 0;
        
        $attendanceBySession = Attendance::with(['records.member'])
            ->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']])
            ->orderBy('meeting_date', 'desc')
            ->get();
        
        return response()->json([
            'html' => view('panel.reports.partials.attendance-content', compact(
                'dateRange',
                'totalSessions',
                'presentCount',
                'absentCount',
                'attendanceRate',
                'attendanceBySession'
            ))->render()
        ]);
    }

    /**
     * Get contributions report content for AJAX loading
     */
    public function contributionsContent(Request $request)
    {
        $period = $request->get('period', 'month');
        $dateRange = $this->getDateRange($period);
        
        // Get contributions data
        $totalContributions = Contribution::whereBetween('date', [$dateRange['start'], $dateRange['end']])
            ->sum('amount');
        $contributionCount = Contribution::whereBetween('date', [$dateRange['start'], $dateRange['end']])
            ->count();
        
        $contributionsByType = Contribution::select('type', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as count'))
            ->whereBetween('date', [$dateRange['start'], $dateRange['end']])
            ->groupBy('type')
            ->get();
        
        $contributionsByMonth = Contribution::select(
                DB::raw('DATE_FORMAT(date, "%Y-%m") as month'),
                DB::raw('SUM(amount) as total'),
                DB::raw('COUNT(*) as count')
            )
            ->whereBetween('date', [$dateRange['start'], $dateRange['end']])
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        $recentContributions = Contribution::with('member')
            ->whereBetween('date', [$dateRange['start'], $dateRange['end']])
            ->orderBy('date', 'desc')
            ->take(10)
            ->get();
        
        return response()->json([
            'html' => view('panel.reports.partials.contributions-content', compact(
                'dateRange',
                'totalContributions',
                'contributionCount',
                'contributionsByType',
                'contributionsByMonth',
                'recentContributions'
            ))->render()
        ]);
    }

    /**
     * Generate Service Report (Taarifa ya Ibada)
     * Printable report matching the CASFETA form
     */
    public function serviceReport($id)
    {
        $attendance = Attendance::with(['records.member', 'creator'])->findOrFail($id);

        return view('panel.reports.service-report', compact('attendance'));
    }

    /**
     * Download Service Report as PDF (Taarifa ya Ibada)
     */
    public function serviceReportPDF($id)
    {
        $attendance = Attendance::with(['records.member', 'creator'])->findOrFail($id);

        $pdf = Pdf::loadView('panel.reports.service-report-pdf', compact('attendance'));
        $pdf->setPaper('A4', 'portrait');

        $filename = 'Taarifa-ya-Ibada-' . $attendance->meeting_date->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Generate Weekly Attendance Sheet
     * Printable sheet for marking attendance throughout the week
     */
    public function weeklyAttendanceSheet(Request $request)
    {
        $week = $request->get('week', Carbon::now()->weekOfYear);
        $year = $request->get('year', Carbon::now()->year);
        $semester = $request->get('semester', 'I');

        // Calculate week start and end dates
        $startDate = Carbon::now()->setISODate($year, $week)->startOfWeek();
        $endDate = Carbon::now()->setISODate($year, $week)->endOfWeek();

        // Get members grouped by Seli
        $membersBySeli = Jumuiya::with(['members' => function($query) {
            $query->active()->orderBy('first_name');
        }])
        ->whereHas('members', function($query) {
            $query->active();
        })
        ->orderBy('name')
        ->get();

        // Get attendance records for the week
        $weeklyAttendance = [];
        $attendances = Attendance::with('records')
            ->whereBetween('meeting_date', [$startDate, $endDate])
            ->get();

        foreach ($attendances as $attendance) {
            $dayOfWeek = strtolower($attendance->meeting_date->format('l'));
            foreach ($attendance->records->where('status', 'present') as $record) {
                if (!isset($weeklyAttendance[$record->member_id])) {
                    $weeklyAttendance[$record->member_id] = [];
                }
                $weeklyAttendance[$record->member_id][$dayOfWeek] = true;
            }
        }

        return view('panel.reports.weekly-attendance-sheet', compact(
            'membersBySeli',
            'weeklyAttendance',
            'week',
            'year',
            'semester',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Get events report content for AJAX loading
     */
    public function eventsContent(Request $request)
    {
        $period = $request->get('period', 'month');
        $dateRange = $this->getDateRange($period);
        
        // Get events data
        $totalEvents = Event::whereBetween('date', [$dateRange['start'], $dateRange['end']])->count();
        
        $eventsByType = Event::select('type', DB::raw('COUNT(*) as count'))
            ->whereBetween('date', [$dateRange['start'], $dateRange['end']])
            ->groupBy('type')
            ->get();
        
        $upcomingEvents = Event::where('date', '>=', now())
            ->whereBetween('date', [$dateRange['start'], $dateRange['end']])
            ->orderBy('date')
            ->take(5)
            ->get();
        
        $pastEvents = Event::with('attendances')
            ->where('date', '<', now())
            ->whereBetween('date', [$dateRange['start'], $dateRange['end']])
            ->orderBy('date', 'desc')
            ->take(10)
            ->get();
        
        return response()->json([
            'html' => view('panel.reports.partials.events-content', compact(
                'dateRange',
                'totalEvents',
                'eventsByType',
                'upcomingEvents',
                'pastEvents'
            ))->render()
        ]);
    }

    /**
     * Download Members Report PDF
     */
    public function membersPDF(Request $request)
    {
        $period = $request->get('period', 'year');
        $dateRange = $this->getDateRange($period, $request->get('start_date'), $request->get('end_date'));

        $totalMembers = Member::count();
        $activeMembers = Member::where('is_active', true)->count();
        $maleMembers = Member::where('gender', 'Mme')->count();
        $femaleMembers = Member::where('gender', 'Mke')->count();
        $newMembers = Member::whereBetween('created_at', [$dateRange['start'], $dateRange['end']])->count();

        $membersByYear = Member::select('year_of_study', DB::raw('count(*) as count'))
            ->whereNotNull('year_of_study')
            ->groupBy('year_of_study')
            ->orderBy('year_of_study')
            ->get();

        $membersByCourse = Member::select('course_program', DB::raw('count(*) as count'))
            ->whereNotNull('course_program')
            ->groupBy('course_program')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        $membersBySeli = Jumuiya::withCount('members')
            ->orderByDesc('members_count')
            ->get();

        $pdf = Pdf::loadView('panel.reports.pdf.members-report', compact(
            'totalMembers', 'activeMembers', 'maleMembers', 'femaleMembers',
            'newMembers', 'membersByYear', 'membersByCourse', 'membersBySeli', 'dateRange'
        ));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('Ripoti-ya-Wanafunzi-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Download Attendance Report PDF
     */
    public function attendanceReportPDF(Request $request)
    {
        $period = $request->get('period', 'month');
        $dateRange = $this->getDateRange($period, $request->get('start_date'), $request->get('end_date'));

        $attendanceSessions = Attendance::whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']])
            ->orderByDesc('meeting_date')
            ->get();

        $totalSessions = $attendanceSessions->count();

        $presentCount = AttendanceRecord::whereHas('attendance', function($q) use ($dateRange) {
            $q->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
        })->where('status', 'present')->count();

        $absentCount = AttendanceRecord::whereHas('attendance', function($q) use ($dateRange) {
            $q->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
        })->where('status', 'absent')->count();

        $excusedCount = AttendanceRecord::whereHas('attendance', function($q) use ($dateRange) {
            $q->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
        })->where('status', 'excused')->count();

        $totalRecords = $presentCount + $absentCount + $excusedCount;
        $attendanceRate = $totalRecords > 0 ? round(($presentCount / $totalRecords) * 100, 1) : 0;

        $attendanceByType = Attendance::select('meeting_type', DB::raw('count(*) as sessions'))
            ->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']])
            ->groupBy('meeting_type')
            ->get();

        $attendanceBySeli = Jumuiya::with(['members' => function($query) use ($dateRange) {
            $query->withCount(['attendanceRecords as present_count' => function($q) use ($dateRange) {
                $q->where('status', 'present')
                  ->whereHas('attendance', function($sq) use ($dateRange) {
                      $sq->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
                  });
            }])
            ->withCount(['attendanceRecords as absent_count' => function($q) use ($dateRange) {
                $q->where('status', 'absent')
                  ->whereHas('attendance', function($sq) use ($dateRange) {
                      $sq->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
                  });
            }])
            ->withCount(['attendanceRecords as excused_count' => function($q) use ($dateRange) {
                $q->where('status', 'excused')
                  ->whereHas('attendance', function($sq) use ($dateRange) {
                      $sq->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
                  });
            }]);
        }])
        ->withCount('members')
        ->get()
        ->map(function($jumuiya) use ($totalSessions) {
            $jumuiya->total_present = $jumuiya->members->sum('present_count');
            $jumuiya->total_absent = $jumuiya->members->sum('absent_count');
            $jumuiya->total_excused = $jumuiya->members->sum('excused_count');
            $jumuiya->attendance_rate = ($totalSessions > 0 && $jumuiya->members_count > 0)
                ? round(($jumuiya->total_present / ($jumuiya->members_count * $totalSessions)) * 100, 1)
                : 0;
            return $jumuiya;
        });

        $topAttendees = Member::withCount(['attendanceRecords as present_count' => function($q) use ($dateRange) {
            $q->where('status', 'present')
              ->whereHas('attendance', function($sq) use ($dateRange) {
                  $sq->whereBetween('meeting_date', [$dateRange['start'], $dateRange['end']]);
              });
        }])
            ->orderByDesc('present_count')
            ->limit(10)
            ->get();

        $pdf = Pdf::loadView('panel.reports.pdf.attendance-report', compact(
            'totalSessions', 'presentCount', 'absentCount', 'excusedCount',
            'attendanceRate', 'attendanceByType', 'attendanceBySeli',
            'topAttendees', 'attendanceSessions', 'dateRange'
        ));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('Ripoti-ya-Mahudhurio-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Download Contributions Report PDF
     */
    public function contributionsPDF(Request $request)
    {
        $period = $request->get('period', 'month');
        $dateRange = $this->getDateRange($period, $request->get('start_date'), $request->get('end_date'));

        $totalContributions = Contribution::whereBetween('contribution_date', [$dateRange['start'], $dateRange['end']])
            ->sum('amount');

        $contributionCount = Contribution::whereBetween('contribution_date', [$dateRange['start'], $dateRange['end']])
            ->count();

        $averageContribution = $contributionCount > 0 ? round($totalContributions / $contributionCount) : 0;

        $uniqueContributors = Contribution::whereBetween('contribution_date', [$dateRange['start'], $dateRange['end']])
            ->distinct('member_id')
            ->count('member_id');

        $contributionTrend = Contribution::select(
            DB::raw('MONTH(contribution_date) as month'),
            DB::raw('YEAR(contribution_date) as year'),
            DB::raw('SUM(amount) as total'),
            DB::raw('COUNT(*) as count')
        )
            ->where('contribution_date', '>=', Carbon::now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $contributionsByType = Contribution::select('description', DB::raw('SUM(amount) as total'))
            ->whereBetween('contribution_date', [$dateRange['start'], $dateRange['end']])
            ->groupBy('description')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $topContributors = Member::withSum(['contributions as total_contribution' => function($q) use ($dateRange) {
            $q->whereBetween('contribution_date', [$dateRange['start'], $dateRange['end']]);
        }], 'amount')
            ->having('total_contribution', '>', 0)
            ->orderByDesc('total_contribution')
            ->limit(10)
            ->get();

        $pdf = Pdf::loadView('panel.reports.pdf.contributions-report', compact(
            'totalContributions', 'contributionCount', 'averageContribution',
            'uniqueContributors', 'contributionTrend', 'contributionsByType',
            'topContributors', 'dateRange'
        ));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('Ripoti-ya-Michango-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Download Events Report PDF
     */
    public function eventsPDF(Request $request)
    {
        $period = $request->get('period', 'year');
        $dateRange = $this->getDateRange($period, $request->get('start_date'), $request->get('end_date'));

        $totalEvents = Event::whereBetween('event_date', [$dateRange['start'], $dateRange['end']])->count();
        $activeEvents = Event::where('is_active', true)
            ->whereBetween('event_date', [$dateRange['start'], $dateRange['end']])->count();
        $upcomingEvents = Event::where('event_date', '>', Carbon::now())->count();
        $pastEvents = Event::where('event_date', '<', Carbon::now())
            ->whereBetween('event_date', [$dateRange['start'], $dateRange['end']])->count();

        $events = Event::whereBetween('event_date', [$dateRange['start'], $dateRange['end']])
            ->orderByDesc('event_date')
            ->get();

        $pdf = Pdf::loadView('panel.reports.pdf.events-report', compact(
            'totalEvents', 'activeEvents', 'upcomingEvents', 'pastEvents',
            'events', 'dateRange'
        ));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('Ripoti-ya-Matukio-' . now()->format('Y-m-d') . '.pdf');
    }
}
