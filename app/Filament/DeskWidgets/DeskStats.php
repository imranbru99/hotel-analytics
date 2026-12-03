<?php

namespace App\Filament\DeskWidgets;

use App\Models\HotelAnalyticsRecord;
use App\Models\HotelAnalyticsParty;
use App\Models\HotelAnalyticsCash;
use App\Models\HotelAnalyticsCrew;
use App\Models\HotelAnalyticsSupply;
use App\Models\HotelAnalyticsDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Hotel Analytics', (string) HotelAnalyticsRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Hotel Analytics', (string) HotelAnalyticsParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live party rows')->color('primary'),            Stat::make('Money · Ambermill', (string) HotelAnalyticsCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Buenos Aires', (string) HotelAnalyticsCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Hotel Analytics', (string) HotelAnalyticsSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Ambermill', (string) HotelAnalyticsDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live diary rows')->color('primary'),
        ];
    }
}
