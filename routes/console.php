<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

use Illuminate\Support\Facades\Schedule;
use Illuminate\Foundation\Console\ClosureCommand;

Artisan::command('inspire', function () {
    /** @var ClosureCommand $this */
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Schedule::call(function () {
    Log::info('Scheduled task executed!');
})->everyMinute();

Schedule::command('tasks:mark-overdue')->everyMinute();
Schedule::command('generate:recurring-projects')->everyMinute();
Schedule::command('tasks:generate-recurring')->everyMinute();
Schedule::command('projects:update-status')->everyMinute();