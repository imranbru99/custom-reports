<?php

namespace App\Filament\DeskWidgets;

use App\Models\CustomReport;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Custom reports', (string) CustomReport::query()->count())
                ->description('Reportbuilder records')
                ->color('primary'),
        ];
    }
}
