<?php

namespace App\Providers;

use App\Jobs\SendDailySalesReport;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schedule;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Schedule daily sales report to run every evening at 8 PM
        Schedule::call(function () {
            SendDailySalesReport::dispatch();
        })->dailyAt('20:00');
    }
}
