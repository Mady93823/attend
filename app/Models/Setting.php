<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Setting extends Model
{
    protected $fillable = [
        'college_start_date',
        'top_performers_threshold',
        'need_attention_threshold',
        'long_absent_days',
        'frequent_bunkers_threshold',
        // Semester management fields
        'current_semester',
        'current_semester_start_date',
        'current_semester_end_date',
        'semester_1_start', 'semester_1_end', 'semester_1_closed_at',
        'semester_2_start', 'semester_2_end', 'semester_2_closed_at',
        'semester_3_start', 'semester_3_end', 'semester_3_closed_at',
        'semester_4_start', 'semester_4_end', 'semester_4_closed_at',
        'semester_5_start', 'semester_5_end', 'semester_5_closed_at',
        'semester_6_start', 'semester_6_end', 'semester_6_closed_at',
        // Chatbot settings
        'chatbot_enabled',
        'chatbot_api_provider',
        'chatbot_api_key',
        'chatbot_model',
        'chatbot_max_tokens',
        'chatbot_temperature',
        'chatbot_system_prompt'
    ];

    protected $casts = [
        'college_start_date' => 'date',
        'current_semester_start_date' => 'date',
        'current_semester_end_date' => 'date',
        'semester_1_start' => 'date', 'semester_1_end' => 'date', 'semester_1_closed_at' => 'datetime',
        'semester_2_start' => 'date', 'semester_2_end' => 'date', 'semester_2_closed_at' => 'datetime',
        'semester_3_start' => 'date', 'semester_3_end' => 'date', 'semester_3_closed_at' => 'datetime',
        'semester_4_start' => 'date', 'semester_4_end' => 'date', 'semester_4_closed_at' => 'datetime',
        'semester_5_start' => 'date', 'semester_5_end' => 'date', 'semester_5_closed_at' => 'datetime',
        'semester_6_start' => 'date', 'semester_6_end' => 'date', 'semester_6_closed_at' => 'datetime',
        'chatbot_enabled' => 'boolean'
    ];

    /**
     * Get the college start date or default to 10 days ago
     */
    public static function getCollegeStartDate()
    {
        $setting = self::first();
        
        if ($setting && $setting->college_start_date) {
            return $setting->college_start_date;
        }
        
        // Default to 10 days ago if no setting exists
        return Carbon::now()->subDays(10)->toDateString();
    }

    /**
     * Set the college start date
     */
    public static function setCollegeStartDate($date)
    {
        $setting = self::firstOrCreate([]);
        $setting->college_start_date = $date;
        $setting->save();
        
        return $setting;
    }

    /**
     * Get current semester information
     */
    public static function getCurrentSemester()
    {
        // First try to get from academic periods
        $currentPeriod = \App\Models\AcademicPeriod::current();
        if ($currentPeriod) {
            // Convert string semester values to integers
            return match($currentPeriod->semester) {
                '1st' => 1,
                '2nd' => 2,
                '3rd' => 3,
                'summer' => 4,
                default => (int) $currentPeriod->semester // fallback for numeric strings
            };
        }
        
        // Fallback to settings table for backward compatibility
        $setting = self::first();
        return $setting ? $setting->current_semester : 1;
    }

    /**
     * Get current year based on current semester
     */
    public static function getCurrentYear()
    {
        // First try to get from academic periods
        $currentPeriod = \App\Models\AcademicPeriod::current();
        if ($currentPeriod) {
            return $currentPeriod->academic_year;
        }
        
        // Fallback to current year for backward compatibility
        return now()->year;
    }

    /**
     * Get current semester start date
     */
    public static function getCurrentSemesterStartDate()
    {
        // First try to get from academic periods
        $currentPeriod = \App\Models\AcademicPeriod::current();
        if ($currentPeriod && $currentPeriod->start_date) {
            return $currentPeriod->start_date;
        }
        
        // Fallback to settings table for backward compatibility
        $setting = self::first();
        return $setting?->current_semester_start_date;
    }

    /**
     * Get current semester end date
     */
    public static function getCurrentSemesterEndDate()
    {
        // First try to get from academic periods
        $currentPeriod = \App\Models\AcademicPeriod::current();
        if ($currentPeriod && $currentPeriod->end_date) {
            return $currentPeriod->end_date;
        }
        
        // Fallback to settings table for backward compatibility
        $setting = self::first();
        return $setting?->current_semester_end_date;
    }

    /**
     * Get current semester dates
     */
    public static function getCurrentSemesterDates()
    {
        $setting = self::first();
        return [
            'start' => $setting?->current_semester_start_date,
            'end' => $setting?->current_semester_end_date
        ];
    }

    /**
     * Get student's current year based on semester
     */
    public static function getStudentYear($semester = null)
    {
        $semester = $semester ?? self::getCurrentSemester();
        return match($semester) {
            1, 2 => 1,    // Year 1
            3, 4 => 2,    // Year 2  
            5, 6 => 3     // Year 3
        };
    }

    /**
     * Get semester history for a specific semester
     */
    public static function getSemesterHistory($semesterNumber)
    {
        $setting = self::first();
        if (!$setting) return null;

        return [
            'start' => $setting->{"semester_{$semesterNumber}_start"},
            'end' => $setting->{"semester_{$semesterNumber}_end"},
            'closed_at' => $setting->{"semester_{$semesterNumber}_closed_at"}
        ];
    }

    /**
     * Update current semester
     */
    public static function updateCurrentSemester($semester, $startDate, $endDate)
    {
        $setting = self::firstOrCreate([]);
        $setting->current_semester = $semester;
        $setting->current_semester_start_date = $startDate;
        $setting->current_semester_end_date = $endDate;
        $setting->save();
        
        return $setting;
    }

    /**
     * Close current semester and archive data
     */
    public static function closeCurrentSemester()
    {
        $setting = self::firstOrCreate([]);
        $currentSemester = $setting->current_semester;
        
        // Update semester history
        $setting->{"semester_{$currentSemester}_start"} = $setting->current_semester_start_date;
        $setting->{"semester_{$currentSemester}_end"} = $setting->current_semester_end_date;
        $setting->{"semester_{$currentSemester}_closed_at"} = now();
        
        // Move to next semester (max 6)
        if ($currentSemester < 6) {
            $setting->current_semester = $currentSemester + 1;
            $setting->current_semester_start_date = null;
            $setting->current_semester_end_date = null;
        }
        
        $setting->save();
        
        return $setting;
    }
}
