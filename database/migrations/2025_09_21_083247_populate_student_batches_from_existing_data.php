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
        // First, get all unique years from existing students
        $studentYears = DB::table('students')
            ->select('year')
            ->distinct()
            ->whereNotNull('year')
            ->orderBy('year')
            ->pluck('year');

        foreach ($studentYears as $year) {
            // Create a batch for each year
            $batchId = DB::table('student_batches')->insertGetId([
                'batch_name' => "Batch {$year}",
                'admission_year' => $year,
                'duration_years' => 4, // Default 4-year program
                'start_date' => Carbon::create($year, 9, 1), // Assuming September start
                'expected_graduation_date' => Carbon::create($year + 4, 6, 30), // June graduation
                'status' => $this->determineBatchStatus($year),
                'description' => "Automatically created batch for students admitted in {$year}",
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Update all students with this year to belong to this batch
            DB::table('students')
                ->where('year', $year)
                ->update(['batch_id' => $batchId]);
        }

        // Handle students without a year (set them to a default batch)
        $studentsWithoutYear = DB::table('students')
            ->whereNull('year')
            ->orWhere('year', '')
            ->count();

        if ($studentsWithoutYear > 0) {
            $currentYear = Carbon::now()->year;
            $defaultBatchId = DB::table('student_batches')->insertGetId([
                'batch_name' => "Legacy Batch",
                'admission_year' => $currentYear - 2, // Assume they're in their 3rd year
                'duration_years' => 4,
                'start_date' => Carbon::create($currentYear - 2, 9, 1),
                'expected_graduation_date' => Carbon::create($currentYear + 2, 6, 30),
                'status' => 'active',
                'description' => "Default batch for students without specified admission year",
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('students')
                ->where(function($query) {
                    $query->whereNull('year')
                          ->orWhere('year', '');
                })
                ->update(['batch_id' => $defaultBatchId]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove batch_id from students
        DB::table('students')->update(['batch_id' => null]);
        
        // Delete all student batches
        DB::table('student_batches')->delete();
    }

    /**
     * Determine batch status based on admission year
     */
    private function determineBatchStatus($admissionYear): string
    {
        $currentYear = Carbon::now()->year;
        $yearsElapsed = $currentYear - $admissionYear;

        if ($yearsElapsed >= 4) {
            return 'graduated';
        } elseif ($yearsElapsed >= 0) {
            return 'active';
        } else {
            return 'inactive'; // Future batch
        }
    }
};
