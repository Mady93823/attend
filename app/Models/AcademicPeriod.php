<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class AcademicPeriod extends Model
{
    protected $fillable = [
        'academic_year',
        'semester',
        'period_name',
        'start_date',
        'end_date',
        'is_current',
        'is_active',
        'description'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'academic_year' => 'integer',
        'is_current' => 'boolean',
        'is_active' => 'boolean'
    ];

    /**
     * Get all attendances for this academic period
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'academic_period_id');
    }

    /**
     * Get the current academic period
     */
    public static function current()
    {
        return static::where('is_current', true)->first();
    }

    /**
     * Get active academic periods
     */
    public static function active()
    {
        return static::where('is_active', true);
    }

    /**
     * Set this period as current (and unset others)
     */
    public function setCurrent()
    {
        // First, unset all other current periods
        static::where('is_current', true)->update(['is_current' => false]);
        
        // Set this period as current
        $this->update(['is_current' => true]);
    }

    /**
     * Check if period is currently active based on dates
     */
    public function isCurrentlyActive(): bool
    {
        $now = Carbon::now();
        return $now->between($this->start_date, $this->end_date);
    }

    /**
     * Get periods for a specific academic year
     */
    public static function forYear(int $year)
    {
        return static::where('academic_year', $year);
    }

    /**
     * Get the next semester in sequence
     */
    public function getNextSemester(): ?string
    {
        $semesterOrder = ['1st', '2nd', '3rd', 'summer'];
        $currentIndex = array_search($this->semester, $semesterOrder);
        
        if ($currentIndex !== false && $currentIndex < count($semesterOrder) - 1) {
            return $semesterOrder[$currentIndex + 1];
        }
        
        return null; // End of academic year
    }

    /**
     * Create next academic period
     */
    public function createNextPeriod(): ?AcademicPeriod
    {
        $nextSemester = $this->getNextSemester();
        
        if ($nextSemester) {
            // Same academic year, next semester
            $nextYear = $this->academic_year;
        } else {
            // New academic year, first semester
            $nextYear = $this->academic_year + 1;
            $nextSemester = '1st';
        }

        return static::create([
            'academic_year' => $nextYear,
            'semester' => $nextSemester,
            'period_name' => $this->generatePeriodName($nextYear, $nextSemester),
            'start_date' => $this->end_date->addDay(),
            'end_date' => $this->calculateEndDate($nextYear, $nextSemester),
            'is_current' => false,
            'is_active' => true
        ]);
    }

    /**
     * Generate period name based on year and semester
     */
    private function generatePeriodName(int $year, string $semester): string
    {
        $semesterNames = [
            '1st' => 'Fall',
            '2nd' => 'Spring', 
            '3rd' => 'Winter',
            'summer' => 'Summer'
        ];

        return ($semesterNames[$semester] ?? $semester) . ' ' . $year;
    }

    /**
     * Calculate end date for a semester (placeholder logic)
     */
    private function calculateEndDate(int $year, string $semester): Carbon
    {
        // This is a simplified calculation - you should adjust based on your academic calendar
        $semesterDurations = [
            '1st' => 4, // 4 months
            '2nd' => 4,
            '3rd' => 4,
            'summer' => 2
        ];

        return $this->end_date->addMonths($semesterDurations[$semester] ?? 4);
    }
}
