<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Scheduler
|--------------------------------------------------------------------------
| Di server cukup satu cron: * * * * * cd /path/ke/project && php artisan schedule:run >> /dev/null 2>&1
| Isi jadwal sengaja hanya dua: backup harian dan pembersihan log lama.
*/

Schedule::command('antaraya:backup')
    ->dailyAt(config('backup.schedule_time'))
    ->timezone(config('backup.schedule_timezone'))
    ->withoutOverlapping();

Schedule::command('antaraya:prune-logs')
    ->dailyAt('02:30')
    ->timezone(config('backup.schedule_timezone'));
