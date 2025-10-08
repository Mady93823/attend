<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class StudentBatch extends Model
{
    protected $fillable = [
        'batch_name',
        'admission_year',
        'duration_years',
        'start_date',
        'expected_graduation_date',
        'status',
        'description',
        'academic_period_id'
    ];

    protected $casts = [
        'start_date' => 'date',
        'expected_graduation_date' => 'date',
        'admission_year' => 'integer',
        'duration_years' => 'integer'
    ];

    /**
     * Get all students in this batch
     */
    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'batch_id');
    }

    /**
     * Get the current academic year for this batch
     */
    public function getCurrentAcademicYear(): int
    {
        $yearsElapsed = Carbon::now()->year - $this->admission_year;
        return min($yearsElapsed + 1, $this->duration_years);
    }

    /**
     * Get the current semester for this batch based on current date
     */
    public function getCurrentSemester(): string
    {
        $currentYear = $this->getCurrentAcademicYear();
        $currentMonth = Carbon::now()->month;
        
        // Assuming academic year starts in September
        if ($currentMonth >= 9 || $currentMonth <= 1) {
            return '1st';
        } elseif ($currentMonth >= 2 && $currentMonth <= 5) {
            return '2nd';
        } else {
            return 'summer';
        }
    }

    /**
     * Get the academic period this batch belongs to.
     */
    public function academicPeriod()
    {
        return $this->belongsTo(AcademicPeriod::class);
    }

    /**
     * Check if batch has graduated
     */
    public function hasGraduated(): bool
    {
        return $this->status === 'graduated' || 
               Carbon::now()->isAfter($this->expected_graduation_date);
    }

    /**
     * Get active batches
     */
    public static function active()
    {
        return static::where('status', 'active');
    }
}
