<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'meeting_date',
        'meeting_type',
        'title',
        'description',
        'created_by',
        // Service report fields
        'prayer_start_time',
        'prayer_end_time',
        'service_start_time',
        'service_end_time',
        'praise_worship_leader',
        'service_minister',
        'lesson_teacher',
        'scripture_reference',
        'visitors_male',
        'visitors_female',
        'new_converts',
        'service_offering',
        'prepared_by',
    ];

    protected $casts = [
        'meeting_date' => 'date',
        'prayer_start_time' => 'datetime:H:i',
        'prayer_end_time' => 'datetime:H:i',
        'service_start_time' => 'datetime:H:i',
        'service_end_time' => 'datetime:H:i',
        'visitors_male' => 'integer',
        'visitors_female' => 'integer',
        'service_offering' => 'decimal:2',
    ];

    public function records()
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function presentCount()
    {
        return $this->records()->where('status', 'present')->count();
    }

    public function absentCount()
    {
        return $this->records()->where('status', 'absent')->count();
    }

    public function excusedCount()
    {
        return $this->records()->where('status', 'excused')->count();
    }

    public function totalCount()
    {
        return $this->records()->count();
    }

    public function getAttendanceRateAttribute()
    {
        $total = $this->totalCount();
        if ($total == 0) return 0;
        return round(($this->presentCount() / $total) * 100, 1);
    }

    public function getMeetingTypeLabelAttribute()
    {
        $labels = [
            // CASFETA Fellowship meeting types
            'praise_worship' => 'Kusifu na Kuabudu (Jumatatu)',
            'word' => 'Neno (Jumanne)',
            'bible_study' => 'Bible Study (Jumatano)',
            'word_thursday' => 'Neno (Alhamisi)',
            'testimony' => 'Shuhuda (Ijumaa)',
            // Legacy church meeting types (for backward compatibility)
            'sunday_service' => 'Ibada ya Jumapili',
            'midweek' => 'Ibada ya Katikati ya Wiki',
            'prayer' => 'Mkutano wa Maombi',
            'cell_meeting' => 'Mkutano wa Seli',
            'special' => 'Mkutano Maalum',
        ];
        return $labels[$this->meeting_type] ?? $this->meeting_type;
    }

    public function getMeetingTypeShortLabelAttribute()
    {
        $labels = [
            'praise_worship' => 'Kusifu na Kuabudu',
            'word' => 'Neno',
            'bible_study' => 'Bible Study',
            'word_thursday' => 'Neno',
            'testimony' => 'Shuhuda',
            'sunday_service' => 'Jumapili',
            'midweek' => 'Katikati Wiki',
            'prayer' => 'Maombi',
            'cell_meeting' => 'Seli',
            'special' => 'Maalum',
        ];
        return $labels[$this->meeting_type] ?? $this->meeting_type;
    }

    public function getMeetingDayAttribute()
    {
        $days = [
            'praise_worship' => 'Jumatatu',
            'word' => 'Jumanne',
            'bible_study' => 'Jumatano',
            'word_thursday' => 'Alhamisi',
            'testimony' => 'Ijumaa',
        ];
        return $days[$this->meeting_type] ?? null;
    }

    /**
     * Scope for filtering by meeting type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('meeting_type', $type);
    }

    /**
     * Scope for filtering by date range
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('meeting_date', [$startDate, $endDate]);
    }

    /**
     * Scope for today's attendance
     */
    public function scopeToday($query)
    {
        return $query->whereDate('meeting_date', now()->toDateString());
    }

    /**
     * Scope for this week's attendance
     */
    public function scopeThisWeek($query)
    {
        return $query->whereBetween('meeting_date', [
            now()->startOfWeek()->toDateString(),
            now()->endOfWeek()->toDateString()
        ]);
    }

    /**
     * Scope for this month's attendance
     */
    public function scopeThisMonth($query)
    {
        return $query->whereMonth('meeting_date', now()->month)
                     ->whereYear('meeting_date', now()->year);
    }

    /**
     * Count present males
     */
    public function presentMaleCount()
    {
        return $this->records()
            ->where('status', 'present')
            ->whereHas('member', function($q) {
                $q->where('gender', 'Mme');
            })
            ->count();
    }

    /**
     * Count present females
     */
    public function presentFemaleCount()
    {
        return $this->records()
            ->where('status', 'present')
            ->whereHas('member', function($q) {
                $q->where('gender', 'Mke');
            })
            ->count();
    }

    /**
     * Get total visitors count
     */
    public function getVisitorsTotalAttribute()
    {
        return ($this->visitors_male ?? 0) + ($this->visitors_female ?? 0);
    }

    /**
     * Get new converts as array
     */
    public function getNewConvertsArrayAttribute()
    {
        if (empty($this->new_converts)) {
            return [];
        }
        return array_filter(array_map('trim', explode("\n", $this->new_converts)));
    }
}
