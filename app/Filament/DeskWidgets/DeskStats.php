<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProfessionalKpiRecord;
use App\Models\ProfessionalKpiParty;
use App\Models\ProfessionalKpiCash;
use App\Models\ProfessionalKpiCrew;
use App\Models\ProfessionalKpiSupply;
use App\Models\ProfessionalKpiDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Professional KPI', (string) ProfessionalKpiRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Professional KPI', (string) ProfessionalKpiParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live party rows')->color('primary'),            Stat::make('Money · Silvergate', (string) ProfessionalKpiCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Istanbul', (string) ProfessionalKpiCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Professional KPI', (string) ProfessionalKpiSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Silvergate', (string) ProfessionalKpiDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live diary rows')->color('primary'),
        ];
    }
}
