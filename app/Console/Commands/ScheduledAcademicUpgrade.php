<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\AcademicPeriod;
use App\Services\AcademicProgressionService;
use Carbon\Carbon;

class ScheduledAcademicUpgrade extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'academic:scheduled-upgrade 
                            {--check-only : Only check what would be upgraded without making changes}
                            {--force : Force upgrade even if no current period is set}
                            {--notify= : Email address to send upgrade report to}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically upgrade students based on current academic period and semester progression';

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
        $this->info('🔄 Scheduled Academic Upgrade System');
        $this->info('===================================');

        $checkOnly = $this->option('check-only');
        $force = $this->option('force');
        $notifyEmail = $this->option('notify');

        if ($checkOnly) {
            $this->warn('🔍 CHECK-ONLY MODE - No changes will be made');
            $this->line('');
        }

        // Get current academic period
        $currentPeriod = AcademicPeriod::current();
        
        if (!$currentPeriod && !$force) {
            $this->error('❌ No current academic period is set.');
            $this->line('   Use --force to proceed anyway or set a current academic period first.');
            return 1;
        }

        if (!$currentPeriod) {
            $this->warn('⚠️  No current academic period set, but proceeding due to --force flag.');
            // Use the most recent active period
            $currentPeriod = AcademicPeriod::where('is_active', true)
                                         ->orderBy('start_date', 'desc')
                                         ->first();
            
            if (!$currentPeriod) {
                $this->error('❌ No active academic periods found.');
                return 1;
            }
        }

        $this->info("📅 Current Academic Period: {$currentPeriod->period_name}");
        $this->info("   Academic Year: {$currentPeriod->academic_year}");
        $this->info("   Semester: {$currentPeriod->semester}");
        $this->info("   Period: {$currentPeriod->start_date->format('M d, Y')} - {$currentPeriod->end_date->format('M d, Y')}");
        $this->line('');

        // Check if we're in an active period
        if (!$currentPeriod->isCurrentlyActive() && !$force) {
            $this->warn('⚠️  Current period is not within its active date range.');
            $this->line("   Current date: " . Carbon::now()->format('M d, Y'));
            $this->line("   Period dates: {$currentPeriod->start_date->format('M d, Y')} - {$currentPeriod->end_date->format('M d, Y')}");
            
            if (!$this->confirm('Do you want to proceed anyway?')) {
                $this->info('❌ Operation cancelled.');
                return 0;
            }
        }

        $upgradeResults = [];

        try {
            // 1. Promote students to next semester
            $this->info('🎓 Checking semester progressions...');
            
            if (!$checkOnly) {
                $semesterResults = $this->progressionService->promoteStudentsToNextSemester();
                $upgradeResults['semester'] = $semesterResults;
                
                $this->info("   ✅ Students promoted: {$semesterResults['promoted']}");
                $this->info("   🎓 Students graduated: {$semesterResults['graduated']}");
                
                if (!empty($semesterResults['errors'])) {
                    $this->error("   ❌ Errors: " . count($semesterResults['errors']));
                }
            } else {
                // In check-only mode, just count what would be upgraded
                $studentsToPromote = $this->progressionService->getStudentsEligibleForPromotion();
                $this->info("   📊 Students eligible for promotion: " . $studentsToPromote->count());
            }

            // 2. Update academic period associations
            $this->info('📦 Checking batch upgrades...');
            
            if (!$checkOnly) {
                $batchResults = $this->progressionService->upgradeBatchesForNewPeriod($currentPeriod);
                $upgradeResults['batches'] = $batchResults;
                
                $this->info("   ✅ Students upgraded: {$batchResults['upgraded']}");
                $this->info("   🆕 New batches created: {$batchResults['new_batches_created']}");
                
                if (!empty($batchResults['errors'])) {
                    $this->error("   ❌ Errors: " . count($batchResults['errors']));
                }
            } else {
                // In check-only mode, analyze what would happen
                $this->info("   📊 This would update student batch associations for the current period");
            }

            // 3. Generate summary report
            $this->line('');
            $this->info('📋 Upgrade Summary');
            $this->info('=================');

            if (!$checkOnly) {
                $totalPromoted = ($upgradeResults['semester']['promoted'] ?? 0);
                $totalGraduated = ($upgradeResults['semester']['graduated'] ?? 0);
                $totalBatchUpgrades = ($upgradeResults['batches']['upgraded'] ?? 0);
                $totalNewBatches = ($upgradeResults['batches']['new_batches_created'] ?? 0);
                $totalErrors = count($upgradeResults['semester']['errors'] ?? []) + 
                              count($upgradeResults['batches']['errors'] ?? []);

                $this->table(
                    ['Metric', 'Count'],
                    [
                        ['Students Promoted to Next Semester', $totalPromoted],
                        ['Students Graduated', $totalGraduated],
                        ['Students with Batch Updates', $totalBatchUpgrades],
                        ['New Batches Created', $totalNewBatches],
                        ['Total Errors', $totalErrors],
                    ]
                );

                // Show detailed errors if any
                if ($totalErrors > 0) {
                    $this->line('');
                    $this->error('❌ Detailed Errors:');
                    
                    foreach (($upgradeResults['semester']['errors'] ?? []) as $error) {
                        $this->error("   Semester: {$error}");
                    }
                    
                    foreach (($upgradeResults['batches']['errors'] ?? []) as $error) {
                        $this->error("   Batch: {$error}");
                    }
                }

                $this->line('');
                $this->info('✅ Scheduled academic upgrade completed successfully!');
                
                // Send notification email if requested
                if ($notifyEmail) {
                    $this->sendUpgradeNotification($notifyEmail, $upgradeResults, $currentPeriod);
                }
                
            } else {
                $this->info('🔍 Check completed. Run without --check-only to perform actual upgrades.');
            }

        } catch (\Exception $e) {
            $this->error('❌ Upgrade failed: ' . $e->getMessage());
            
            if ($notifyEmail) {
                $this->sendErrorNotification($notifyEmail, $e, $currentPeriod);
            }
            
            return 1;
        }

        return 0;
    }

    /**
     * Send upgrade notification email.
     *
     * @param string $email
     * @param array $results
     * @param AcademicPeriod $period
     */
    private function sendUpgradeNotification($email, $results, $period)
    {
        // This is a placeholder for email notification
        // You would implement actual email sending here
        $this->info("📧 Upgrade notification would be sent to: {$email}");
    }

    /**
     * Send error notification email.
     *
     * @param string $email
     * @param \Exception $error
     * @param AcademicPeriod|null $period
     */
    private function sendErrorNotification($email, $error, $period)
    {
        // This is a placeholder for error notification
        // You would implement actual email sending here
        $this->error("📧 Error notification would be sent to: {$email}");
    }
}