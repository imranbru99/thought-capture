<?php

namespace App\Filament\DeskWidgets;

use App\Models\Thought;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Thoughts', (string) Thought::query()->count())
                ->description('Thoughtbin records')
                ->color('primary'),
        ];
    }
}
