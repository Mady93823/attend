<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AcademicProgressionService;
use App\Models\AcademicPeriod;

class PromoteStudents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'students:promote 
                            {--dry-run : Show what would be promoted without making changes}
                            {--with-batch-upgrade : Also upgrade batches to new academic period}
                            {--period= : Specific academic period ID for batch upgrade}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Promote eligible students to the next semester and optionally upgrade their batches';

    /**
     * The academic progression service.
     *
     * @var AcademicProgressionService
     */
    protected $progressionService;

    /**
     * Create a new command instance.
     *
     * @param AcademicProgressionService $progressionService
     */
    public function __construct(AcademicProgressionService $progressionService)
    {
        parent::__construct();
        $this->progressionService = $progressionService;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('🎓 Student Promotion System');
        $this->info('==========================');

        $dryRun = $this->option('dry-run');
        $withBatchUpgrade = $this->option('with-batch-upgrade');
        $periodId = $this->option('period');

        if ($dryRun) {
            $this->warn('🔍 DRY RUN MODE - No changes will be made');
            $this->line('');
        }

        // Get eligible students
        $eligibleStudents = $this->progressionService->getEligibleStudentsForPromotion();
        
        if ($eligibleStudents->isEmpty()) {
            $this->info('✅ No students are eligible for promotion at this time.');
            return 0;
        }

        $this->info("📊 Found {$eligibleStudents->count()} students eligible for promotion:");
        $this->line('');

        // Display eligible students
        $headers = ['ID', 'Name', 'Department', 'Current Sem', 'Next Sem', 'Joined Year'];
        $rows = [];

        foreach ($eligibleStudents as $student) {
            $nextSemester = min($student->calculateCurrentSemester(), 8);
            $rows[] = [
                $student->id,
                $student->name,
                $student->department->name ?? 'N/A',
                $student->current_semester,
                $nextSemester,
                $student->joined_year
            ];
        }

        $this->table($headers, $rows);

        if ($dryRun) {
            $this->info('🔍 This is what would happen in a real run.');
            return 0;
        }

        // Confirm before proceeding
        if (!$this->confirm('Do you want to proceed with the promotion?')) {
            $this->info('❌ Operation cancelled.');
            return 0;
        }

        $this->info('🚀 Starting promotion process...');
        $this->line('');

        // Handle academic period for batch upgrade
        $academicPeriod = null;
        if ($withBatchUpgrade) {
            if ($periodId) {
                $academicPeriod = AcademicPeriod::find($periodId);
                if (!$academicPeriod) {
                    $this->error("❌ Academic period with ID {$periodId} not found.");
                    return 1;
                }
            } else {
                $academicPeriod = AcademicPeriod::where('is_current', true)->first();
                if (!$academicPeriod) {
                    $this->error('❌ No current academic period found. Please specify --period option.');
                    return 1;
                }
            }
            
            $this->info("📅 Using academic period: {$academicPeriod->name}");
            $this->line('');
        }

        // Perform promotion
        if ($withBatchUpgrade && $academicPeriod) {
            $results = $this->progressionService->performCompleteProgression($academicPeriod);
            $this->displayCompleteResults($results);
        } else {
            $results = $this->progressionService->promoteStudentsToNextSemester();
            $this->displayPromotionResults($results);
        }

        return 0;
    }

    /**
     * Display promotion results.
     *
     * @param array $results
     */
    private function displayPromotionResults(array $results)
    {
        $this->info('📈 Promotion Results:');
        $this->info("✅ Students promoted: {$results['promoted']}");
        $this->info("🎓 Students graduated: {$results['graduated']}");
        
        if (!empty($results['errors'])) {
            $this->error("❌ Errors encountered: " . count($results['errors']));
            foreach ($results['errors'] as $error) {
                $this->error("   • {$error}");
            }
        }

        if (!empty($results['details'])) {
            $this->line('');
            $this->info('📋 Detailed Results:');
            foreach ($results['details'] as $detail) {
                $this->line("   • {$detail}");
            }
        }
    }

    /**
     * Display complete progression results.
     *
     * @param array $results
     */
    private function displayCompleteResults(array $results)
    {
        $this->info('🎯 Complete Academic Progression Results:');
        $this->line('');

        // Semester promotion results
        $semesterResults = $results['semester_promotion'];
        $this->info('📈 Semester Promotion:');
        $this->info("   ✅ Students promoted: {$semesterResults['promoted']}");
        $this->info("   🎓 Students graduated: {$semesterResults['graduated']}");

        // Batch upgrade results
        if (isset($results['batch_upgrade'])) {
            $batchResults = $results['batch_upgrade'];
            $this->line('');
            $this->info('📦 Batch Upgrade:');
            $this->info("   ✅ Students upgraded: {$batchResults['upgraded']}");
            $this->info("   🆕 New batches created: {$batchResults['new_batches_created']}");
        }

        $this->line('');
        $this->info("🎯 Total students affected: {$results['total_affected_students']}");

        // Display errors if any
        $allErrors = array_merge(
            $semesterResults['errors'] ?? [],
            $results['batch_upgrade']['errors'] ?? []
        );

        if (!empty($allErrors)) {
            $this->line('');
            $this->error("❌ Errors encountered: " . count($allErrors));
            foreach ($allErrors as $error) {
                $this->error("   • {$error}");
            }
        }
    }
}