<?php

namespace App\Filament\DeskWidgets;

use App\Models\AgileCard;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Agile', (string) AgileCard::query()->count())
                ->description('Agilewall records')
                ->color('primary'),
        ];
    }
}
