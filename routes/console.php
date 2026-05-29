<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('waitlist:process')->everyFifteenMinutes();
Schedule::command('borrows:process-overdue')->dailyAt('00:00')->timezone('Asia/Jakarta');