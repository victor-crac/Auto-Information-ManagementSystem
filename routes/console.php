<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule tasks
Schedule::command('send:renewal-notices')->yearlyOn(1, 1, '08:00'); // First quarter
Schedule::command('send:renewal-notices')->yearlyOn(4, 1, '08:00'); // Second quarter
Schedule::command('send:renewal-notices')->yearlyOn(7, 1, '08:00'); // Third quarter