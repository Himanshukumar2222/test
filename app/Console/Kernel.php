<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Storage;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        $schedule->call(function () {
            collect(Storage::allFiles('temp'))
                ->filter(fn ($path) => Storage::lastModified($path) < now()->subHour()->timestamp)
                ->each(fn ($path) => Storage::delete($path));
        })->hourly();
    }
}
