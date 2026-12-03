<?php

namespace App\Filament\DeskWidgets;

use App\Models\DefectTrackerRecord;
use App\Models\DefectTrackerParty;
use App\Models\DefectTrackerCash;
use App\Models\DefectTrackerCrew;
use App\Models\DefectTrackerSupply;
use App\Models\DefectTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Defect Tracker', (string) DefectTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Defect Tracker', (string) DefectTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live party rows')->color('primary'),            Stat::make('Money · Primehouse', (string) DefectTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Casablanca', (string) DefectTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Defect Tracker', (string) DefectTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Primehouse', (string) DefectTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live diary rows')->color('primary'),
        ];
    }
}
