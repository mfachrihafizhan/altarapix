<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Lock the "Photo of the Week" every Monday 00:05 (app timezone = Asia/Jakarta).
Schedule::command('weekly:lock')->weeklyOn(1, '00:05');
