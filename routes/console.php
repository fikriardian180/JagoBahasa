<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('lessons:purge-expired')->everyMinute()->withoutOverlapping();