<?php

use App\Jobs\ProcessSleepingPets;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Schedule::call(function () {
    ProcessSleepingPets::dispatchSync();
})
->everyMinute()
->name('ProcessSleepingPets')
->withoutOverlapping();



Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
