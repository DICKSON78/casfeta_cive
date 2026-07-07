<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Member;
use App\Models\Event;
use App\Models\Attendance;
use App\Models\Contribution;
use App\Models\Jumuiya;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::user()->isMwanafunzi()) {
            return redirect()->route('events.index');
        }

        $totalMembers = Member::count();
        $activeMembers = Member::where('is_active', true)->count();
        $newMembersThisMonth = Member::whereMonth('created_at', Carbon::now()->month)
                                     ->whereYear('created_at', Carbon::now()->year)
                                     ->count();

        // Members by year of study
        $membersByYear = Member::active()
            ->selectRaw('year_of_study, count(*) as count')
            ->groupBy('year_of_study')
            ->pluck('count', 'year_of_study')
            ->toArray();

        // Cells count
        $totalCells = Jumuiya::where('is_active', true)->count();

        // Upcoming events
        $upcomingEvents = Event::where('event_date', '>=', Carbon::today())
                               ->where('is_active', true)
                               ->orderBy('event_date', 'asc')
                               ->take(5)
                               ->get();

        // Monthly contributions
        $monthlyContributions = Contribution::whereMonth('contribution_date', Carbon::now()->month)
                                           ->whereYear('contribution_date', Carbon::now()->year)
                                           ->sum('amount');

        // Recent attendance
        $recentAttendance = Attendance::with('records')
                                     ->orderBy('meeting_date', 'desc')
                                     ->take(5)
                                     ->get();

        // Attendance stats for chart (last 6 meetings)
        $attendanceData = Attendance::withCount(['records as present_count' => function ($q) {
                $q->where('status', 'present');
            }])
            ->orderBy('meeting_date', 'desc')
            ->take(6)
            ->get()
            ->reverse()
            ->values();

        // Recent members
        $recentMembers = Member::latest()->take(5)->get();

        // Recent events
        $recentEvents = Event::latest()->take(5)->get();

        return view('panel.dashboard', compact(
            'totalMembers',
            'activeMembers',
            'newMembersThisMonth',
            'membersByYear',
            'totalCells',
            'upcomingEvents',
            'monthlyContributions',
            'recentAttendance',
            'attendanceData',
            'recentMembers',
            'recentEvents'
        ));
    }

    public function getStats()
    {
        return response()->json([
            'total_members' => Member::count(),
            'active_members' => Member::where('is_active', true)->count(),
            'total_cells' => Jumuiya::where('is_active', true)->count(),
            'upcoming_events' => Event::where('event_date', '>=', Carbon::today())->count(),
            'monthly_contributions' => Contribution::whereMonth('contribution_date', Carbon::now()->month)->sum('amount'),
        ]);
    }

    public function getRecentActivities()
    {
        $activities = [];

        $members = Member::latest()->take(3)->get();
        foreach ($members as $member) {
            $activities[] = [
                'type' => 'member',
                'message' => "Mwanafunzi mpya: {$member->full_name}",
                'time' => $member->created_at->diffForHumans()
            ];
        }

        $events = Event::latest()->take(2)->get();
        foreach ($events as $event) {
            $activities[] = [
                'type' => 'event',
                'message' => "Tukio: {$event->name}",
                'time' => $event->created_at->diffForHumans()
            ];
        }

        return response()->json($activities);
    }
}
