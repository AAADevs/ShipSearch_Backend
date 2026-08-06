<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Artisan::command('inspire', function () {
//     $this->comment(Inspiring::quote());
// })->purpose('Display an inspiring quote')->hourly();

// Schedule::command('cron:verify-companies')->everyMinute();
Schedule::command('auth:clear-resets')->everyFifteenMinutes();
Schedule::command('otp:clean')->daily();
Schedule::command('app:clear-guest-searches-command')->everyFifteenMinutes();
Schedule::command('disposable:update')->weekly();
Schedule::command('matches:prune-stale')->daily();
Schedule::command('emails:send-reminders')->dailyAt('09:00');
