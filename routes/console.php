<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('lottery:sync-latest')->hourly();
Schedule::command('lottery:check-prizes')->hourly();
