<?php

namespace App\Filament\DeskWidgets;

use App\Models\ManufacturingBudgetRecord;
use App\Models\ManufacturingBudgetParty;
use App\Models\ManufacturingBudgetCash;
use App\Models\ManufacturingBudgetCrew;
use App\Models\ManufacturingBudgetSupply;
use App\Models\ManufacturingBudgetDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Manufacturing Budget', (string) ManufacturingBudgetRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Manufacturing Budget', (string) ManufacturingBudgetParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live party rows')->color('primary'),            Stat::make('Money · Swifthouse', (string) ManufacturingBudgetCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Shanghai', (string) ManufacturingBudgetCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Manufacturing Budget', (string) ManufacturingBudgetSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Swifthouse', (string) ManufacturingBudgetDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live diary rows')->color('primary'),
        ];
    }
}
