<?php

namespace App\Console;

use App\Jobs\EndPropertyPromotion;
use App\Jobs\OffersSmsReminder;
use App\Models\Property;
use App\Jobs\ProcessLeads;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        
        $schedule->job(new ProcessLeads)->everySixHours()->appendOutputTo(storage_path('logs/scheduler.log'));
        $schedule->job(new OffersSmsReminder)->everySixHours()->appendOutputTo(storage_path('logs/scheduler.log'));

        // Koniec promocji, których data zakończenia minęła
        $schedule->call(function () {
            Property::where('highlighted', 1)
                ->whereNotNull('promotion_end_date')
                ->whereDate('promotion_end_date', '<', today())
                ->pluck('id')
                ->each(fn ($id) => EndPropertyPromotion::dispatchSync($id));
        })->dailyAt('00:05');

    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
