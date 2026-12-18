<?php

namespace App\Console\Commands;

use App\Models\ScheduledTransfer;
use Illuminate\Console\Command;

class ProcessScheduledTransfers extends Command
{
    protected $signature = 'scheduled-transfers:process';
    protected $description = 'Process scheduled transfers that are due today or earlier';

    public function handle(): int
    {
        $dueTransfers = ScheduledTransfer::where('status', 'ACTIVE')
            ->whereDate('next_execution_date', '<=', today())
            ->orderBy('next_execution_date')
            ->get();

        $processed = 0;
        $skipped = 0;

        foreach ($dueTransfers as $transfer) {
            if ($transfer->executeTransfer()) {
                $processed++;
                $this->info("Processed scheduled transfer #{$transfer->id}");
            } else {
                $skipped++;
                $this->warn("Skipped scheduled transfer #{$transfer->id}: no active account or insufficient balance.");
            }
        }

        $this->info("Finished. Processed: {$processed}; skipped: {$skipped}.");

        return self::SUCCESS;
    }
}
