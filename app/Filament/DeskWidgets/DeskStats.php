<?php

namespace App\Filament\DeskWidgets;

use App\Models\SchoolNotificationRecord;
use App\Models\SchoolNotificationParty;
use App\Models\SchoolNotificationCash;
use App\Models\SchoolNotificationCrew;
use App\Models\SchoolNotificationSupply;
use App\Models\SchoolNotificationDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('School Notification', (string) SchoolNotificationRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · School Notification', (string) SchoolNotificationParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live party rows')->color('primary'),            Stat::make('Money · Primeroom', (string) SchoolNotificationCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Sydney', (string) SchoolNotificationCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · School Notification', (string) SchoolNotificationSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Primeroom', (string) SchoolNotificationDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live diary rows')->color('primary'),
        ];
    }
}
