<?php
use Illuminate\Support\Facades\Schedule;
use App\Console\Commands\ProcessDailyIncome;

Schedule::command(ProcessDailyIncome::class)->dailyAt('00:01');
