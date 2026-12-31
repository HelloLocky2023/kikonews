<?php

use Illuminate\Support\Facades\Schedule;

// Auxiliary Python automation runs from the server crontab (see README).
// Laravel scheduler keeps a light daily cache warm-up only.
Schedule::command('kikonews:refresh-stats')->dailyAt('03:10');
