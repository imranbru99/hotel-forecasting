<?php

namespace App\Filament\DeskWidgets;

use App\Models\HotelForecastingRecord;
use App\Models\HotelForecastingParty;
use App\Models\HotelForecastingCash;
use App\Models\HotelForecastingCrew;
use App\Models\HotelForecastingSupply;
use App\Models\HotelForecastingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Hotel Forecasting', (string) HotelForecastingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Hotel Forecasting', (string) HotelForecastingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live party rows')->color('primary'),            Stat::make('Money · Quarrymill', (string) HotelForecastingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Jakarta', (string) HotelForecastingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Hotel Forecasting', (string) HotelForecastingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Quarrymill', (string) HotelForecastingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live diary rows')->color('primary'),
        ];
    }
}
