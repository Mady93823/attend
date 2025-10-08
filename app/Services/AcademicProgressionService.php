<?php

namespace App\Services;

use App\Models\Student;
use App\Models\AcademicPeriod;
use App\Models\StudentBatch;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AcademicProgressionService
{
    /**
     * Promote all eligible students to the next semester.
     *
     * @return array
     */
    public function promoteStudentsToNextSemester(): array
    {
        $results = [
            'promoted' => 0,
            'graduated' => 0,
            'errors' => [],
            'details' => []
        ];

        try {
            DB::beginTransaction();

            $students = Student::whereNotNull('joined_year')
                              ->whereNotNull('current_semester')
                              ->where('current_semester', '<', 8)
                              ->get();

            foreach ($students as $student) {
                try {
                    if ($student->shouldPromoteToNextSemester()) {
                        $oldSemester = $student->current_semester;
                        $newSemester = $student->calculateCurrentSemester();
                        
                        // Cap at 8 semesters
                        $newSemester = min($newSemester, 8);
                        
                        $student->current_semester = $newSemester;
                        $student->save();

                        if ($newSemester >= 8) {
                            $results['graduated']++;
                            $results['details'][] = "Student {$student->name} (ID: {$student->id}) graduated from semester {$oldSemester}";
                        } else {
                            $results['promoted']++;
                            $results['details'][] = "Student {$student->name} (ID: {$student->id}) promoted from semester {$oldSemester} to {$newSemester}";
                        }
                    }
                } catch (\Exception $e) {
                    $results['errors'][] = "Error promoting student {$student->name} (ID: {$student->id}): " . $e->getMessage();
                    Log::error("Student promotion error", [
                        'student_id' => $student->id,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            DB::commit();
            
            Log::info("Semester promotion completed", $results);
            
        } catch (\Exception $e) {
            DB::rollBack();
            $results['errors'][] = "Transaction failed: " . $e->getMessage();
            Log::error("Semester promotion transaction failed", ['error' => $e->getMessage()]);
        }

        return $results;
    }

    /**
     * Upgrade students to new batches based on academic period changes.
     *
     * @param AcademicPeriod $newPeriod
     * @return array
     */
    public function upgradeBatchesForNewPeriod(AcademicPeriod $newPeriod): array
    {
        $results = [
            'upgraded' => 0,
            'new_batches_created' => 0,
            'errors' => [],
            'details' => []
        ];

        try {
            DB::beginTransaction();

            // Get all students who need batch upgrades
            $students = Student::with(['batch', 'department'])
                              ->whereNotNull('joined_year')
                              ->whereNotNull('current_semester')
                              ->get()
                              ->groupBy('department_id');

            foreach ($students as $departmentId => $departmentStudents) {
                $department = $departmentStudents->first()->department;
                
                // Group by current academic year
                $studentsByYear = $departmentStudents->groupBy(function ($student) {
                    return $student->getCurrentAcademicYear();
                });

                foreach ($studentsByYear as $academicYear => $yearStudents) {
                    try {
                        // Find or create appropriate batch for this year and period
                        $batchName = $this->generateBatchName($department, $academicYear, $newPeriod);
                        
                        $batch = StudentBatch::firstOrCreate([
                            'name' => $batchName,
                            'department_id' => $departmentId,
                            'academic_period_id' => $newPeriod->id,
                        ], [
                            'code' => $this->generateBatchCode($department, $academicYear, $newPeriod),
                            'year' => $academicYear,
                            'description' => "Batch for {$department->name} Year {$academicYear} - {$newPeriod->name}",
                            'is_active' => true,
                        ]);

                        if ($batch->wasRecentlyCreated) {
                            $results['new_batches_created']++;
                            $results['details'][] = "Created new batch: {$batchName}";
                        }

                        // Update students to new batch
                        foreach ($yearStudents as $student) {
                            if ($student->batch_id !== $batch->id) {
                                $oldBatchName = $student->batch ? $student->batch->name : 'No Batch';
                                $student->batch_id = $batch->id;
                                $student->save();
                                
                                $results['upgraded']++;
                                $results['details'][] = "Student {$student->name} moved from '{$oldBatchName}' to '{$batch->name}'";
                            }
                        }

                    } catch (\Exception $e) {
                        $results['errors'][] = "Error upgrading batch for {$department->name} Year {$academicYear}: " . $e->getMessage();
                        Log::error("Batch upgrade error", [
                            'department_id' => $departmentId,
                            'academic_year' => $academicYear,
                            'error' => $e->getMessage()
                        ]);
                    }
                }
            }

            DB::commit();
            
            Log::info("Batch upgrade completed", $results);
            
        } catch (\Exception $e) {
            DB::rollBack();
            $results['errors'][] = "Transaction failed: " . $e->getMessage();
            Log::error("Batch upgrade transaction failed", ['error' => $e->getMessage()]);
        }

        return $results;
    }

    /**
     * Perform complete academic progression (semester + batch upgrade).
     *
     * @param AcademicPeriod|null $newPeriod
     * @return array
     */
    public function performCompleteProgression(?AcademicPeriod $newPeriod = null): array
    {
        $results = [
            'semester_promotion' => [],
            'batch_upgrade' => [],
            'total_affected_students' => 0
        ];

        // Step 1: Promote students to next semester
        $results['semester_promotion'] = $this->promoteStudentsToNextSemester();

        // Step 2: Upgrade batches if new period is provided
        if ($newPeriod) {
            $results['batch_upgrade'] = $this->upgradeBatchesForNewPeriod($newPeriod);
        }

        $results['total_affected_students'] = 
            $results['semester_promotion']['promoted'] + 
            $results['semester_promotion']['graduated'] +
            ($results['batch_upgrade']['upgraded'] ?? 0);

        return $results;
    }

    /**
     * Generate batch name based on department, year, and period.
     *
     * @param $department
     * @param int $academicYear
     * @param AcademicPeriod $period
     * @return string
     */
    private function generateBatchName($department, int $academicYear, AcademicPeriod $period): string
    {
        $departmentCode = strtoupper(substr($department->name, 0, 3));
        return "{$departmentCode} Year {$academicYear} - {$period->name}";
    }

    /**
     * Generate batch code based on department, year, and period.
     *
     * @param $department
     * @param int $academicYear
     * @param AcademicPeriod $period
     * @return string
     */
    private function generateBatchCode($department, int $academicYear, AcademicPeriod $period): string
    {
        $departmentCode = strtoupper(substr($department->name, 0, 3));
        $yearCode = str_pad($academicYear, 2, '0', STR_PAD_LEFT);
        $periodCode = date('y', strtotime($period->start_date));
        
        return "{$departmentCode}{$yearCode}{$periodCode}";
    }

    /**
     * Get students eligible for semester promotion.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getStudentsEligibleForPromotion()
    {
        return Student::whereNotNull('joined_year')
                     ->whereNotNull('current_semester')
                     ->where('current_semester', '<', 8) // Not yet graduated
                     ->get()
                     ->filter(function ($student) {
                         // Check if student should be promoted based on academic progression rules
                         return $student->shouldPromoteToNextSemester();
                     });
    }

    /**
     * Get students who are eligible for promotion.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getEligibleStudentsForPromotion()
    {
        return Student::whereNotNull('joined_year')
                     ->whereNotNull('current_semester')
                     ->where('current_semester', '<', 8)
                     ->get()
                     ->filter(function ($student) {
                         return $student->shouldPromoteToNextSemester();
                     });
    }

    /**
     * Get graduation statistics.
     *
     * @return array
     */
    public function getGraduationStatistics(): array
    {
        $totalStudents = Student::count();
        $graduatedStudents = Student::where('current_semester', '>=', 8)->count();
        $eligibleForPromotion = $this->getEligibleStudentsForPromotion()->count();

        return [
            'total_students' => $totalStudents,
            'graduated_students' => $graduatedStudents,
            'eligible_for_promotion' => $eligibleForPromotion,
            'graduation_rate' => $totalStudents > 0 ? round(($graduatedStudents / $totalStudents) * 100, 2) : 0
        ];
    }
}