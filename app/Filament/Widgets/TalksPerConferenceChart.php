<?php

namespace App\Filament\Widgets;

use App\Models\Conference;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;


class TalksPerConferenceChart extends ChartWidget
{
    public function getColumnSpan(): int | string | array
    {
        return static::canView() ? 'full' : 0;
    }
    public function getData(): array
    {
        $conferences = Conference::with('talks')
            ->get()
            ->map(function ($conference) {
                return [
                    'name' => $conference->name,
                    'talks_count' => $conference->talks->count(),
                ];
            })

            ->take(30);

        $labels = $conferences->pluck('name')->toArray();
        $data = $conferences->pluck('talks_count')->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Number of Talks',
                    'data' => $data,
                ],
            ],
            'labels' => $labels,
        ];
    }

    public function getType(): string
    {
        return 'bar'; // or 'pie', 'line', etc.
    }
    public static function canView(): bool
    {
        return Auth::user()?->hasRole('admin');
    }
}
