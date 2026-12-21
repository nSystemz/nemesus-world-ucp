<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

// Jeden Tag um 01:00 Uhr: Logs loeschen, die aelter als 31 Tage sind (benoetigt den Cronjob "php artisan schedule:run")
Schedule::call(function () {
    $grenze = now()->subDays(31)->timestamp;
    DB::table('adminlogs')->where('timestamp', '<', $grenze)->delete();
    DB::table('logs')->where('timestamp', '<', $grenze)->delete();
})->name('logs-aufraeumen')->dailyAt('01:00');
