<?php

namespace App\Filament\DeskWidgets;

use App\Models\CompareNote;
use App\Models\CircleMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Study', (string) CompareNote::query()->count())
                ->description('Sidebyside')
                ->color('primary'),
            Stat::make('Circle', (string) CircleMember::query()->count())
                ->description('Multi-faith')
                ->color('success'),
        ];
    }
}
