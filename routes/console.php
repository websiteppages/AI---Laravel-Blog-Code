<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Every Monday morning 9 AM
Schedule::command('digest:weekly')
         ->weeklyOn(1, '9:00')
         ->timezone('Asia/Kolkata');

    //Terminal-ல் manually run செய்ய:
    //php artisan digest:weekly
