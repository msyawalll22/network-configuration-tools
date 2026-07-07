<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Log;

class Kernel extends ConsoleKernel
{
    /**
     * Register the commands for your application.
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        $this->commands([
            \App\Console\Commands\ShowLdapUserGroups::class,
            \App\Console\Commands\SyncLdapUsers::class, // ✅ Ensure your sync command is registered too
        ]);
    }

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule)
    {
        // 🧪 Run the LDAP sync command every minute
        $schedule->command('ldap:sync-users')->everyMinute();

        // 🧪 Log something every minute to confirm scheduler is active
        $schedule->call(function () {
            Log::info('✅ Laravel scheduler test log at ' . now());
        })->everyMinute();
    }
}
