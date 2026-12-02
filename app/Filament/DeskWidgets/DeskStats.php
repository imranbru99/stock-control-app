<?php

namespace App\Filament\DeskWidgets;

use App\Models\StockControlAppRecord;
use App\Models\StockControlAppParty;
use App\Models\StockControlAppCash;
use App\Models\StockControlAppCrew;
use App\Models\StockControlAppSupply;
use App\Models\StockControlAppDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Stock Control App', (string) StockControlAppRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Stock Control App', (string) StockControlAppParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live party rows')->color('primary'),            Stat::make('Money · Cedarlane', (string) StockControlAppCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Karachi', (string) StockControlAppCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Stock Control App', (string) StockControlAppSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Cedarlane', (string) StockControlAppDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live diary rows')->color('primary'),
        ];
    }
}
