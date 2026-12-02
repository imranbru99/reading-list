<?php

namespace App\Filament\DeskWidgets;

use App\Models\ReadingWish;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('To read', (string) ReadingWish::query()->count())
                ->description('Nextbook records')
                ->color('primary'),
        ];
    }
}
