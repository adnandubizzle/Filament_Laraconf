<?php

namespace App\Filament\Widgets;

use App\Models\Conference;
use App\Models\Speaker;
use App\Models\Talk;
use App\Models\Venue;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class SpeakerStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Speakers', Speaker::count())
                ->description('All registered speakers')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),
            // ->chart([7, 2, 10, 3, 15, 4, 17]), // Optional trend chart

            Stat::make('Talks', Talk::where('status', 'approved')->count())
                ->description('Approved talks')
                ->descriptionIcon('heroicon-m-presentation-chart-line')
                ->color('warning'),

            // Stat::make('Venues', Venue::count())
            //     ->description('Total Venues')
            //     ->descriptionIcon('heroicon-m-map-pin')
            //     ->color('primary'),

            Stat::make('Conferences', Conference::count())
                ->description('Active Conferences')
                ->descriptionIcon('heroicon-m-map-pin')
                ->color('primary'),
        ];
    }

    public static function canView(): bool
    {
        return Auth::user()?->hasRole('admin');
    }
}
