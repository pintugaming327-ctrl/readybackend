<?php

namespace App\Console;

use App\Console\Commands\Backup;
use App\Console\Commands\SendDailyMailReportingOfficer;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\DB;
/**
 * Class Kernel.
 */
class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        Backup::class,
        \Laravel\Horizon\Console\ClearCommand::class,
        \App\Console\Commands\SendDailyMailReportingOfficer::class,
        SendDailyMailReportingOfficer::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        if(config('app.env') == 'local')
        {
            $schedule->command('telescope:prune')->daily();
        }

        if(config('backup_schedule') == 1){
            $schedule->command(Backup::class)->daily();
        }elseif(config('backup_schedule') == 2){
            $schedule->command(Backup::class)->weekly();

        }elseif(config('backup_schedule') == 3){
            $schedule->command(Backup::class)->monthly();
        }

        #fetch data from OAD and update tables at 2am everyday
        $schedule->command('datasync:sync')->cron("0 2 * * * ");

          $schedule->command('financial-year:generate')->yearlyOn(4, 1, '00:10');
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
