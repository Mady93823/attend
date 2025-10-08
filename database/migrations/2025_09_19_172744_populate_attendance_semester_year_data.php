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
        // Get all attendance records that don't have semester/year set
        $attendances = DB::table('attendances')
            ->whereNull('semester')
            ->orWhereNull('year')
            ->get();

        foreach ($attendances as $attendance) {
            $attendanceDate = Carbon::parse($attendance->date);
            
            // Determine semester and year based on date
            // This is a basic logic - you may need to adjust based on your academic calendar
            $year = $attendanceDate->year;
            
            // Basic semester calculation (adjust as needed):
            // Semester 1: January-February
            // Semester 2: March-April  
            // Semester 3: May-June
            // Semester 4: July-August
            // Semester 5: September-October
            // Semester 6: November-December
            $month = $attendanceDate->month;
            $semester = match(true) {
                $month >= 1 && $month <= 2 => 1,
                $month >= 3 && $month <= 4 => 2,
                $month >= 5 && $month <= 6 => 3,
                $month >= 7 && $month <= 8 => 4,
                $month >= 9 && $month <= 10 => 5,
                $month >= 11 && $month <= 12 => 6,
                default => 1
            };

            // Update the attendance record
            DB::table('attendances')
                ->where('id', $attendance->id)
                ->update([
                    'semester' => $semester,
                    'year' => $year,
                    'updated_at' => now()
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reset semester and year fields to null
        DB::table('attendances')->update([
            'semester' => null,
            'year' => null
        ]);
    }
};
