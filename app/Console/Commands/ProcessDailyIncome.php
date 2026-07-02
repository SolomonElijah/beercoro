<?php

namespace App\Console\Commands;

use App\Services\IncomeService;
use Illuminate\Console\Command;

class ProcessDailyIncome extends Command
{
    protected $signature   = 'income:process {--dry-run : Show what would be credited without doing it}';
    protected $description = 'Credit daily income to all active package holders';

    public function handle(IncomeService $service): int
    {
        $this->info('Processing daily income...');

        $dryRun = (bool) $this->option('dry-run');

        if ($dryRun) {
            $this->warn('DRY RUN mode - no changes will be made');
        }

        $results = $service->processAllDailyIncome($dryRun);

        $this->table(
            ['Status', 'Count'],
            collect($results)->map(fn($count, $status) => [ucfirst($status), $count])->toArray()
        );

        $this->info('Daily income processing complete.');
        return self::SUCCESS;
    }
}
