<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Generate jadwal aktivitas setiap hari pukul 2 pagi
        $schedule->command('jadwal:generate')
            ->dailyAt('02:00')
            ->withoutOverlapping()
            ->onOneServer();

        // Optional: Cleanup old completed schedules (lebih dari 6 bulan)
        // Uncomment jika diperlukan
        // $schedule->command('jadwal:cleanup')->monthlyOn(1, '03:00');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
