<?php

namespace App\Filament\DeskWidgets;

use App\Models\TrainingTrackerConstructionRecord;
use App\Models\TrainingTrackerConstructionParty;
use App\Models\TrainingTrackerConstructionCash;
use App\Models\TrainingTrackerConstructionCrew;
use App\Models\TrainingTrackerConstructionSupply;
use App\Models\TrainingTrackerConstructionDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Training Tracker Construction', (string) TrainingTrackerConstructionRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Training Tracker Construction', (string) TrainingTrackerConstructionParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Vividforge', (string) TrainingTrackerConstructionCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Lisbon', (string) TrainingTrackerConstructionCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Training Tracker Construction', (string) TrainingTrackerConstructionSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Vividforge', (string) TrainingTrackerConstructionDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
