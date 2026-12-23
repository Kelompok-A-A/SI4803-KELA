
<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Community Chronicler: crawling berita setiap 1 jam
Schedule::command('news:crawl')
    ->hourly()
    ->withoutOverlapping();
