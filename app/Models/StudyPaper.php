<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyPaper extends Model
{
    protected $fillable = [
        'title',
        'description',
        'course',
        'year_of_study',
        'subject',
        'paper_type',
        'academic_year',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'downloads',
        'views',
        'uploaded_by',
        'is_approved',
        'is_active',
    ];

    protected $casts = [
        'year_of_study' => 'integer',
        'downloads' => 'integer',
        'views' => 'integer',
        'file_size' => 'integer',
        'is_approved' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopeByYear($query, $year)
    {
        return $query->where('year_of_study', $year);
    }

    public function scopeByCourse($query, $course)
    {
        return $query->where('course', 'like', "%{$course}%");
    }

    public function scopeByType($query, $type)
    {
        return $query->where('paper_type', $type);
    }

    public function getYearLabelAttribute()
    {
        $labels = [1 => 'Mwaka wa 1', 2 => 'Mwaka wa 2', 3 => 'Mwaka wa 3', 4 => 'Mwaka wa 4'];
        return $labels[$this->year_of_study] ?? 'Yote';
    }

    public function getTypeLabelAttribute()
    {
        $labels = [
            'exam' => 'Mtihani',
            'test' => 'Jaribio',
            'assignment' => 'Kazi',
            'notes' => 'Madokezo',
            'other' => 'Nyingine'
        ];
        return $labels[$this->paper_type] ?? $this->paper_type;
    }

    public function getFileSizeFormattedAttribute()
    {
        $bytes = $this->file_size;
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' bytes';
    }

    public function incrementDownloads()
    {
        $this->increment('downloads');
    }

    public function incrementViews()
    {
        $this->increment('views');
    }
}
