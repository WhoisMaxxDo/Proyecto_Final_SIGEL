<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Jobs\RevisarPrestamosAtrasados;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::job(new RevisarPrestamosAtrasados())
    ->dailyAt('08:00')
    ->timezone('America/Costa_Rica');