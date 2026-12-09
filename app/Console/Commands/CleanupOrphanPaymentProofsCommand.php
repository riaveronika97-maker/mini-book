<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class CleanupOrphanPaymentProofsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'proofs:cleanup {--days=7 : Age threshold in days for unlinked proofs}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cleanup orphan or expired payment proof files that are no longer linked to any booking.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting cleanup of orphan payment proof files...');

        $disk = Storage::disk('private');
        $files = $disk->allFiles('payment_proofs');

        if (empty($files)) {
            $this->info('No payment proof files found in storage.');
            return Command::SUCCESS;
        }

        // Get all currently referenced payment proof paths in database
        $activeProofs = Booking::whereNotNull('payment_proof')
            ->pluck('payment_proof')
            ->toArray();

        $deletedCount = 0;
        $daysThreshold = (int) $this->option('days');
        $cutoffTime = Carbon::now()->subDays($daysThreshold);

        foreach ($files as $file) {
            // Check if file is referenced by any booking in DB
            if (in_array($file, $activeProofs)) {
                continue;
            }

            // If not referenced in DB, check its last modified time to prevent deleting very recent uploads in flight
            $lastModified = Carbon::createFromTimestamp($disk->lastModified($file));

            if ($lastModified->lessThan($cutoffTime)) {
                $disk->delete($file);
                $deletedCount++;
                $this->line("Deleted orphan proof file: {$file}");
            }
        }

        $this->info("Successfully cleaned up {$deletedCount} orphan/expired payment proof file(s).");

        return Command::SUCCESS;
    }
}
