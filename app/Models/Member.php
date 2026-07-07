<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'member_number',
        'first_name',
        'middle_name',
        'last_name',
        'date_of_birth',
        'gender',
        'church',
        'phone',
        'email',
        'year_of_study',
        'course_program',
        'university',
        'registration_number',
        'room_number',
        'membership_year',
        'address',
        'city',
        'region',
        'ministry_groups',
        'id_number',
        'is_active',
        'notes',
        'user_id',
        'department_id',
        'jumuiya_id',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'is_active' => 'boolean',
        'ministry_groups' => 'array',
        'year_of_study' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function jumuiya()
    {
        return $this->belongsTo(Jumuiya::class);
    }

    public function ledJumuiya()
    {
        return $this->hasOne(Jumuiya::class, 'leader_id');
    }

    public function contributions()
    {
        return $this->hasMany(Contribution::class);
    }

    public function attendanceRecords()
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    public function getFullNameAttribute()
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByYear($query, $year)
    {
        return $query->where('year_of_study', $year);
    }

    public function scopeByCourse($query, $course)
    {
        return $query->where('course_program', $course);
    }

    public function getAgeAttribute()
    {
        return $this->date_of_birth ? \Carbon\Carbon::parse($this->date_of_birth)->age : null;
    }

    public function getYearLabelAttribute()
    {
        $labels = [1 => 'Mwaka wa Kwanza', 2 => 'Mwaka wa Pili', 3 => 'Mwaka wa Tatu', 4 => 'Mwaka wa Nne'];
        return $labels[$this->year_of_study] ?? 'N/A';
    }

    public static function generateMemberNumber()
    {
        $year = date('Y');
        $lastMember = static::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastMember && $lastMember->member_number) {
            $parts = explode('-', $lastMember->member_number);
            $sequence = intval(end($parts)) + 1;
        } else {
            $sequence = 1;
        }

        return 'CASFETA-' . $year . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }
}
