<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'student_id',
        'date',
        'status',
        'recorded_by',
        'edit_reason',
        'semester',
        'year',
        'academic_period_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date' => 'date',
    ];

    /**
     * Get the student that owns the attendance record.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the user who recorded the attendance.
     */
    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /**
     * Get the academic period that owns the attendance record.
     */
    public function academicPeriod()
    {
        return $this->belongsTo(AcademicPeriod::class, 'academic_period_id');
    }

    /**
     * Get the logs for this attendance record.
     */
    public function logs()
    {
        return $this->hasMany(AttendanceLog::class);
    }

    /**
     * Create a log entry when attendance is created or updated.
     *
     * @param string|null $oldStatus
     * @param string $newStatus
     * @param int $userId
     * @param string $reason
     * @return \App\Models\AttendanceLog
     */
    public function createLog($oldStatus, $newStatus, $userId, $reason)
    {
        return $this->logs()->create([
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'edited_by' => $userId,
            'reason' => $reason,
        ]);
    }

    /**
     * Boot method to automatically create logs and set semester/year for attendance records.
     */
    protected static function boot()
    {
        parent::boot();

        // Log when a new attendance record is created
        static::created(function ($attendance) {
            $attendance->createLog(
                null, // No old status for new records
                $attendance->status,
                $attendance->recorded_by,
                'Initial attendance record created'
            );
        });

        // Log when an attendance record is updated
        static::updated(function ($attendance) {
            if ($attendance->isDirty('status')) {
                $attendance->createLog(
                    $attendance->getOriginal('status'),
                    $attendance->status,
                    $attendance->recorded_by,
                    $attendance->edit_reason ?? 'Attendance record updated'
                );
            }
        });

        // Set semester, year, and academic_period_id automatically when creating attendance
        static::creating(function ($attendance) {
            if (!$attendance->semester) {
                $attendance->semester = Setting::getCurrentSemester();
            }
            if (!$attendance->year) {
                $attendance->year = Setting::getCurrentYear();
            }
            if (!$attendance->academic_period_id) {
                $currentPeriod = \App\Models\AcademicPeriod::current();
                if ($currentPeriod) {
                    $attendance->academic_period_id = $currentPeriod->id;
                }
            }
        });
    }

    /**
     * Scope to filter attendance by current semester.
     */
    public function scopeCurrentSemester($query)
    {
        // First try to use academic periods
        $currentPeriod = \App\Models\AcademicPeriod::current();
        if ($currentPeriod) {
            // Include records with matching academic_period_id OR records with NULL academic_period_id but matching semester/year
            return $query->where(function($q) use ($currentPeriod) {
                $q->where('academic_period_id', $currentPeriod->id)
                  ->orWhere(function($subQ) use ($currentPeriod) {
                      $subQ->whereNull('academic_period_id')
                           ->where('semester', Setting::getCurrentSemester())
                           ->where('year', Setting::getCurrentYear());
                  });
            });
        }
        
        // Fallback to semester/year fields for backward compatibility
        $currentSemester = Setting::getCurrentSemester();
        $currentYear = Setting::getCurrentYear();
        
        return $query->where('semester', $currentSemester)
                    ->where('year', $currentYear);
    }

    /**
     * Scope to filter attendance by specific semester and year.
     */
    public function scopeBySemester($query, $semester, $year)
    {
        return $query->where('semester', $semester)
                    ->where('year', $year);
    }

    /**
     * Scope to filter attendance by date range within current semester.
     */
    public function scopeCurrentSemesterDateRange($query)
    {
        $startDate = Setting::getCurrentSemesterStartDate();
        $endDate = Setting::getCurrentSemesterEndDate();
        
        if ($startDate && $endDate) {
            return $query->whereBetween('date', [$startDate, $endDate]);
        }
        
        return $query;
    }
}