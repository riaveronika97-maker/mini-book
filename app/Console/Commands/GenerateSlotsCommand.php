<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SlotGeneratorService;

class GenerateSlotsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'slots:generate {--days=60 : Number of days ahead to generate slots}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate operational schedule slots safely (idempotent) for upcoming days.';

    /**
     * Execute the console command.
     *
     * @param SlotGeneratorService $generator
     * @return int
     */
    public function handle(SlotGeneratorService $generator)
    {
        $days = (int) $this->option('days');
        $this->info("Generating operational slots for the next {$days} days...");

        $count = $generator->generate($days);

        $this->info("Successfully generated/ensured {$count} schedule slots.");

        return Command::SUCCESS;
    }
}
