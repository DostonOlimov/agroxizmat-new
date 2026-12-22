<?php

use Illuminate\Support\Facades\Schedule;

// Serverda bitta cron yetarli: * * * * * php artisan schedule:run
// Alohida navbat xizmati (supervisor) bo'lmagani uchun xatlar shu yerdan yuboriladi.
Schedule::command('queue:work --stop-when-empty --max-time=50 --tries=3')->everyMinute()->withoutOverlapping(5);

Schedule::command('backup:clean')->dailyAt('01:30');
Schedule::command('backup:run --only-db')->days([1, 2, 3, 4, 5, 6])->at('02:00');
Schedule::command('backup:run')->sundays()->at('02:00');
Schedule::command('backup:monitor')->dailyAt('08:00');

Schedule::command('activitylog:clean --force')->weekly();
Schedule::command('queue:prune-failed --hours=720')->weekly();
