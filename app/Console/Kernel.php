<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // Generate operational schedule slots daily at midnight (00:00)
        $schedule->command('slots:generate --days=60')->dailyAt('00:00');

        // Check and expire pending bookings that exceeded 24 hours every hour
        $schedule->command('bookings:expire-pending')->hourly();

        // Cleanup orphan or unlinked payment proofs weekly on Sunday at 02:00
        $schedule->command('proofs:cleanup --days=7')->weeklyOn(0, '02:00');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
