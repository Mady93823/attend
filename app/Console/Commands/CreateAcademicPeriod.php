<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\AcademicPeriod;
use App\Services\AcademicProgressionService;
use Carbon\Carbon;

class CreateAcademicPeriod extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'academic:create-period 
                            {name : Name of the academic period}
                            {start-date : Start date (YYYY-MM-DD)}
                            {end-date : End date (YYYY-MM-DD)}
                            {--code= : Custom code for the period}
                            {--description= : Description of the period}
                            {--set-current : Set this period as current}
                            {--auto-upgrade : Automatically upgrade student batches}
                            {--dry-run : Show what would happen without making changes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new academic period and optionally upgrade student batches';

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
        $this->info('📅 Academic Period Creation System');
        $this->info('=================================');

        $name = $this->argument('name');
        $startDate = $this->argument('start-date');
        $endDate = $this->argument('end-date');
        $code = $this->option('code');
        $description = $this->option('description');
        $setCurrent = $this->option('set-current');
        $autoUpgrade = $this->option('auto-upgrade');
        $dryRun = $this->option('dry-run');

        if ($dryRun) {
            $this->warn('🔍 DRY RUN MODE - No changes will be made');
            $this->line('');
        }

        // Validate dates
        try {
            $startDateCarbon = Carbon::createFromFormat('Y-m-d', $startDate);
            $endDateCarbon = Carbon::createFromFormat('Y-m-d', $endDate);
        } catch (\Exception $e) {
            $this->error('❌ Invalid date format. Please use YYYY-MM-DD format.');
            return 1;
        }

        if ($startDateCarbon->gte($endDateCarbon)) {
            $this->error('❌ Start date must be before end date.');
            return 1;
        }

        // Check for overlapping periods
        $overlapping = AcademicPeriod::where(function ($query) use ($startDateCarbon, $endDateCarbon) {
            $query->whereBetween('start_date', [$startDateCarbon, $endDateCarbon])
                  ->orWhereBetween('end_date', [$startDateCarbon, $endDateCarbon])
                  ->orWhere(function ($q) use ($startDateCarbon, $endDateCarbon) {
                      $q->where('start_date', '<=', $startDateCarbon)
                        ->where('end_date', '>=', $endDateCarbon);
                  });
        })->first();

        if ($overlapping) {
            $this->warn("⚠️  Warning: This period overlaps with existing period '{$overlapping->name}' ({$overlapping->start_date} to {$overlapping->end_date})");
            if (!$this->confirm('Do you want to continue?')) {
                $this->info('❌ Operation cancelled.');
                return 0;
            }
        }

        // Generate code if not provided
        if (!$code) {
            $year = $startDateCarbon->year;
            $semester = $startDateCarbon->month >= 7 ? 1 : 2;
            $code = "AY{$year}S{$semester}";
        }

        // Display what will be created
        $this->info('📋 Academic Period Details:');
        $this->table(
            ['Field', 'Value'],
            [
                ['Name', $name],
                ['Code', $code],
                ['Start Date', $startDateCarbon->format('Y-m-d')],
                ['End Date', $endDateCarbon->format('Y-m-d')],
                ['Duration', $startDateCarbon->diffInDays($endDateCarbon) . ' days'],
                ['Description', $description ?: 'N/A'],
                ['Set as Current', $setCurrent ? 'Yes' : 'No'],
                ['Auto Upgrade Batches', $autoUpgrade ? 'Yes' : 'No'],
            ]
        );

        if ($dryRun) {
            $this->info('🔍 This is what would be created in a real run.');
            if ($autoUpgrade) {
                $this->info('🔍 Student batches would also be upgraded automatically.');
            }
            return 0;
        }

        if (!$this->confirm('Do you want to create this academic period?')) {
            $this->info('❌ Operation cancelled.');
            return 0;
        }

        try {
            // Create the academic period
            $this->info('🚀 Creating academic period...');

            if ($setCurrent) {
                // Unset current period
                AcademicPeriod::where('is_current', true)->update(['is_current' => false]);
            }

            $period = AcademicPeriod::create([
                'name' => $name,
                'code' => $code,
                'start_date' => $startDateCarbon,
                'end_date' => $endDateCarbon,
                'description' => $description,
                'is_current' => $setCurrent,
                'is_active' => true,
            ]);

            $this->info("✅ Academic period '{$name}' created successfully!");
            $this->info("   ID: {$period->id}");
            $this->info("   Code: {$period->code}");

            // Auto upgrade batches if requested
            if ($autoUpgrade) {
                $this->line('');
                $this->info('🔄 Starting automatic batch upgrade...');
                
                $upgradeResults = $this->progressionService->upgradeBatchesForNewPeriod($period);
                
                $this->info('📦 Batch Upgrade Results:');
                $this->info("   ✅ Students upgraded: {$upgradeResults['upgraded']}");
                $this->info("   🆕 New batches created: {$upgradeResults['new_batches_created']}");

                if (!empty($upgradeResults['errors'])) {
                    $this->error("   ❌ Errors: " . count($upgradeResults['errors']));
                    foreach ($upgradeResults['errors'] as $error) {
                        $this->error("      • {$error}");
                    }
                }

                if (!empty($upgradeResults['details'])) {
                    $this->line('');
                    $this->info('📋 Upgrade Details:');
                    foreach (array_slice($upgradeResults['details'], 0, 10) as $detail) {
                        $this->line("   • {$detail}");
                    }
                    
                    if (count($upgradeResults['details']) > 10) {
                        $remaining = count($upgradeResults['details']) - 10;
                        $this->line("   ... and {$remaining} more changes");
                    }
                }
            }

            $this->line('');
            $this->info('🎉 Academic period creation completed successfully!');

            // Show next steps
            $this->line('');
            $this->info('📝 Next Steps:');
            $this->line('   • Review the created batches in the admin panel');
            $this->line('   • Update any custom batch assignments if needed');
            $this->line('   • Verify student enrollments for the new period');
            
            if (!$autoUpgrade) {
                $this->line('   • Run "php artisan students:promote --with-batch-upgrade" to upgrade student batches');
            }

        } catch (\Exception $e) {
            $this->error('❌ Failed to create academic period: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}