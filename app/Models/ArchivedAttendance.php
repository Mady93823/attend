<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArchivedAttendance extends Model
{
    protected $fillable = [
        'original_attendance_id',
        'student_id',
        'semester_number',
        'date',
        'status',
        'recorded_by',
        'edit_reason',
        'archived_at'
    ];

    protected $casts = [
        'date' => 'date',
        'archived_at' => 'datetime'
    ];

    /**
     * Get the student that owns the archived attendance
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the user who recorded this attendance
     */
    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /**
     * Get the year based on semester number
     */
    public function getYearAttribute()
    {
        return match($this->semester_number) {
            1, 2 => 1,    // Year 1
            3, 4 => 2,    // Year 2  
            5, 6 => 3     // Year 3
        };
    }

    /**
     * Scope to filter by semester
     */
    public function scopeBySemester($query, $semester)
    {
        return $query->where('semester_number', $semester);
    }

    /**
     * Scope to filter by year
     */
    public function scopeByYear($query, $year)
    {
        $semesters = match($year) {
            1 => [1, 2],
            2 => [3, 4],
            3 => [5, 6]
        };
        
        return $query->whereIn('semester_number', $semesters);
    }
}
