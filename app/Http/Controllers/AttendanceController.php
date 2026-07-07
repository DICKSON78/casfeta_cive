<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceRecord;
use App\Models\Member;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        // Get available meeting types from database
        $availableMeetingTypes = \App\Models\Attendance::select('meeting_type')
            ->distinct()
            ->orderBy('meeting_type')
            ->get();

        // Check if today's attendance exists
        $today = now()->format('Y-m-d');
        $todayAttendance = \App\Models\Attendance::whereDate('meeting_date', $today)->first();
        
        // Get attendance by seli for today if exists
        $attendanceBySeli = null;
        if ($todayAttendance) {
            $attendanceBySeli = \App\Models\Jumuiya::with(['members' => function($query) use ($today) {
                $query->withCount(['attendanceRecords as present_count' => function($q) use ($today) {
                    $q->where('status', 'present')
                      ->whereHas('attendance', function($sq) use ($today) {
                          $sq->whereDate('meeting_date', $today);
                      });
                }])
                ->withCount(['attendanceRecords as absent_count' => function($q) use ($today) {
                    $q->where('status', 'absent')
                      ->whereHas('attendance', function($sq) use ($today) {
                          $sq->whereDate('meeting_date', $today);
                      });
                }])
                ->withCount(['attendanceRecords as excused_count' => function($q) use ($today) {
                    $q->where('status', 'excused')
                      ->whereHas('attendance', function($sq) use ($today) {
                          $sq->whereDate('meeting_date', $today);
                      });
                }])
                ->whereHas('attendanceRecords', function($q) use ($today) {
                    $q->whereHas('attendance', function($sq) use ($today) {
                        $sq->whereDate('meeting_date', $today);
                    });
                });
            }])
            ->whereHas('members.attendanceRecords', function($q) use ($today) {
                $q->whereHas('attendance', function($sq) use ($today) {
                    $sq->whereDate('meeting_date', $today);
                });
            })
            ->get()
            ->map(function($jumuiya) use ($today) {
                $totalSessions = \App\Models\Attendance::whereDate('meeting_date', $today)->count();
                $jumuiya->total_members = $jumuiya->members->count();
                $jumuiya->total_present = $jumuiya->members->sum('present_count');
                $jumuiya->total_absent = $jumuiya->members->sum('absent_count');
                $jumuiya->total_excused = $jumuiya->members->sum('excused_count');
                $jumuiya->attendance_rate = $totalSessions > 0 ? round(($jumuiya->total_present / ($jumuiya->total_members * $totalSessions)) * 100, 1) : 0;
                return $jumuiya;
            });
        }

        return view('panel.attendance.index', compact('availableMeetingTypes', 'todayAttendance', 'attendanceBySeli'));
    }

    /**
     * Get meeting type name in Swahili
     */
    public static function getMeetingTypeName($type)
    {
        $names = [
            'praise_worship' => 'Kusifu na Kuabudu',
            'word' => 'Neno',
            'bible_study' => 'Bible Study',
            'word_thursday' => 'Neno',
            'testimony' => 'Shuhuda'
        ];
        return $names[$type] ?? $type;
    }

    /**
     * Get today's attendance data
     */
    public function getTodayAttendance()
    {
        $today = now()->format('Y-m-d');
        $todayAttendance = \App\Models\Attendance::whereDate('meeting_date', $today)->first();
        
        if (!$todayAttendance) {
            return response()->json([
                'exists' => false,
                'message' => 'Hakuna mahudhurio yaliyochukuliwa leo'
            ]);
        }
        
        // Get attendance by seli for today
        $attendanceBySeli = \App\Models\Jumuiya::with(['members' => function($query) use ($today) {
            $query->withCount(['attendanceRecords as present_count' => function($q) use ($today) {
                $q->where('status', 'present')
                  ->whereHas('attendance', function($sq) use ($today) {
                      $sq->whereDate('meeting_date', $today);
                  });
            }])
            ->withCount(['attendanceRecords as absent_count' => function($q) use ($today) {
                $q->where('status', 'absent')
                  ->whereHas('attendance', function($sq) use ($today) {
                      $sq->whereDate('meeting_date', $today);
                  });
            }])
            ->withCount(['attendanceRecords as excused_count' => function($q) use ($today) {
                $q->where('status', 'excused')
                  ->whereHas('attendance', function($sq) use ($today) {
                      $sq->whereDate('meeting_date', $today);
                  });
            }])
            ->whereHas('attendanceRecords', function($q) use ($today) {
                $q->whereHas('attendance', function($sq) use ($today) {
                    $sq->whereDate('meeting_date', $today);
                });
            });
        }])
        ->whereHas('members.attendanceRecords', function($q) use ($today) {
            $q->whereHas('attendance', function($sq) use ($today) {
                $sq->whereDate('meeting_date', $today);
            });
        })
        ->get()
        ->map(function($jumuiya) use ($today) {
            $totalSessions = \App\Models\Attendance::whereDate('meeting_date', $today)->count();
            $jumuiya->total_members = $jumuiya->members->count();
            $jumuiya->total_present = $jumuiya->members->sum('present_count');
            $jumuiya->total_absent = $jumuiya->members->sum('absent_count');
            $jumuiya->total_excused = $jumuiya->members->sum('excused_count');
            $jumuiya->attendance_rate = $totalSessions > 0 ? round(($jumuiya->total_present / ($jumuiya->total_members * $totalSessions)) * 100, 1) : 0;
            return $jumuiya;
        });
        
        return response()->json([
            'exists' => true,
            'attendance' => $todayAttendance,
            'attendanceBySeli' => $attendanceBySeli
        ]);
    }

    /**
     * Get meeting details for specific date
     */
    public function getMeetingDetails(Request $request)
    {
        $date = $request->get('date');
        $meetingType = $request->get('meeting_type');
        
        $query = \App\Models\Attendance::withCount('records')
            ->whereDate('meeting_date', $date);
            
        if ($meetingType) {
            $query->where('meeting_type', $meetingType);
        }
        
        $attendance = $query->first();
        
        if (!$attendance) {
            return response()->json(['success' => false]);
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
            $totalSessions = \App\Models\Attendance::whereDate('meeting_date', $date)->count();
            $jumuiya->total_members = $jumuiya->members->count();
            $jumuiya->total_present = $jumuiya->members->sum('present_count');
            $jumuiya->total_absent = $jumuiya->members->sum('absent_count');
            $jumuiya->total_excused = $jumuiya->members->sum('excused_count');
            $jumuiya->attendance_rate = $totalSessions > 0 ? round(($jumuiya->total_present / ($jumuiya->total_members * $totalSessions)) * 100, 1) : 0;
            return $jumuiya;
        });
        
        return response()->json([
            'success' => true,
            'attendance' => $attendance,
            'attendanceBySeli' => $attendanceBySeli
        ]);
    }

    public function create()
    {
        // Get members grouped by seli
        $membersBySeli = \App\Models\Jumuiya::with(['members' => function($query) {
            $query->active()->orderBy('first_name');
        }])
        ->whereHas('members', function($query) {
            $query->active();
        })
        ->orderBy('name')
        ->get();
        
        return view('panel.attendance.create', compact('membersBySeli'));
    }

    /**
     * Check if attendance exists for a specific date
     */
    public function checkExisting(Request $request)
    {
        $date = $request->get('date');
        $attendance = Attendance::withCount('records')
            ->whereDate('meeting_date', $date)
            ->first();
            
        return response()->json([
            'exists' => $attendance ? true : false,
            'attendance' => $attendance
        ]);
    }

    /**
     * Get recent attendance sessions
     */
    public function recent()
    {
        $attendances = Attendance::with('records')
            ->orderBy('meeting_date', 'desc')
            ->limit(20)
            ->get()
            ->map(function($attendance) {
                $attendance->present_count = $attendance->records->where('status', 'present')->count();
                $attendance->absent_count = $attendance->records->where('status', 'absent')->count();
                $attendance->total_count = $attendance->records->count();
                $attendance->attendance_rate = $attendance->total_count > 0
                    ? round(($attendance->present_count / $attendance->total_count) * 100, 1)
                    : 0;
                return $attendance;
            });

        return response()->json([
            'attendances' => $attendances
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'meeting_date' => 'required|date|before_or_equal:today',
            'meeting_type' => 'required|in:praise_worship,word,bible_study,word_thursday,testimony,sunday_service,midweek,prayer,cell_meeting,special',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'members' => 'required|array',
            'members.*' => 'exists:members,id',
            'statuses' => 'required|array',
            'statuses.*' => 'in:present,absent,excused',
            // Service report fields
            'prayer_start_time' => 'nullable|date_format:H:i',
            'prayer_end_time' => 'nullable|date_format:H:i',
            'service_start_time' => 'nullable|date_format:H:i',
            'service_end_time' => 'nullable|date_format:H:i',
            'praise_worship_leader' => 'nullable|string|max:255',
            'service_minister' => 'nullable|string|max:255',
            'lesson_teacher' => 'nullable|string|max:255',
            'scripture_reference' => 'nullable|string|max:255',
            'visitors_male' => 'nullable|integer|min:0',
            'visitors_female' => 'nullable|integer|min:0',
            'new_converts' => 'nullable|string',
            'service_offering' => 'nullable|numeric|min:0',
            'prepared_by' => 'nullable|string|max:255',
        ], [
            'meeting_date.before_or_equal' => 'Tarehe ya mkutano hawezi kuwa siku ya usoni (future date). Tafadhali chagua tarehe ya leo au ya nyuma.',
        ]);

        $attendance = Attendance::create([
            'meeting_date' => $request->meeting_date,
            'meeting_type' => $request->meeting_type,
            'title' => $request->title,
            'description' => $request->description,
            'created_by' => auth()->id(),
            // Service report fields
            'prayer_start_time' => $request->prayer_start_time,
            'prayer_end_time' => $request->prayer_end_time,
            'service_start_time' => $request->service_start_time,
            'service_end_time' => $request->service_end_time,
            'praise_worship_leader' => $request->praise_worship_leader,
            'service_minister' => $request->service_minister,
            'lesson_teacher' => $request->lesson_teacher,
            'scripture_reference' => $request->scripture_reference,
            'visitors_male' => $request->visitors_male ?? 0,
            'visitors_female' => $request->visitors_female ?? 0,
            'new_converts' => $request->new_converts,
            'service_offering' => $request->service_offering ?? 0,
            'prepared_by' => $request->prepared_by,
        ]);

        foreach ($request->members as $index => $memberId) {
            AttendanceRecord::create([
                'attendance_id' => $attendance->id,
                'member_id' => $memberId,
                'status' => $request->statuses[$index] ?? 'absent',
            ]);
        }

        return redirect()->route('attendance.show', $attendance->id)
            ->with('success', 'Mahudhurio yamehifadhiwa kikamilifu.');
    }

    public function show($id)
    {
        $attendance = Attendance::with(['records.member', 'creator'])->findOrFail($id);

        $presentByYear = $attendance->records->where('status', 'present')
            ->groupBy(fn($r) => $r->member->year_of_study ?? 'N/A')
            ->map->count();

        $presentByCourse = $attendance->records->where('status', 'present')
            ->groupBy(fn($r) => $r->member->course_program ?? 'N/A')
            ->map->count();

        return view('panel.attendance.show', compact('attendance', 'presentByYear', 'presentByCourse'));
    }

    public function edit($id)
    {
        $attendance = Attendance::with('records')->findOrFail($id);
        $members = Member::active()->orderBy('first_name')->get();
        $recordedMembers = $attendance->records->pluck('status', 'member_id')->toArray();

        return view('panel.attendance.edit', compact('attendance', 'members', 'recordedMembers'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'meeting_date' => 'required|date',
            'meeting_type' => 'required|in:praise_worship,word,bible_study,word_thursday,testimony,sunday_service,midweek,prayer,cell_meeting,special',
            'title' => 'required|string|max:255',
            'members' => 'required|array',
            'statuses' => 'required|array',
            // Service report fields
            'prayer_start_time' => 'nullable|date_format:H:i',
            'prayer_end_time' => 'nullable|date_format:H:i',
            'service_start_time' => 'nullable|date_format:H:i',
            'service_end_time' => 'nullable|date_format:H:i',
            'praise_worship_leader' => 'nullable|string|max:255',
            'service_minister' => 'nullable|string|max:255',
            'lesson_teacher' => 'nullable|string|max:255',
            'scripture_reference' => 'nullable|string|max:255',
            'visitors_male' => 'nullable|integer|min:0',
            'visitors_female' => 'nullable|integer|min:0',
            'new_converts' => 'nullable|string',
            'service_offering' => 'nullable|numeric|min:0',
            'prepared_by' => 'nullable|string|max:255',
        ]);

        $attendance = Attendance::findOrFail($id);
        $attendance->update($request->only([
            'meeting_date', 'meeting_type', 'title', 'description',
            'prayer_start_time', 'prayer_end_time', 'service_start_time', 'service_end_time',
            'praise_worship_leader', 'service_minister', 'lesson_teacher', 'scripture_reference',
            'visitors_male', 'visitors_female', 'new_converts', 'service_offering', 'prepared_by'
        ]));

        $attendance->records()->delete();

        foreach ($request->members as $index => $memberId) {
            AttendanceRecord::create([
                'attendance_id' => $attendance->id,
                'member_id' => $memberId,
                'status' => $request->statuses[$index] ?? 'absent',
            ]);
        }

        return redirect()->route('attendance.show', $attendance->id)
            ->with('success', 'Mahudhurio yamebadilishwa kikamilifu.');
    }

    public function destroy($id)
    {
        $attendance = Attendance::findOrFail($id);
        $attendance->records()->delete();
        $attendance->delete();

        return redirect()->route('attendance.index')
            ->with('success', 'Mahudhurio yamefutwa.');
    }
}
