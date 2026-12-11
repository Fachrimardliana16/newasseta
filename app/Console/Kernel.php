<?php

namespace App\Console;

use App\Models\InternalFormEvent;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('cash:check-low-balance')->dailyAt('07:15');

        $schedule->call(function (): void {
            InternalFormEvent::query()
                ->where('created_at', '<', now()->subDays(30))
                ->delete();
        })->dailyAt('03:10');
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
