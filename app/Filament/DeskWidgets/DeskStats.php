<?php

namespace App\Filament\DeskWidgets;

use App\Models\EmployeeTrackerProductionRecord;
use App\Models\EmployeeTrackerProductionParty;
use App\Models\EmployeeTrackerProductionCash;
use App\Models\EmployeeTrackerProductionCrew;
use App\Models\EmployeeTrackerProductionSupply;
use App\Models\EmployeeTrackerProductionDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Employee Tracker Production', (string) EmployeeTrackerProductionRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Employee Tracker Production', (string) EmployeeTrackerProductionParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live party rows')->color('primary'),            Stat::make('Money · Metrohouse', (string) EmployeeTrackerProductionCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Lagos', (string) EmployeeTrackerProductionCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Employee Tracker Production', (string) EmployeeTrackerProductionSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Metrohouse', (string) EmployeeTrackerProductionDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live diary rows')->color('primary'),
        ];
    }
}
