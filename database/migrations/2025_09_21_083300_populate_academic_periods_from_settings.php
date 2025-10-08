<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Get current settings
        $settings = DB::table('settings')->first();
        
        if (!$settings) {
            // Create default settings if none exist
            $currentYear = Carbon::now()->year;
            $this->createDefaultAcademicPeriods($currentYear);
            return;
        }

        // Create academic periods from existing semester settings
        $currentYear = Carbon::now()->year;
        
        // Create periods for current and previous years based on existing data
        $this->createPeriodsFromSettings($settings, $currentYear - 1); // Previous year
        $this->createPeriodsFromSettings($settings, $currentYear);     // Current year
        $this->createPeriodsFromSettings($settings, $currentYear + 1); // Next year

        // Set current period based on current_semester setting
        if ($settings->current_semester) {
            $this->setCurrentPeriod($settings->current_semester, $currentYear);
        }

        // Link existing attendance records to academic periods
        $this->linkExistingAttendances();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove academic_period_id from attendances
        DB::table('attendances')->update(['academic_period_id' => null]);
        
        // Delete all academic periods
        DB::table('academic_periods')->delete();
    }

    /**
     * Create academic periods from settings for a specific year
     */
    private function createPeriodsFromSettings($settings, $year)
    {
        $semesters = [
            '1st' => ['start' => 'semester_1_start', 'end' => 'semester_1_end'],
            '2nd' => ['start' => 'semester_2_start', 'end' => 'semester_2_end'],
            '3rd' => ['start' => 'semester_3_start', 'end' => 'semester_3_end'],
        ];

        foreach ($semesters as $semester => $dateFields) {
            $startDate = $settings->{$dateFields['start']} ?? $this->getDefaultSemesterStart($semester, $year);
            $endDate = $settings->{$dateFields['end']} ?? $this->getDefaultSemesterEnd($semester, $year);

            // Convert to proper year if dates exist
            if ($startDate && $endDate) {
                $startDate = Carbon::parse($startDate)->year($year);
                $endDate = Carbon::parse($endDate)->year($year);
            }

            DB::table('academic_periods')->insertOrIgnore([
                'academic_year' => $year,
                'semester' => $semester,
                'period_name' => $this->generatePeriodName($year, $semester),
                'start_date' => $startDate,
                'end_date' => $endDate,
                'is_current' => false,
                'is_active' => true,
                'description' => "Migrated from existing semester settings",
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Create default academic periods if no settings exist
     */
    private function createDefaultAcademicPeriods($year)
    {
        $defaultPeriods = [
            ['semester' => '1st', 'start_month' => 9, 'duration' => 4],  // Sep-Dec
            ['semester' => '2nd', 'start_month' => 1, 'duration' => 4],  // Jan-Apr
            ['semester' => '3rd', 'start_month' => 5, 'duration' => 4],  // May-Aug
        ];

        foreach ($defaultPeriods as $period) {
            $startDate = Carbon::create($year, $period['start_month'], 1);
            $endDate = $startDate->copy()->addMonths($period['duration'])->subDay();

            DB::table('academic_periods')->insert([
                'academic_year' => $year,
                'semester' => $period['semester'],
                'period_name' => $this->generatePeriodName($year, $period['semester']),
                'start_date' => $startDate,
                'end_date' => $endDate,
                'is_current' => $period['semester'] === '1st', // Default to 1st semester as current
                'is_active' => true,
                'description' => "Default academic period",
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Set current period based on existing current_semester setting
     */
    private function setCurrentPeriod($currentSemester, $year)
    {
        // Map current_semester values to our semester format
        $semesterMap = [
            '1' => '1st',
            '2' => '2nd', 
            '3' => '3rd',
            'first' => '1st',
            'second' => '2nd',
            'third' => '3rd',
        ];

        $mappedSemester = $semesterMap[strtolower($currentSemester)] ?? '1st';

        DB::table('academic_periods')
            ->where('academic_year', $year)
            ->where('semester', $mappedSemester)
            ->update(['is_current' => true]);
    }

    /**
     * Link existing attendance records to academic periods
     */
    private function linkExistingAttendances()
    {
        // Get all attendance records with semester and year data
        $attendances = DB::table('attendances')
            ->whereNotNull('semester')
            ->whereNotNull('year')
            ->select('id', 'semester', 'year', 'date')
            ->get();

        foreach ($attendances as $attendance) {
            // Find matching academic period
            $academicPeriod = DB::table('academic_periods')
                ->where('academic_year', $attendance->year)
                ->where('semester', $attendance->semester)
                ->first();

            if ($academicPeriod) {
                DB::table('attendances')
                    ->where('id', $attendance->id)
                    ->update(['academic_period_id' => $academicPeriod->id]);
            }
        }
    }

    /**
     * Generate period name
     */
    private function generatePeriodName($year, $semester): string
    {
        $semesterNames = [
            '1st' => 'Fall',
            '2nd' => 'Spring',
            '3rd' => 'Summer'
        ];

        return ($semesterNames[$semester] ?? $semester) . ' ' . $year;
    }

    /**
     * Get default semester start date
     */
    private function getDefaultSemesterStart($semester, $year)
    {
        $defaults = [
            '1st' => Carbon::create($year, 9, 1),  // September
            '2nd' => Carbon::create($year, 1, 1),  // January
            '3rd' => Carbon::create($year, 5, 1),  // May
        ];

        return $defaults[$semester] ?? Carbon::create($year, 1, 1);
    }

    /**
     * Get default semester end date
     */
    private function getDefaultSemesterEnd($semester, $year)
    {
        $defaults = [
            '1st' => Carbon::create($year, 12, 31), // December
            '2nd' => Carbon::create($year, 4, 30),  // April
            '3rd' => Carbon::create($year, 8, 31),  // August
        ];

        return $defaults[$semester] ?? Carbon::create($year, 12, 31);
    }
};
