<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        \App\Console\Commands\SendScheduleWarning::class,
        \App\Console\Commands\SendDeadlineWarnings::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        /**
         * Early Warning System:
         * Kirim email 2 hari sebelum schedule end_date
         */
        $schedule->command('schedule:check-warning')->dailyAt('09:00');
        $schedule->command('deadline:check')->dailyAt('09:10');

        // Jika sudah ada command lain, taruh di sini...
        // $schedule->command('report:generate')->daily();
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
