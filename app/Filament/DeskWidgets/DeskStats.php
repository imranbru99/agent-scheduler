<?php

namespace App\Filament\DeskWidgets;

use App\Models\AgentSchedulerRecord;
use App\Models\AgentSchedulerParty;
use App\Models\AgentSchedulerCash;
use App\Models\AgentSchedulerCrew;
use App\Models\AgentSchedulerSupply;
use App\Models\AgentSchedulerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Agent Scheduler', (string) AgentSchedulerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Agent Scheduler', (string) AgentSchedulerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live party rows')->color('primary'),            Stat::make('Money · Velvettable', (string) AgentSchedulerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Auckland', (string) AgentSchedulerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Agent Scheduler', (string) AgentSchedulerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Velvettable', (string) AgentSchedulerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live diary rows')->color('primary'),
        ];
    }
}
