<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'roll_number',
        'department_id',
        'batch_id',
        'year',
        'joined_year',
        'current_semester',
        'email',
    ];

    /**
     * Get the department that owns the student.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the batch that owns the student.
     */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(StudentBatch::class, 'batch_id');
    }

    /**
     * Get the attendances for the student.
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get the attendance for a specific date.
     *
     * @param string $date
     * @return \App\Models\Attendance|null
     */
    public function getAttendanceForDate($date)
    {
        return $this->attendances()->where('date', $date)->first();
    }

    /**
     * Calculate the attendance percentage for the student.
     *
     * @return float
     */
    public function attendancePercentage()
    {
        $totalDays = $this->attendances()->count();
        
        if ($totalDays === 0) {
            return 0;
        }
        
        $presentDays = $this->attendances()->where('status', 'present')->count();
        
        return ($presentDays / $totalDays) * 100;
    }

    /**
     * Get the total number of present days.
     *
     * @return int
     */
    public function totalPresent()
    {
        return $this->attendances()->where('status', 'present')->count();
    }

    /**
     * Get the total number of absent days.
     *
     * @return int
     */
    public function totalAbsent()
    {
        return $this->attendances()->where('status', 'absent')->count();
    }

    /**
     * Calculate the current semester based on joined year and current academic period.
     *
     * @return int
     */
    public function calculateCurrentSemester()
    {
        if (!$this->joined_year) {
            return 1;
        }

        $currentYear = now()->year;
        $yearsCompleted = $currentYear - $this->joined_year;
        
        // Assuming 2 semesters per year
        $currentMonth = now()->month;
        $semesterInCurrentYear = $currentMonth >= 7 ? 1 : 2; // July-Dec = Semester 1, Jan-June = Semester 2
        
        $calculatedSemester = ($yearsCompleted * 2) + $semesterInCurrentYear;
        
        // Cap at maximum semesters based on degree program (assuming 8 semesters for 4-year program)
        return min($calculatedSemester, 8);
    }

    /**
     * Check if student should be promoted to next semester.
     *
     * @return bool
     */
    public function shouldPromoteToNextSemester()
    {
        $calculatedSemester = $this->calculateCurrentSemester();
        return $calculatedSemester > $this->current_semester;
    }

    /**
     * Get the academic year the student is currently in.
     *
     * @return int
     */
    public function getCurrentAcademicYear()
    {
        return ceil($this->current_semester / 2);
    }

    /**
     * Check if student has graduated (completed all semesters).
     *
     * @return bool
     */
    public function hasGraduated()
    {
        return $this->current_semester >= 8; // Assuming 8 semesters for graduation
    }
}